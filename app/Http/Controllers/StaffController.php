<?php
namespace App\Http\Controllers;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Spatie\Permission\Models\Role;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 20);
        $search = $request->input('search');

        $query = Staff::with('user');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($u) use ($search) {
                    $u->where('name', 'like', "%{$search}%");
                })
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('designation', 'like', "%{$search}%");
            });
        }

        $staffMembers = $query->latest()->paginate($perPage)->withQueryString();
        return view('staff.index', compact('staffMembers'));
    }

    public function create()
    {
        $roles = Role::pluck('name', 'name')->all();

        $allCustomFields = \App\Models\Setting::get('staff_custom_fields');
        if (is_string($allCustomFields))
            $allCustomFields = json_decode($allCustomFields, true);
        if (!is_array($allCustomFields))
            $allCustomFields = [];

        // Only show fields marked for offline/admin form (default: show if not set)
        $customFields = array_values(array_filter($allCustomFields, function ($field) {
            return !isset($field['show_in_offline']) || $field['show_in_offline'];
        }));

        return view('staff.create', compact('roles', 'customFields'));
    }

    public function store(Request $request)
    {
        $allCustomFields = \App\Models\Setting::get('staff_custom_fields');
        if (is_string($allCustomFields))
            $allCustomFields = json_decode($allCustomFields, true);
        if (!is_array($allCustomFields))
            $allCustomFields = [];

        // Only process fields marked for offline/admin form
        $customFields = array_values(array_filter($allCustomFields, function ($field) {
            return !isset($field['show_in_offline']) || $field['show_in_offline'];
        }));

        // 1. Fixed field rules — always validated regardless of custom fields
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'roles' => 'required|array|min:1',
            'roles.*' => 'string|exists:roles,name',
            'join_date' => 'required|date',
            'basic_salary' => 'nullable|numeric',
        ];

        $customValues = [];
        $coreData = [];
        // Core columns allowed on staff table via dynamic field db_column mapping
        $validCoreColumns = ['phone', 'designation', 'photo', 'nid', 'address', 'gender', 'blood_group', 'father_name', 'mother_name', 'education', 'bank_name', 'bank_account_name', 'bank_account_no', 'department'];

        // 2. Build Rules from Dynamic Custom Fields
        foreach ($customFields as $field) {
            $label = $field['label'];
            if (!empty($field['db_column']) && in_array($field['db_column'], $validCoreColumns)) {
                $fieldName = $field['db_column'];
                $isCore = true;
            } else {
                $fieldName = 'custom_' . \Illuminate\Support\Str::slug($label, '_');
                $isCore = false;
            }

            $rule = [];
            if (!empty($field['required'])) {
                $rule[] = 'required';
            } else {
                $rule[] = 'nullable';
            }

            if (($field['type'] ?? '') == 'email')
                $rule[] = 'email';

            if (($field['type'] ?? '') == 'file') {
                $rule[] = 'file|max:2048';
                if ($fieldName == 'photo')
                    $rule[] = 'image';
            }

            $rules[$fieldName] = implode('|', $rule);

            // Data Extraction
            if ($request->hasFile($fieldName)) {
                $path = $request->file($fieldName)->store('staff_documents', 'public');
                if ($isCore) {
                    $coreData[$fieldName] = $path;
                } else {
                    $customValues[$label] = $path;
                }
            } elseif ($request->has($fieldName)) {
                if ($isCore) {
                    $coreData[$fieldName] = $request->input($fieldName);
                } else {
                    $customValues[$label] = $request->input($fieldName);
                }
            }
        }

        $request->validate($rules);

        DB::beginTransaction();
        try {
            // 3. Create User — always from fixed form inputs
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->roles[0] ?? 'Staff',
            ]);

            $user->assignRole($request->roles);

            // 4. Create Staff — dynamic core fields + fixed fields
            $staffData = $coreData;
            $staffData['user_id'] = $user->id;
            $staffData['custom_values'] = $customValues;
            $staffData['join_date'] = $request->join_date;
            $staffData['basic_salary'] = $request->basic_salary;
            $staffData['status'] = 1; // boolean: 1=Active, 0=Inactive

            // Fallback empty values for NOT NULL columns that may not be in the dynamic form.
            // These will be properly nullable after running the DB ALTER query in phpMyAdmin.
            $staffData['designation'] = $staffData['designation'] ?? '';
            $staffData['phone'] = $staffData['phone'] ?? '';
            $staffData['gender'] = $staffData['gender'] ?? '';
            $staffData['address'] = $staffData['address'] ?? '';
            $staffData['date_of_birth'] = $staffData['date_of_birth'] ?? null;

            Staff::create($staffData);

            DB::commit();
            return redirect()->route('admin.staff.index')->with('success', 'স্টাফ সফলভাবে যোগ করা হয়েছে।');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'সমস্যা হয়েছে: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $staff = \App\Models\Staff::with(['user', 'salaries'])->findOrFail($id);
        return view('staff.show', compact('staff'));
    }

    public function edit($id)
    {
        $staff = Staff::with('user')->findOrFail($id);
        $roles = Role::pluck('name', 'name')->all();

        $allCustomFields = \App\Models\Setting::get('staff_custom_fields');
        if (is_string($allCustomFields))
            $allCustomFields = json_decode($allCustomFields, true);
        if (!is_array($allCustomFields))
            $allCustomFields = [];

        // Same filter as create() — offline fields only, preserve original keys
        $customFields = array_filter($allCustomFields, function ($field) {
            return !isset($field['show_in_offline']) || $field['show_in_offline'];
        });

        return view('staff.edit', compact('staff', 'roles', 'customFields'));
    }

    public function update(Request $request, Staff $staff)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:' . User::class . ',email,' . $staff->user_id],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['string', 'exists:roles,name'],
            'designation' => ['required', 'string'],
            'phone' => ['required', 'string'],
        ]);

        DB::beginTransaction();
        try {
            $staff->user->update([
                'name' => $request->name,
                'email' => $request->email,
                'role' => $request->roles[0],
            ]);

            $staff->user->syncRoles($request->roles);
            $staff->update($request->except(['name', 'email', 'roles']));

            DB::commit();
            return redirect()->route('admin.staff.index')->with('success', 'Staff member updated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to update staff member. ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Staff $staff)
    {
        $staff->user->delete();
        return redirect()->route('admin.staff.index')->with('success', 'Staff member deleted successfully.');
    }

    public function promote(Request $request)
    {
        $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'new_designation' => 'required|string',
            'new_salary' => 'required|numeric|min:0',
            'promotion_date' => 'required|date',
        ]);

        $staff = Staff::findOrFail($request->staff_id);

        $staff->update([
            'designation' => $request->new_designation,
            'basic_salary' => $request->new_salary
        ]);

        return redirect()->back()->with('success', 'স্টাফের পদোন্নতি/বেতন বৃদ্ধি সফল হয়েছে।');
    }
}