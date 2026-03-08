<?php

namespace App\Http\Controllers;

use App\Models\StaffApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class StaffRecruitmentController extends Controller
{
    // Public: Show Application Form
    public function publicForm()
    {
        $settings = \App\Models\Setting::getAll();

        if (($settings['online_staff_recruitment_status'] ?? '1') != '1') {
            return view('public.staff_recruitment_closed', compact('settings'));
        }

        // Get custom fields marked for online display — preserve original keys for index matching
        $allCustomFields = \App\Models\Setting::get('staff_custom_fields');
        if (is_string($allCustomFields))
            $allCustomFields = json_decode($allCustomFields, true);
        if (!is_array($allCustomFields))
            $allCustomFields = [];

        // Keep original keys so form input names (custom_field_0, custom_field_2...)
        // match what handleStore() expects
        $customFields = array_filter($allCustomFields, function ($field) {
            return !isset($field['show_in_online']) || $field['show_in_online'];
        });

        return view('public.staff_application', compact('settings', 'customFields'));
    }

    // Public: Store Application
    public function publicStore(Request $request)
    {
        $application = $this->handleStore($request, 'online');

        // Send Email Notification
        if ($application->email) {
            try {
                \Illuminate\Support\Facades\Mail::to($application->email)->send(new \App\Mail\StaffApplicationSubmitted($application));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Staff Application Email Failed: ' . $e->getMessage());
            }
        }

        // Send WhatsApp Notification
        if ($application->phone) {
            try {
                $message = "আসসালামু আলাইকুম {$application->name},\nআপনার আবেদনটি সফলভাবে জমা হয়েছে।\nট্র্যাকিং নম্বর: {$application->tracking_no}\nধন্যবাদ, মাদরাসা কর্তৃপক্ষ।";
                $whatsAppController = new \App\Http\Controllers\WhatsAppController();
                $whatsAppController->sendMessage($application->phone, $message);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Staff Application WhatsApp Failed: ' . $e->getMessage());
            }
        }

        return redirect()->route('public.staff_application.success', $application->tracking_no)
            ->with('success', 'আপনার আবেদন সফলভাবে জমা হয়েছে।');
    }

    public function success($tracking_no)
    {
        $application = StaffApplication::where('tracking_no', $tracking_no)->firstOrFail();
        return view('public.staff_application_success', compact('application'));
    }

    // Public: Track Application Form
    public function trackForm()
    {
        return view('public.staff_recruitment.track');
    }

    // Public: Search Application
    public function track(Request $request)
    {
        $request->validate([
            'tracking_no' => 'required|string',
        ]);

        $application = StaffApplication::where('tracking_no', $request->tracking_no)->first();

        if (!$application) {
            return back()->with('error', 'এই ট্র্যাকিং নম্বরের কোনো আবেদন পাওয়া যায়নি।');
        }

        return view('public.staff_recruitment.track', compact('application'));
    }

    // Admin: List Applications
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 20);
        $query = StaffApplication::latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('tracking_no', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $applications = $query->paginate($perPage)->withQueryString();

        return view('admin.staff_recruitment.index', compact('applications'));
    }

    // Admin: Show Details
    public function show($id)
    {
        $application = StaffApplication::findOrFail($id);
        $roles = \Spatie\Permission\Models\Role::all(); // Fetch all roles
        return view('admin.staff_recruitment.show', compact('application', 'roles'));
    }

    // Admin: Approve Application (Convert to Staff)
    public function approve(Request $request, $id)
    {
        $application = StaffApplication::findOrFail($id);

        if ($application->status == 'Approved') {
            return back()->with('error', 'This application is already approved.');
        }

        $request->validate([
            'roles' => 'required|array',
            'salary' => 'required|numeric',
            'email' => 'required|email|unique:users,email',
            'password' => 'nullable|min:6',
        ]);

        // Logic to create User and Staff
        try {
            \Illuminate\Support\Facades\DB::beginTransaction();

            // 1. Create User
            $password = $request->password ?? '12345678';
            $user = \App\Models\User::create([
                'name' => $application->name,
                'email' => $request->email,
                'password' => \Illuminate\Support\Facades\Hash::make($password),
            ]);

            // Assign selected roles
            $user->assignRole($request->roles);

            // 2. Create Staff — map from application data
            $appCustomValues = is_array($application->custom_values) ? $application->custom_values : [];

            // Helper: search custom_values by label keyword
            $findCustom = function (array $keywords) use ($appCustomValues) {
                foreach ($appCustomValues as $key => $val) {
                    $lower = strtolower($key);
                    foreach ($keywords as $kw) {
                        if (str_contains($lower, $kw))
                            return $val;
                    }
                }
                return null;
            };

            $staffData = [
                'user_id' => $user->id,
                'phone' => $application->phone ?: ($findCustom(['phone', 'mobile', 'contact']) ?? ''),
                'designation' => $application->designation ?: ($findCustom(['designation', 'position', 'post']) ?? ''),
                'photo' => $application->photo,
                'father_name' => $application->father_name ?: $findCustom(['father']),
                'mother_name' => $application->mother_name ?: $findCustom(['mother']),
                'address' => $application->address ?: ($findCustom(['address', 'location']) ?? ''),
                'gender' => $application->gender ?: ($findCustom(['gender', 'sex']) ?? ''),
                'blood_group' => $application->blood_group ?: $findCustom(['blood']),
                'nid' => $application->nid ?: $findCustom(['nid', 'national']),
                'basic_salary' => $request->salary,
                'custom_values' => $appCustomValues,
                'join_date' => date('Y-m-d'),
                'status' => 1, // boolean: 1=Active, 0=Inactive
            ];

            // Map custom values to core columns if found
            // This logic allows smart mapping if the admin set up fields like "NID", "Date of Birth" etc.
            if (!empty($application->custom_values)) {
                foreach ($application->custom_values as $key => $value) {
                    $keyLower = strtolower($key);
                    if ($keyLower == 'education' || str_contains($keyLower, 'qualification'))
                        $staffData['education'] = $value;
                    if ($keyLower == 'date of birth' || $keyLower == 'dob')
                        $staffData['date_of_birth'] = $value;
                    // Allow overwriting address/nid if they were not in main columns but are in custom values
                    if (empty($staffData['address']) && $keyLower == 'address')
                        $staffData['address'] = $value;
                    if (empty($staffData['nid']) && ($keyLower == 'nid' || $keyLower == 'national id'))
                        $staffData['nid'] = $value;
                }
            }

            \App\Models\Staff::create($staffData);

            // 3. Update Application Status
            $application->update(['status' => 'Approved']);

            \Illuminate\Support\Facades\DB::commit();

            return redirect()->route('admin.recruitment.index')
                ->with('success', 'Application Approved! Staff account created. Default Password: ' . $password);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return back()->with('error', 'Approval Failed: ' . $e->getMessage());
        }
    }

    public function reject($id)
    {
        $application = StaffApplication::findOrFail($id);
        $application->update(['status' => 'Rejected']);
        return back()->with('success', 'Application Rejected.');
    }

    // Admin: Create Offline Application
    public function create()
    {
        $settings = \App\Models\Setting::getAll();

        // Get custom fields marked for offline/admin display — preserve original keys
        $allCustomFields = \App\Models\Setting::get('staff_custom_fields');
        if (is_string($allCustomFields))
            $allCustomFields = json_decode($allCustomFields, true);
        if (!is_array($allCustomFields))
            $allCustomFields = [];

        // Keep original keys to match handleStore() index lookup
        $customFields = array_filter($allCustomFields, function ($field) {
            return !isset($field['show_in_offline']) || $field['show_in_offline'];
        });

        return view('admin.staff_recruitment.create', compact('settings', 'customFields'));
    }

    // Admin: Store Offline Application
    public function store(Request $request)
    {
        $application = $this->handleStore($request, 'offline');
        return redirect()->route('admin.recruitment.index')->with('success', 'আবেদন সফলভাবে যোগ করা হয়েছে।');
    }

    private function handleStore(Request $request, string $context = 'all')
    {
        $allCustomFields = \App\Models\Setting::get('staff_custom_fields');
        if (is_string($allCustomFields))
            $allCustomFields = json_decode($allCustomFields, true);
        if (!is_array($allCustomFields))
            $allCustomFields = [];

        // Filter fields based on context, but PRESERVE original keys for index matching
        if ($context === 'online') {
            $customFields = array_filter($allCustomFields, fn($f) => !isset($f['show_in_online']) || $f['show_in_online']);
        } elseif ($context === 'offline') {
            $customFields = array_filter($allCustomFields, fn($f) => !isset($f['show_in_offline']) || $f['show_in_offline']);
        } else {
            $customFields = $allCustomFields;
        }
        // Original keys preserved — no array_values()

        $rules = [];
        $customValues = [];
        $coreData = [];
        $trackingNo = 'STF-' . date('Y') . '-' . strtoupper(substr(md5(uniqid()), 0, 6));

        // Define core fields that MUST exist in the table
        $validCoreColumns = ['name', 'phone', 'email', 'designation', 'photo', 'resume', 'nid', 'address', 'gender', 'blood_group', 'father_name', 'mother_name'];

        foreach ($customFields as $index => $field) {
            $label = $field['label'];
            // We now always use this key from the form
            $inputName = 'custom_field_' . $index;

            // Determine target storage
            $targetColumn = $field['db_column'] ?? null;
            $isCore = false;

            if ($targetColumn && in_array($targetColumn, $validCoreColumns)) {
                $isCore = true;
            }

            // Rules
            $rule = [];
            if (!empty($field['required'])) {
                $rule[] = 'required';
            } else {
                $rule[] = 'nullable';
            }

            if (($field['type'] ?? '') == 'email')
                $rule[] = 'email';
            if (($field['type'] ?? '') == 'file') {
                $rule[] = 'file';
                $rule[] = 'max:2048';

                // Allow specific types based on field logic or name
                if ($targetColumn == 'resume' || str_contains(strtolower($label), 'resume') || str_contains(strtolower($label), 'cv'))
                    $rule[] = 'mimes:pdf,doc,docx';
                else
                    $rule[] = 'mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx'; // General allow
            }

            $rules[$inputName] = implode('|', $rule);

            // Data Extraction
            $value = null;
            if ($request->hasFile($inputName)) {
                $path = $request->file($inputName)->store('staff_applications/' . ($isCore ? $targetColumn . 's' : 'docs'), 'public');
                $value = $path;
            } elseif ($request->has($inputName)) {
                $value = $request->input($inputName);
            }

            if ($value !== null) {
                // COLLISION HANDLING:
                // If it attempts to map to a core column, check if that column is ALREADY filled.
                // If filled, save to customValues instead.
                if ($isCore && !isset($coreData[$targetColumn])) {
                    $coreData[$targetColumn] = $value;
                } else {
                    // Save to custom values with label as key
                    $customValues[$label] = $value;
                }
            }
        }

        // Ensure minimal core data exists if not in custom fields (though migration should have added them)
        // If user accidentally removed 'name' from settings, validation might pass but DB insert will fail if not nullable.
        // We rely on the seeded settings having 'name' and 'phone' required.

        $request->validate($rules);

        // Ensure we actually construct the data array
        $data = $coreData;
        $data['custom_values'] = $customValues;
        $data['tracking_no'] = $trackingNo;

        // Ensure 'status' is set to Pending for new applications
        $data['status'] = 'Pending';

        $application = StaffApplication::create($data);
        return $application;
    }

    public function updateStatus(Request $request, $id)
    {
        $application = StaffApplication::findOrFail($id);
        $application->update([
            'status' => $request->status
        ]);
        return redirect()->back()->with('success', 'স্ট্যাটাস আপডেট হয়েছে।');
    }

    public function downloadPdf($id)
    {
        $application = StaffApplication::findOrFail($id);
        $settings = \App\Models\Setting::getAll();
        $html = view('admin.staff_recruitment.pdf', compact('application', 'settings'))->render();
        $html = \App\Helpers\TranslationHelper::translatePdfHtml($html);
        $pdf = Pdf::loadHTML($html);
        return $pdf->download('application_' . $application->tracking_no . '.pdf');
    }

    public function preview($id)
    {
        $application = StaffApplication::findOrFail($id);
        $settings = \App\Models\Setting::getAll();
        return view('admin.staff_recruitment.preview', compact('application', 'settings'));
    }

    public function destroy($id)
    {
        $application = StaffApplication::findOrFail($id);

        // Delete files
        // (Optional: Implement file deletion logic)

        $application->delete();
        return redirect()->back()->with('success', 'আবেদন মুছে ফেলা হয়েছে।');
    }
}
