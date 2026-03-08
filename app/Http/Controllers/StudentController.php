<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\AcademicClass;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;


class StudentController extends Controller
{


    public function index(Request $request)
    {
        // Get the authenticated user
        $user = Auth::user();

        // Start building the query
        $query = Student::with(['academicClass', 'section']);

        // --- Data Scoping Logic for Teachers ---
        // If the logged-in user is a Teacher, apply a scope to the query
        if ($user->hasRole('Teacher')) {
            // Get the section IDs assigned to this teacher
            $assignedSectionIds = DB::table('teacher_assignments')
                ->where('teacher_id', $user->id)
                ->pluck('section_id')
                ->toArray();

            // If the teacher has no assigned sections, they will see no students
            if (empty($assignedSectionIds)) {
                // Force the query to return no results
                $query->whereRaw('1 = 0');
            } else {
                // Filter students to only those in the assigned sections
                $query->whereIn('section_id', $assignedSectionIds);
            }
        }
        // Admins will not enter this `if` block, so they will see all students by default.
        // --- End of Data Scoping Logic ---


        // --- Filtering Logic from search form ---
        // Filter by Class ID
        if ($request->filled('academic_class_id')) {
            $query->where('academic_class_id', $request->academic_class_id);
        }

        // Filter by Section ID
        if ($request->filled('section_id')) {
            $query->where('section_id', $request->section_id);
        }

        // Filter by Session Year
        if ($request->filled('session_year')) {
            $query->where('session_year', 'like', '%' . $request->session_year . '%');
        }

        // Keyword search (Name/Roll). Keep roll_no as backward-compatible alias.
        $searchTerm = trim((string) $request->input('search_term', $request->input('roll_no', '')));
        if ($searchTerm !== '') {
            $query->where(function ($q) use ($searchTerm) {
                $term = $searchTerm;
                $q->where('name', 'like', '%' . $term . '%')
                    ->orWhere('roll_no', 'like', '%' . $term . '%');
            });
        }
        // Filter by Category
        if ($request->filled('category')) {
            $categoryValue = (string) $request->category;
            $query->where(function ($q) use ($categoryValue) {
                $q->where('category', $categoryValue);

                // Backward compatibility: some rows keep category name instead of ID.
                $categoryModel = \App\Models\StudentCategory::find($categoryValue);
                if ($categoryModel) {
                    $q->orWhere('category', $categoryModel->name);
                }
            });
        }

        // --- End of Filtering Logic ---

        $perPage = $request->input('per_page', 20);
        $students = $query
            ->orderBy('academic_class_id')
            ->orderBy('section_id')
            ->orderBy('session_year')
            ->orderByRaw('CAST(roll_no AS UNSIGNED) ASC')
            ->orderBy('roll_no', 'asc')
            ->paginate($perPage)
            ->withQueryString();

        // For the filter dropdowns, we still want to show all classes
        $classes = AcademicClass::where('status', 1)->get();
        $categories = \App\Models\StudentCategory::where('is_active', 1)->get();

        return view('students.index', compact('students', 'classes', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classes = \App\Models\AcademicClass::where('status', 1)->get();
        // ডাইনামিক ক্যাটাগরিগুলো পাঠানো হচ্ছে
        $categories = \App\Models\StudentCategory::where('is_active', 1)->get();
        // গার্ডিয়ান লিস্ট (F3 Integration)
        $guardians = \App\Models\Guardian::orderBy('name')->get();

        // Custom Fields
        $settings = \App\Models\Setting::all()->pluck('value', 'key')->toArray();
        $customFields = json_decode($settings['student_custom_fields'] ?? '[]', true);

        return view('students.create', compact('classes', 'categories', 'guardians', 'customFields'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'roll_no' => 'required|string',
            'password' => 'nullable|string|min:6|confirmed',
            'academic_class_id' => 'required|exists:academic_classes,id',
            'section_id' => 'required|exists:sections,id',
            'guardian_id' => 'nullable|exists:guardians,id', // Added
            'session_year' => 'required|string|max:255',
            'admission_date' => 'required|date',
            'father_name' => 'nullable|string',
            'mother_name' => 'nullable|string',
            'phone' => 'nullable|string|max:15',
            'address' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'blood_group' => 'nullable|string',
            'category' => 'required|string',
            'emergency_contact' => 'nullable|string',
        ]);

        $validatedData['category'] = $this->normalizeCategoryValue($validatedData['category']);

        $request->validate([
            'roll_no' => [
                'required',
                'string',
                Rule::unique('students', 'roll_no')->where(function ($query) use ($request) {
                    return $query->where('academic_class_id', $request->academic_class_id)
                        ->where('section_id', $request->section_id)
                        ->where('session_year', $request->session_year);
                }),
            ],
        ]);

        $section = \App\Models\Section::findOrFail($validatedData['section_id']);
        if ((int) $section->academic_class_id !== (int) $validatedData['academic_class_id']) {
            return redirect()->back()->withInput()->withErrors([
                'section_id' => 'নির্বাচিত সেকশন এই শ্রেণীর অন্তর্ভুক্ত নয়।',
            ]);
        }

        // --- Custom Fields Validation & Processing ---
        $settings = \App\Models\Setting::all()->pluck('value', 'key')->toArray();
        $customFieldsDef = json_decode($settings['student_custom_fields'] ?? '[]', true);
        $customValues = [];

        foreach ($customFieldsDef as $field) {
            $dbCol = $field['db_column'] ?? null;

            if ($dbCol === 'category') {
                continue;
            }

            if ($dbCol) {
                // This field maps to a direct DB column (e.g. father_name, phone, address).
                // It was already validated and captured by the main $request->validate() above.
                // If it's NOT already in the main validation rules, add it to validatedData directly.
                if (!array_key_exists($dbCol, $validatedData)) {
                    if (($field['type'] ?? '') == 'file') {
                        $rules = [$dbCol => (!empty($field['required']) ? 'required|' : 'nullable|') . 'file|max:2048'];
                        $request->validate($rules, [$dbCol . '.required' => $field['label'] . ' is required.']);
                        if ($request->hasFile($dbCol)) {
                            $validatedData[$dbCol] = $request->file($dbCol)->store('student_docs', 'public');
                        }
                    } else {
                        if (!empty($field['required'])) {
                            $request->validate([
                                $dbCol => 'required',
                            ], [
                                $dbCol . '.required' => $field['label'] . ' is required.',
                            ]);
                        }
                        $validatedData[$dbCol] = $request->input($dbCol);
                    }
                }
                // Skip – already handled by main validate() or above.
                continue;
            }

            // Truly custom field (no db_column) – use custom_ prefix
            $fieldName = 'custom_' . \Illuminate\Support\Str::slug($field['label'], '_');

            if ($field['type'] == 'file') {
                if ($request->hasFile($fieldName)) {
                    // Validation for file
                    $request->validate([
                        $fieldName => 'file|mimes:jpg,jpeg,png,pdf|max:2048',
                    ]);

                    // Store file
                    $path = $request->file($fieldName)->store('student_docs', 'public');
                    $customValues[$field['label']] = $path;
                } else {
                    // If no file uploaded, handle requirement
                    if (!empty($field['required'])) {
                        $request->validate([
                            $fieldName => 'required',
                        ], [
                            $fieldName . '.required' => $field['label'] . ' is required.',
                        ]);
                    }
                    $customValues[$field['label']] = null;
                }
            } else {
                // Validation for other fields
                if (!empty($field['required'])) {
                    $request->validate([
                        $fieldName => 'required',
                    ], [
                        $fieldName . '.required' => $field['label'] . ' is required.',
                    ]);
                }
                $customValues[$field['label']] = $request->input($fieldName);
            }
        }

        $validatedData['custom_values'] = $customValues;
        // ---------------------------------------------

        if ($request->hasFile('photo')) {
            // public/storage/students ফোল্ডারে সেভ হবে
            $path = $request->file('photo')->store('students', 'public');
            $validatedData['photo'] = $path;
        }

        // Password encrypt করা — ডিফল্ট: 123456789
        $rawPassword = $request->filled('password') ? $request->password : '123456789';
        $validatedData['password'] = bcrypt($rawPassword);

        // Generate Registration ID
        $year = $validatedData['session_year'] ? substr($validatedData['session_year'], 0, 4) : date('Y');
        $nextId = Student::max('id') + 1;
        $newId = $year . str_pad($nextId, 4, '0', STR_PAD_LEFT);

        while (Student::where('registration_id', $newId)->exists()) {
            $newId++;
        }
        $validatedData['registration_id'] = $newId;

        Student::create($validatedData);

        return redirect()->route('admin.students.index')->with('success', 'ছাত্র সফলভাবে যোগ করা হয়েছে।');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $student = Student::with([
            'academicClass',
            'section',
            'invoices' => function ($q) {
                $q->orderBy('invoice_date', 'desc');
            },
            'attendances' => function ($q) {
                $q->orderBy('attendance_date', 'desc');
            },
            'activeHostel',
            'hostelHistory',
            'transportApplications' => function ($q) {
                $q->with(['route', 'stop', 'vehicle'])->latest();
            }
        ])->findOrFail($id);

        // রেজাল্ট গ্রুপ করা
        $examResults = \App\Models\Mark::where('student_id', $id)
            ->with(['exam', 'subject'])
            ->get()
            ->groupBy(['exam.academic_year', 'exam.name']);

        // বছর বের করা (Filter এর জন্য)
        $attendanceYears = $student->attendances->map(function ($item) {
            return \Carbon\Carbon::parse($item->attendance_date)->format('Y');
        })->unique();

        $invoiceYears = $student->invoices->pluck('year')->unique();

        $examYears = $examResults->keys(); // রেজাল্ট থেকে বছর নেওয়া

        // হিফজ রেকর্ড আনা
        $hifzRecords = \App\Models\HifzProgress::where('student_id', $id)
            ->orderBy('date', 'desc')
            ->get();

        // সব বছর একত্রিত করে সর্ট করা (যেমন: [2023, 2024, 2025])
        $years = collect($attendanceYears)->merge($invoiceYears)->merge($examYears)->unique()->sort()->values();

        // Discipline History
        $disciplineRecords = \App\Models\Discipline::where('student_id', $id)
            ->with('recorder') // Assuming relationship exists in Discipline model
            ->latest('date')
            ->get();

        // ভিউতে সব ভেরিয়েবল পাঠানো (hifzRecords যোগ করা হয়েছে)
        $categories = \App\Models\StudentCategory::all();
        return view('students.show', compact('student', 'examResults', 'years', 'hifzRecords', 'categories', 'disciplineRecords'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // ১. ছাত্র খুঁজে বের করা
        $student = Student::findOrFail($id);

        // ২. ক্লাস এবং ক্যাটাগরি লিস্ট লোড করা
        $classes = \App\Models\AcademicClass::where('status', 1)->get();
        $categories = \App\Models\StudentCategory::where('is_active', 1)->get();
        $guardians = \App\Models\Guardian::orderBy('name')->get();
        $selectedCategoryId = $this->normalizeCategoryValue($student->category);

        // Custom Fields
        $settings = \App\Models\Setting::all()->pluck('value', 'key')->toArray();
        $customFields = json_decode($settings['student_custom_fields'] ?? '[]', true);

        // ৩. ভিউতে পাঠানো
        return view('students.edit', compact('student', 'classes', 'categories', 'guardians', 'customFields', 'selectedCategoryId'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'roll_no' => 'required|string',
            'password' => 'nullable|string|min:6|confirmed',
            'academic_class_id' => 'required|exists:academic_classes,id',
            'section_id' => 'required|exists:sections,id',
            'guardian_id' => 'nullable|exists:guardians,id', // Added
            'session_year' => 'required|string|max:255',
            'admission_date' => 'required|date',
            'father_name' => 'nullable|string',
            'mother_name' => 'nullable|string',
            'phone' => 'nullable|string|max:15',
            'address' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'blood_group' => 'nullable|string',
            'category' => 'required|string',
            'status' => 'required|integer', // এডিট পেজে স্ট্যাটাস থাকে
            'emergency_contact' => 'nullable|string',
        ]);

        $validatedData['category'] = $this->normalizeCategoryValue($validatedData['category']);

        $request->validate([
            'roll_no' => [
                'required',
                'string',
                Rule::unique('students', 'roll_no')
                    ->ignore($student->id)
                    ->where(function ($query) use ($request) {
                        return $query->where('academic_class_id', $request->academic_class_id)
                            ->where('section_id', $request->section_id)
                            ->where('session_year', $request->session_year);
                    }),
            ],
        ]);

        $section = \App\Models\Section::findOrFail($validatedData['section_id']);
        if ((int) $section->academic_class_id !== (int) $validatedData['academic_class_id']) {
            return redirect()->back()->withInput()->withErrors([
                'section_id' => 'নির্বাচিত সেকশন এই শ্রেণীর অন্তর্ভুক্ত নয়।',
            ]);
        }

        // --- Custom Fields Validation & Processing ---
        $settings = \App\Models\Setting::all()->pluck('value', 'key')->toArray();
        $customFieldsDef = json_decode($settings['student_custom_fields'] ?? '[]', true);
        $customValues = [];

        foreach ($customFieldsDef as $field) {
            $dbCol = $field['db_column'] ?? null;

            if ($dbCol === 'category') {
                continue;
            }

            if ($dbCol) {
                // This field maps to a direct DB column.
                // It was already validated and captured by the main $request->validate() above.
                // If it's NOT already in the main validation rules, add it to validatedData directly.
                if (!array_key_exists($dbCol, $validatedData)) {
                    if (($field['type'] ?? '') == 'file') {
                        $rules = [$dbCol => (!empty($field['required']) ? 'required|' : 'nullable|') . 'file|max:2048'];
                        $request->validate($rules, [$dbCol . '.required' => $field['label'] . ' is required.']);
                        if ($request->hasFile($dbCol)) {
                            $validatedData[$dbCol] = $request->file($dbCol)->store('student_docs', 'public');
                        }
                    } else {
                        if (!empty($field['required'])) {
                            $request->validate([
                                $dbCol => 'required',
                            ], [
                                $dbCol . '.required' => $field['label'] . ' is required.',
                            ]);
                        }
                        $validatedData[$dbCol] = $request->input($dbCol);
                    }
                }
                continue;
            }

            // Truly custom field (no db_column) – use custom_ prefix
            $fieldName = 'custom_' . \Illuminate\Support\Str::slug($field['label'], '_');

            if ($field['type'] == 'file') {
                if ($request->hasFile($fieldName)) {
                    // Validation for file
                    $request->validate([
                        $fieldName => 'file|mimes:jpg,jpeg,png,pdf|max:2048',
                    ]);

                    // Delete old file if exists
                    if (!empty($student->custom_values[$field['label']])) {
                        if (Storage::disk('public')->exists($student->custom_values[$field['label']])) {
                            Storage::disk('public')->delete($student->custom_values[$field['label']]);
                        }
                    }

                    // Store new file
                    $path = $request->file($fieldName)->store('student_docs', 'public');
                    $customValues[$field['label']] = $path;
                } else {
                    // If no new file, keep the old value
                    $customValues[$field['label']] = $student->custom_values[$field['label']] ?? null;
                }
            } else {
                // Validation for other fields
                if (!empty($field['required'])) {
                    $request->validate([
                        $fieldName => 'required',
                    ], [
                        $fieldName . '.required' => $field['label'] . ' is required.',
                    ]);
                }
                $customValues[$field['label']] = $request->input($fieldName);
            }
        }

        $validatedData['custom_values'] = $customValues;
        // ---------------------------------------------

        if ($request->hasFile('photo')) {
            // আগের ছবি ডিলিট করা (যদি থাকে)
            if ($student->photo && Storage::disk('public')->exists($student->photo)) {
                Storage::disk('public')->delete($student->photo);
            }
            $path = $request->file('photo')->store('students', 'public');
            $validatedData['photo'] = $path;
        }

        // Password update করা (শুধু যদি নতুন password দেওয়া থাকে)
        if ($request->filled('password')) {
            $validatedData['password'] = bcrypt($request->password);
        } else {
            // Password field remove করা যাতে update না হয়
            unset($validatedData['password']);
        }

        $student->update($validatedData);

        return redirect()->route('admin.students.index')->with('success', 'ছাত্রের তথ্য সফলভাবে আপডেট করা হয়েছে।');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('admin.students.index')->with('success', 'ছাত্রের তথ্য সফলভাবে ডিলিট করা হয়েছে।');
    }

    private function normalizeCategoryValue($value): string
    {
        $raw = trim((string) $value);

        if ($raw === '') {
            return $raw;
        }

        if (ctype_digit($raw) && \App\Models\StudentCategory::where('id', (int) $raw)->exists()) {
            return $raw;
        }

        $category = \App\Models\StudentCategory::where('name', $raw)->first();
        if ($category) {
            return (string) $category->id;
        }

        return $raw;
    }

    public function __construct()
    {
        /**
         * Middleware declarations.
         * Ensure user has the required permissions to access specific methods.
         */
        $this->middleware('permission:student-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:student-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:student-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:student-delete', ['only' => ['destroy']]);
    }

    public function generateIdCard($id)
    {
        $student = Student::with(['academicClass', 'section'])->findOrFail($id);
        $settings = \App\Models\Setting::getAll();
        return view('students.id_card', compact('student', 'settings'));
    }

    public function generateTransferCertificate($id)
    {
        $student = Student::with(['academicClass', 'section'])->findOrFail($id);

        // আপনি চাইলে এখানে status 'transferred' করে দিতে পারেন
        // $student->update(['status' => 2]); 

        $html = view('students.tc_pdf', compact('student'))->render();
        $html = \App\Helpers\TranslationHelper::translatePdfHtml($html);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);
        return $pdf->stream('TC_' . $student->roll_no . '.pdf');
    }

    public function downloadAdmissionForm($id)
    {
        $student = Student::with(['academicClass', 'section'])->findOrFail($id);
        $settings = \App\Models\Setting::all()->pluck('value', 'key')->toArray();

        // Return HTML view for printing instead of PDF
        return view('students.pdf.admission_form', compact('student', 'settings'));
    }
}
