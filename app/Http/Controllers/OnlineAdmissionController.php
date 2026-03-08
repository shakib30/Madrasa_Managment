<?php
namespace App\Http\Controllers;

use App\Models\OnlineAdmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class OnlineAdmissionController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:online-admission-manage')->except([
            'publicForm',
            'publicStore',
            'trackForm',
            'track',
            'downloadAdmitCard',
            'downloadApplicationForm',
            'success'
        ]);
    }

    // Public form (no auth)
    public function publicForm()
    {
        $settings = \App\Models\Setting::getAll();
        if (($settings['online_admission_status'] ?? '1') != '1') {
            return view('public.admission_closed', compact('settings'));
        }
        $paymentMethods = \App\Models\PaymentMethod::where('is_active', true)
            ->whereIn('assign_to', ['All', 'Admission'])
            ->get();

        $admissionClasses = $settings['admission_classes'] ?? [];
        if (is_string($admissionClasses)) {
            $admissionClasses = json_decode($admissionClasses, true);
        }

        return view('public.admission', compact('settings', 'paymentMethods', 'admissionClasses'));
    }

    public function publicStore(Request $request)
    {
        // Base validation rules — static fields always present in the form
        $rules = [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'desired_class' => 'required|string|max:50',
            'photo' => 'nullable|image|max:2048',
            'birth_certificate' => 'nullable|file|max:2048',
        ];

        // Conditional Validation for Admission Fee
        if (\App\Models\Setting::get('admission_fee_active')) {
            $activeMethods = \App\Models\PaymentMethod::where('is_active', true)
                ->whereIn('assign_to', ['All', 'Admission'])
                ->pluck('method_name')
                ->map(fn($m) => strtolower($m))
                ->toArray();
            $rules['payment_method'] = 'required|string|in:' . implode(',', $activeMethods);
            $rules['transaction_id'] = 'required|string|max:255';
        }

        // Custom Fields Validation & Data Collection
        $customFieldsDef = \App\Models\Setting::get('student_custom_fields');
        if (is_string($customFieldsDef))
            $customFieldsDef = json_decode($customFieldsDef, true);
        if (!is_array($customFieldsDef))
            $customFieldsDef = [];

        // Fields already handled as static above — skip in custom loop
        $staticDbCols = ['name', 'phone', 'email', 'desired_class'];
        $dbColFileValues = [];

        $customValues = [];
        foreach ($customFieldsDef as $field) {
            $dbCol = $field['db_column'] ?? null;

            // Skip if this db_column is already a static field
            if ($dbCol && in_array($dbCol, $staticDbCols))
                continue;

            if ($dbCol) {
                // Field maps to a direct DB column — use column name directly
                $fieldName = $dbCol;
            } else {
                // Truly custom field — use custom_ prefix, stored in custom_values JSON
                $fieldName = 'custom_' . \Illuminate\Support\Str::slug($field['label'], '_');
            }

            // Handle file uploads
            if (($field['type'] ?? '') == 'file') {
                $rules[$fieldName] = !empty($field['required']) ? 'required|file|max:2048' : 'nullable|file|max:2048';
                if ($request->hasFile($fieldName)) {
                    $path = $request->file($fieldName)->store('admissions/docs', 'public');
                    if ($dbCol) {
                        $dbColFileValues[$dbCol] = $path;
                    } else {
                        $customValues[$field['label']] = $path;
                    }
                }
            } else {
                // Non-file field
                $rules[$fieldName] = !empty($field['required']) ? 'required' : 'nullable';
                if (!$dbCol && $request->has($fieldName)) {
                    $customValues[$field['label']] = $request->input($fieldName);
                }
            }
        }

        $request->validate($rules);

        $data = $request->all();
        $data['custom_values'] = $customValues;
        $data = array_merge($data, $dbColFileValues);
        $userId = auth()->id();

        // Save Payment Amount if fee is active
        if (\App\Models\Setting::get('admission_fee_active')) {
            $data['payment_amount'] = \App\Models\Setting::get('admission_fee_amount', 0);
        }

        // Generate Tracking No: ADM-YEAR-RANDOM
        $data['tracking_no'] = 'ADM-' . date('Y') . '-' . strtoupper(substr(md5(time()), 0, 6));

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('admissions/photos', 'public');
        }

        // If main photo is empty, allow custom file field labels like "Student Photo"/"ছবি" as fallback.
        if (empty($data['photo']) && is_array($customValues)) {
            foreach ($customValues as $label => $value) {
                if (!is_string($value) || trim($value) === '') {
                    continue;
                }

                $labelText = mb_strtolower((string) $label);
                $isPhotoLabel = str_contains($labelText, 'student photo')
                    || str_contains($labelText, 'applicant photo')
                    || str_contains($labelText, 'photo')
                    || str_contains($labelText, 'ছবি')
                    || str_contains($labelText, 'শিক্ষার্থীর ছবি');

                if ($isPhotoLabel) {
                    $data['photo'] = $value;
                    break;
                }
            }
        }

        if ($request->hasFile('birth_certificate')) {
            $data['birth_certificate'] = $request->file('birth_certificate')->store('admissions/docs', 'public');
        }

        $admission = OnlineAdmission::create($data);

        // Auto-assign exam_roll: sequential per desired_class (1,2,3...)
        $maxRoll = OnlineAdmission::where('desired_class', $admission->desired_class)
            ->where('id', '!=', $admission->id)
            ->whereNotNull('exam_roll')
            ->max(DB::raw('CAST(exam_roll AS UNSIGNED)'));
        $admission->update(['exam_roll' => ($maxRoll ? $maxRoll + 1 : 1)]);

        // Send Email Notification if email is provided
        if ($admission->email) {
            try {
                \Illuminate\Support\Facades\Mail::to($admission->email)->send(new \App\Mail\ApplicationSubmitted($admission));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Email sending failed: ' . $e->getMessage());
            }
        }

        // Redirect to a dedicated success page showing the tracking number
        return redirect()->route('public.admission.success', ['tracking_no' => $admission->tracking_no]);
    }

    public function trackForm()
    {
        return view('public.track');
    }

    public function success($tracking_no)
    {
        $admission = OnlineAdmission::where('tracking_no', $tracking_no)->firstOrFail();
        return view('public.admission_success', compact('admission'));
    }

    public function track(Request $request)
    {
        $admission = OnlineAdmission::where('tracking_no', $request->tracking_no)->first();
        return view('public.track', compact('admission'));
    }

    public function downloadAdmitCard($tracking_no)
    {
        $admission = OnlineAdmission::where('tracking_no', $tracking_no)->firstOrFail();
        $settings = \App\Models\Setting::all()->pluck('value', 'key')->toArray();
        $imageSupport = true; // For HTML view, image support is always true as the browser handles it

        // Update generation timestamp if not already set
        if (!$admission->admit_card_generated_at) {
            $admission->update(['admit_card_generated_at' => now()]);
        }

        return view('public.admit_card', compact('admission', 'settings', 'imageSupport'));
    }

    public function downloadApplicationForm($tracking_no)
    {
        $admission = OnlineAdmission::where('tracking_no', $tracking_no)->firstOrFail();
        $settings = \App\Models\Setting::all()->pluck('value', 'key')->toArray();
        $imageSupport = true;

        return view('public.pdf.admission_form', compact('admission', 'settings', 'imageSupport'));
    }

    // Admin panel
    public function index(Request $request)
    {
        $query = OnlineAdmission::query();

        // 1. Filter by Class
        if ($request->filled('class')) {
            $query->where('desired_class', $request->class);
        }

        // 2. Filter by Status
        if ($request->filled('status')) {
            if ($request->status === 'admitted') {
                $query->where('is_admitted', true);
            } elseif ($request->status === 'approved') {
                $query->where('status', 'approved')->where('is_admitted', false);
            } else {
                $query->where('status', $request->status);
            }
        }

        // 3. Filter by Payment Status (Paid/Unpaid)
        if ($request->filled('payment_status')) {
            if ($request->payment_status == 'paid') {
                $query->whereNotNull('transaction_id');
            } elseif ($request->payment_status == 'unpaid') {
                $query->whereNull('transaction_id');
            }
        }

        // 4. Date Range Filter
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // 5. Search (Name, Phone, Tracking No)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('tracking_no', 'like', "%{$search}%")
                    ->orWhere('father_name', 'like', "%{$search}%");
            });
        }

        $admissions = $query->latest()->paginate(20)->withQueryString();

        $stats = [
            'total' => OnlineAdmission::count(),
            'pending' => OnlineAdmission::where('status', 'pending')->count(),
            'approved' => OnlineAdmission::where('status', 'approved')->count(),
            'rejected' => OnlineAdmission::where('status', 'rejected')->count(),
        ];

        // Get unique classes for dropdown
        // $classes = OnlineAdmission::select('desired_class')->distinct()->pluck('desired_class'); // Old simple list

        // New: Get Academic Classes with Sections for Modal
        $academicClasses = \App\Models\AcademicClass::where('status', 1)->with('sections')->get();
        $classes = $academicClasses->pluck('name')->unique(); // For filter dropdown

        // Get Student Categories
        $categories = \App\Models\StudentCategory::all();

        return view('admin.online-admissions.index', compact('admissions', 'stats', 'classes', 'academicClasses', 'categories'));
    }

    public function updateStatus(Request $request, $id)
    {
        $admission = OnlineAdmission::findOrFail($id);
        $admission->update([
            'status' => $request->status,
            'admin_note' => $request->admin_note ?? $admission->admin_note,
        ]);

        // Income Logic for Admission Fee
        if ($request->status == 'approved' && $admission->payment_amount > 0) {
            // Check if already added to Income
            $exists = \App\Models\Income::where('category', 'Admission Fee')
                ->where('description', 'like', "%{$admission->tracking_no}%")
                ->exists();

            if (!$exists) {
                \App\Models\Income::create([
                    'category' => 'Admission Fee',
                    'source_name' => $admission->name . ' (' . $admission->phone . ')',
                    'amount' => $admission->payment_amount,
                    'date' => now(),
                    'description' => "Admission Fee for {$admission->tracking_no} - Class: {$admission->desired_class}",
                ]);
            }
        }

        return redirect()->back()->with('success', 'স্ট্যাটাস আপডেট হয়েছে।');
    }

    public function updateExamResult(Request $request, $id)
    {
        $admission = OnlineAdmission::findOrFail($id);

        $data = $request->validate([
            'exam_roll' => 'nullable|string',
            'exam_marks' => 'nullable|integer',
            'exam_status' => 'required|in:pending,passed,failed',
            'admin_note' => 'nullable|string',
        ]);

        // Auto approve if passed
        if ($data['exam_status'] == 'passed') {
            $admission->status = 'approved';
        }

        $admission->update($data);

        return redirect()->back()->with('success', 'পরীক্ষার ফলাফল আপডেট হয়েছে।');
    }

    public function confirmAdmission(Request $request, $id)
    {
        $request->validate([
            'academic_class_id' => 'required|exists:academic_classes,id',
            'section_id' => 'required|exists:sections,id',
            'roll_no' => 'nullable|string',
            'category' => 'nullable|string',
            'session_year' => 'required|string',
            'password' => 'sometimes|nullable|string',
        ]);

        $admission = OnlineAdmission::findOrFail($id);

        if ($admission->is_admitted) {
            return redirect()->back()->with('error', 'এই ছাত্র ইতিমধ্যে ভর্তি হয়েছে।');
        }

        $academicClass = \App\Models\AcademicClass::findOrFail($request->academic_class_id);
        $section = \App\Models\Section::findOrFail($request->section_id);

        if ((int) $section->academic_class_id !== (int) $academicClass->id) {
            return redirect()->back()->with('error', 'নির্বাচিত সেকশন এই ক্লাসের নয়। সঠিক ক্লাস/সেকশন নির্বাচন করুন।');
        }

        // Determine Roll No
        $rollNo = $request->roll_no;
        $isAutoRoll = $request->has('auto_roll') && $request->auto_roll == '1';
        $rollConflictQuery = \App\Models\Student::where('academic_class_id', $academicClass->id)
            ->where('section_id', $section->id)
            ->where('session_year', $request->session_year);

        if ($isAutoRoll) {
            $maxRoll = \App\Models\Student::where('academic_class_id', $academicClass->id)
                ->where('section_id', $section->id)
                ->where('session_year', $request->session_year)
                ->max(DB::raw('CAST(roll_no AS UNSIGNED)'));
            $rollNo = $maxRoll ? $maxRoll + 1 : 1;
        }

        if (empty($rollNo)) {
            return redirect()->back()->with('error', 'রোল নম্বর প্রদান করুন অথবা অটো রোল সিলেক্ট করুন।');
        }

        if ($isAutoRoll) {
            while ((clone $rollConflictQuery)->where('roll_no', (string) $rollNo)->exists()) {
                $rollNo++;
            }
        } else {
            if ((clone $rollConflictQuery)->where('roll_no', (string) $rollNo)->exists()) {
                return redirect()->back()->with('error', 'এই Roll No ইতিমধ্যে ব্যবহৃত হয়েছে। অন্য Roll দিন অথবা Auto Roll ব্যবহার করুন।');
            }
        }

        // Password: use provided or default 123456789 (handle empty string too)
        $rawPassword = !empty($request->password) ? $request->password : '123456789';

        $normalizedCategory = $this->normalizeStudentCategory($request->category);

        // Generate Registration ID
        $year = $request->session_year ? substr($request->session_year, 0, 4) : date('Y');
        $nextId = \App\Models\Student::max('id') + 1;
        $newRegId = $year . str_pad($nextId, 4, '0', STR_PAD_LEFT);

        while (\App\Models\Student::where('registration_id', $newRegId)->exists()) {
            $newRegId++;
        }

        DB::beginTransaction();
        try {
            // Filter custom_values to remove Blood Group since we save it directly
            $customValues = is_array($admission->custom_values) ? $admission->custom_values : [];
            unset($customValues['Blood Group']);

            // Create Student directly (no separate User model needed)
            $student = \App\Models\Student::create([
                'name' => $admission->name,
                'registration_id' => $newRegId,
                'roll_no' => (string) $rollNo,
                'academic_class_id' => $academicClass->id,
                'section_id' => $section->id,
                'session_year' => $request->session_year,
                'admission_date' => now()->toDateString(),
                'father_name' => $admission->father_name,
                'mother_name' => $admission->mother_name,
                'phone' => $admission->phone,
                'address' => $admission->address ?? '',
                'category' => $normalizedCategory,
                'status' => 1,
                'gender' => 'Unknown',
                'password' => bcrypt($rawPassword),
                'photo' => $admission->photo,
                'blood_group' => $admission->custom_values['Blood Group'] ?? null,
                'date_of_birth' => $admission->date_of_birth ?? null,
                'birth_certificate' => $admission->birth_certificate,
                'student_signature' => $admission->student_signature,
                'guardian_signature' => $admission->guardian_signature,
                'custom_values' => empty($customValues) ? null : $customValues,
            ]);

            // Update Admission Status
            $admission->update([
                'is_admitted' => true,
                // Keep DB enum-compatible status; final confirmation is tracked by is_admitted.
                'status' => 'approved',
            ]);

            DB::commit();

            return redirect()->back()->with(
                'success',
                'ভর্তি নিশ্চিত হয়েছে! Student ID: ' . $student->id .
                ' | Registration ID: ' . $newRegId .
                ' | Roll: ' . $rollNo .
                ' | পাসওয়ার্ড: ' . $rawPassword
            );

        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('confirmAdmission FAILED: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()->with('error', 'ভর্তি নিশ্চিত করা যায়নি: ' . $e->getMessage());
        }
    }
    public function notify(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string',
            'channels' => 'required|array',
        ]);

        $admission = OnlineAdmission::findOrFail($id);
        $result = $this->sendAdmissionNotification($admission, $request->message, $request->channels);

        if (!$result['sent_any']) {
            return redirect()->back()->with('error', 'কোন নোটিফিকেশন পাঠানো যায়নি। সেটিংস বা কন্টাক্ট তথ্য চেক করুন।');
        }

        $successMsg = [];
        if ($result['email_sent']) {
            $successMsg[] = 'ইমেইল পাঠানো হয়েছে';
        }
        if ($result['whatsapp_sent']) {
            $successMsg[] = 'WhatsApp/SMS পাঠানো হয়েছে';
        }

        return redirect()->back()->with('success', implode(', ', $successMsg));
    }

    public function bulkNotify(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'channels' => 'required|array|min:1',
            'ids' => 'required|array|min:1',
            'ids.*' => 'required|integer|exists:online_admissions,id',
        ]);

        $admissions = OnlineAdmission::whereIn('id', $request->ids)->get();
        $total = $admissions->count();

        if ($total === 0) {
            return redirect()->back()->with('error', 'কোন আবেদন নির্বাচন করা হয়নি।');
        }

        $sentCount = 0;
        $failedCount = 0;
        $emailCount = 0;
        $whatsappCount = 0;

        // Send one by one for every selected admission.
        foreach ($admissions as $admission) {
            $result = $this->sendAdmissionNotification($admission, $request->message, $request->channels);
            if ($result['sent_any']) {
                $sentCount++;
            } else {
                $failedCount++;
            }
            $emailCount += $result['email_sent'] ? 1 : 0;
            $whatsappCount += $result['whatsapp_sent'] ? 1 : 0;
        }

        if ($sentCount === 0) {
            return redirect()->back()->with('error', 'কোন নোটিফিকেশন পাঠানো যায়নি। কন্টাক্ট তথ্য/চ্যানেল সেটিংস চেক করুন।');
        }

        return redirect()->back()->with(
            'success',
            "বাল্ক নোটিফিকেশন সম্পন্ন। মোট: {$total}, সফল: {$sentCount}, ব্যর্থ: {$failedCount}, Email: {$emailCount}, WhatsApp/SMS: {$whatsappCount}"
        );
    }

    private function sendAdmissionNotification(OnlineAdmission $admission, string $message, array $channels): array
    {
        $emailSent = false;
        $whatsappSent = false;

        if (in_array('email', $channels) && $admission->email) {
            try {
                \Illuminate\Support\Facades\Mail::to($admission->email)->send(new \App\Mail\AdmitCardReady($admission, $message));
                $emailSent = true;
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Email notification failed: ' . $e->getMessage(), [
                    'admission_id' => $admission->id,
                    'email' => $admission->email,
                ]);
            }
        }

        if (in_array('whatsapp', $channels) && $admission->phone) {
            if (\App\Http\Controllers\WhatsAppController::sendMessage($admission->phone, $message)) {
                $whatsappSent = true;
            } else {
                \Illuminate\Support\Facades\Log::error('WhatsApp notification failed for ' . $admission->phone, [
                    'admission_id' => $admission->id,
                ]);
            }
        }

        return [
            'email_sent' => $emailSent,
            'whatsapp_sent' => $whatsappSent,
            'sent_any' => $emailSent || $whatsappSent,
        ];
    }

    private function normalizeStudentCategory($value): string
    {
        $raw = trim((string) $value);

        if ($raw !== '' && ctype_digit($raw) && \App\Models\StudentCategory::where('id', (int) $raw)->exists()) {
            return $raw;
        }

        if ($raw !== '') {
            $byName = \App\Models\StudentCategory::where('name', $raw)->first();
            if ($byName) {
                return (string) $byName->id;
            }
        }

        $fallback = \App\Models\StudentCategory::where('is_active', 1)->orderBy('id')->first();
        return $fallback ? (string) $fallback->id : ($raw !== '' ? $raw : 'General');
    }

    public function destroy($id)
    {
        OnlineAdmission::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'আবেদন মুছে ফেলা হয়েছে।');
    }
}

