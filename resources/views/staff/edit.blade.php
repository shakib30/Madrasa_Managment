@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="bi bi-pencil-square"></i> স্টাফ তথ্য আপডেট করুন — {{ $staff->user->name }}</h4>
            <a href="{{ route('admin.staff.index') }}" class="btn btn-light btn-sm">তালিকায় ফিরে যান</a>
        </div>
        <div class="card-body p-4">

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('admin.staff.update', $staff->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- ১. একাউন্ট ও লগইন তথ্য (সবসময় ফিক্সড) --}}
                <div class="section-header d-flex align-items-center gap-2 mb-3">
                    <div class="badge bg-warning text-dark rounded-pill px-3 py-2 fs-6">১</div>
                    <h5 class="text-warning mb-0">একাউন্ট ও লগইন তথ্য</h5>
                </div>
                <div class="card bg-light border-0 mb-4">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">নাম <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $staff->user->name) }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">ইমেইল <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $staff->user->email) }}" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">স্ট্যাটাস</label>
                                <select name="status" class="form-select">
                                    <option value="1" {{ $staff->status == 1 ? 'selected' : '' }}>Active (সক্রিয়)</option>
                                    <option value="0" {{ $staff->status == 0 ? 'selected' : '' }}>Inactive (নিষ্ক্রিয়)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ২. ভূমিকা (সবসময় ফিক্সড) --}}
                <div class="section-header d-flex align-items-center gap-2 mb-3">
                    <div class="badge bg-warning text-dark rounded-pill px-3 py-2 fs-6">২</div>
                    <h5 class="text-warning mb-0">ভূমিকা (Roles)</h5>
                </div>
                <div class="card bg-light border-0 mb-4">
                    <div class="card-body">
                        @php $userRoles = $staff->user->getRoleNames()->toArray(); @endphp
                        <div class="d-flex flex-wrap gap-3">
                            @foreach($roles as $role)
                                <div class="form-check">
                                    <input type="checkbox" name="roles[]" value="{{ $role }}"
                                           class="form-check-input" id="role_{{ $role }}"
                                           {{ in_array($role, old('roles', $userRoles)) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="role_{{ $role }}">
                                        <span class="badge bg-{{ $role == 'Admin' ? 'danger' : ($role == 'Teacher' ? 'primary' : ($role == 'Accountant' ? 'success' : 'secondary')) }} fs-6">{{ $role }}</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        @error('roles')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                </div>

                {{-- ৩. মূল বেতন ও যোগদান (সবসময় ফিক্সড) --}}
                <div class="section-header d-flex align-items-center gap-2 mb-3">
                    <div class="badge bg-warning text-dark rounded-pill px-3 py-2 fs-6">৩</div>
                    <h5 class="text-warning mb-0">বেতন ও যোগদান তথ্য</h5>
                </div>
                <div class="card bg-light border-0 mb-4">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">যোগদানের তারিখ <span class="text-danger">*</span></label>
                                <input type="date" name="join_date" class="form-control @error('join_date') is-invalid @enderror"
                                    value="{{ old('join_date', $staff->join_date) }}" required>
                                @error('join_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">মূল বেতন (Basic Salary)</label>
                                <div class="input-group">
                                    <span class="input-group-text">৳</span>
                                    <input type="number" name="basic_salary" class="form-control fw-bold"
                                        value="{{ old('basic_salary', $staff->basic_salary) }}" placeholder="0.00" step="0.01">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ৪. অতিরিক্ত তথ্য (সিস্টেম সেটিং থেকে Dynamic) --}}
                @if(!empty($customFields))
                <div class="section-header d-flex align-items-center gap-2 mb-3">
                    <div class="badge bg-success rounded-pill px-3 py-2 fs-6">৪</div>
                    <h5 class="text-success mb-0">ব্যক্তিগত ও অফিশিয়াল তথ্য <small class="text-muted fs-6">(সিস্টেম সেটিং থেকে)</small></h5>
                </div>
                <div class="card border-success border-opacity-25 mb-4">
                    <div class="card-body">
                        <div class="row g-3">
                            @foreach($customFields as $index => $field)
                                @php
                                    $validCoreColumns = ['phone', 'designation', 'photo', 'nid', 'address', 'gender', 'blood_group', 'father_name', 'mother_name', 'education', 'bank_name', 'bank_account_name', 'bank_account_no', 'department', 'date_of_birth'];
                                    if (!empty($field['db_column']) && in_array($field['db_column'], $validCoreColumns)) {
                                        $fieldName = $field['db_column'];
                                        $currentValue = old($fieldName, $staff->$fieldName ?? '');
                                    } else {
                                        $fieldName = 'custom_' . \Illuminate\Support\Str::slug($field['label'], '_');
                                        // Load from custom_values
                                        $customVals = is_array($staff->custom_values) ? $staff->custom_values : [];
                                        $currentValue = old($fieldName, $customVals[$field['label']] ?? '');
                                    }
                                    $required = !empty($field['required']) ? 'required' : '';
                                @endphp

                                <div class="col-md-{{ in_array($field['type'], ['textarea']) ? '12' : '6' }}">
                                    <label class="form-label {{ !empty($field['required']) ? 'fw-bold' : '' }}">
                                        {{ $field['label'] }}
                                        @if(!empty($field['required'])) <span class="text-danger">*</span> @endif
                                    </label>

                                    @if($field['type'] == 'photo' || ($field['db_column'] ?? '') == 'photo')
                                        {{-- Photo: show current + allow new upload --}}
                                        @if($staff->photo)
                                            <div class="mb-1">
                                                <img src="{{ asset('storage/' . $staff->photo) }}" class="rounded" height="60" alt="Current Photo">
                                                <small class="text-muted d-block">বর্তমান ছবি</small>
                                            </div>
                                        @endif
                                        <input type="file" name="{{ $fieldName }}" class="form-control" accept="image/*">

                                    @elseif(in_array($field['type'], ['text', 'email', 'number', 'date']))
                                        <input type="{{ $field['type'] }}" name="{{ $fieldName }}"
                                            class="form-control @error($fieldName) is-invalid @enderror"
                                            value="{{ $currentValue }}" {{ $required }}>

                                    @elseif($field['type'] == 'textarea')
                                        <textarea name="{{ $fieldName }}"
                                            class="form-control @error($fieldName) is-invalid @enderror"
                                            rows="3" {{ $required }}>{{ $currentValue }}</textarea>

                                    @elseif($field['type'] == 'select')
                                        <select name="{{ $fieldName }}"
                                            class="form-select @error($fieldName) is-invalid @enderror" {{ $required }}>
                                            <option value="">নির্বাচন করুন</option>
                                            @if(!empty($field['options']))
                                                @foreach(explode(',', $field['options']) as $option)
                                                    <option value="{{ trim($option) }}" {{ $currentValue == trim($option) ? 'selected' : '' }}>
                                                        {{ trim($option) }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>

                                    @elseif($field['type'] == 'file')
                                        <input type="file" name="{{ $fieldName }}"
                                            class="form-control @error($fieldName) is-invalid @enderror">
                                        @if($currentValue)
                                            <small class="text-muted">বর্তমান ফাইল আছে</small>
                                        @endif

                                    @elseif($field['type'] == 'checkbox')
                                        @php $checkboxValue = !empty($field['options']) ? trim(explode(',', $field['options'])[0]) : '1'; @endphp
                                        <div class="form-check mt-2">
                                            <input class="form-check-input" type="checkbox"
                                                name="{{ $fieldName }}" value="{{ $checkboxValue }}"
                                                id="{{ $fieldName }}_edit" {{ $currentValue ? 'checked' : '' }}>
                                            <label class="form-check-label" for="{{ $fieldName }}_edit">{{ $field['label'] }}</label>
                                        </div>
                                    @endif

                                    @error($fieldName)
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @else
                <div class="alert alert-info mb-4">
                    <i class="bi bi-info-circle"></i>
                    কোনো অতিরিক্ত ফিল্ড কনফিগার করা নেই।
                    <a href="{{ route('admin.settings.index') }}#staff-recruitment" class="alert-link">সিস্টেম সেটিংস</a> থেকে যোগ করুন।
                </div>
                @endif

                <div class="text-end mt-3">
                    <a href="{{ route('admin.staff.index') }}" class="btn btn-secondary me-2">বাতিল</a>
                    <button type="submit" class="btn btn-warning btn-lg px-5 text-dark">
                        <i class="bi bi-check2-circle"></i> তথ্য আপডেট করুন
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection