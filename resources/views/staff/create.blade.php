@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="bi bi-person-badge-fill"></i> নতুন স্টাফ নিবন্ধন ফরম</h4>
            <a href="{{ route('admin.staff.index') }}" class="btn btn-light btn-sm">তালিকায় ফিরে যান</a>
        </div>
        <div class="card-body p-4">
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-octagon"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('admin.staff.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- ১. একাউন্ট ও লগইন তথ্য (সর্বদা ফিক্সড) --}}
                <div class="section-header d-flex align-items-center gap-2 mb-3">
                    <div class="badge bg-primary rounded-pill px-3 py-2 fs-6">১</div>
                    <h5 class="text-primary mb-0">একাউন্ট ও লগইন তথ্য</h5>
                </div>
                <div class="card bg-light border-0 mb-4">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">নাম (ইংরেজিতে) <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}" required placeholder="Full Name in English">
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">ইমেইল <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}" required placeholder="example@email.com">
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">পাসওয়ার্ড <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                    required placeholder="ন্যূনতম ৬ অক্ষর">
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ২. ভূমিকা (সর্বদা ফিক্সড) --}}
                <div class="section-header d-flex align-items-center gap-2 mb-3">
                    <div class="badge bg-primary rounded-pill px-3 py-2 fs-6">২</div>
                    <h5 class="text-primary mb-0">ভূমিকা (Roles)</h5>
                </div>
                <div class="card bg-light border-0 mb-4">
                    <div class="card-body">
                        <div class="d-flex flex-wrap gap-3">
                            @foreach($roles as $role)
                                <div class="form-check">
                                    <input type="checkbox" name="roles[]" value="{{ $role }}"
                                           class="form-check-input" id="role_{{ $role }}"
                                           {{ in_array($role, old('roles', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="role_{{ $role }}">
                                        @php
                                            $roleNameBn = $role;
                                            if($role == 'Admin') $roleNameBn = 'অ্যাডমিন (Admin)';
                                            elseif($role == 'Teacher') $roleNameBn = 'শিক্ষক (Teacher)';
                                            elseif($role == 'Accountant') $roleNameBn = 'হিসাবরক্ষক (Accountant)';
                                        @endphp
                                        <span class="badge bg-{{ $role == 'Admin' ? 'danger' : ($role == 'Teacher' ? 'primary' : ($role == 'Accountant' ? 'success' : 'secondary')) }} fs-6">{{ $roleNameBn }}</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        @error('roles')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        <small class="text-muted">একাধিক রোল সিলেক্ট করা যাবে</small>
                    </div>
                </div>

                {{-- ৩. মূল বেতন ও যোগদান (সর্বদা ফিক্সড) --}}
                <div class="section-header d-flex align-items-center gap-2 mb-3">
                    <div class="badge bg-primary rounded-pill px-3 py-2 fs-6">৩</div>
                    <h5 class="text-primary mb-0">বেতন ও যোগদান তথ্য</h5>
                </div>
                <div class="card bg-light border-0 mb-4">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">যোগদানের তারিখ <span class="text-danger">*</span></label>
                                <input type="date" name="join_date" class="form-control @error('join_date') is-invalid @enderror"
                                    value="{{ old('join_date', date('Y-m-d')) }}" required>
                                @error('join_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">মূল বেতন (Basic Salary)</label>
                                <div class="input-group">
                                    <span class="input-group-text">৳</span>
                                    <input type="number" name="basic_salary" class="form-control fw-bold"
                                        value="{{ old('basic_salary') }}" placeholder="0.00" step="0.01">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ৪. অতিরিক্ত তথ্য (সিস্টেম সেটিং থেকে Dynamic) --}}
                @if(!empty($customFields))
                <div class="section-header d-flex align-items-center gap-2 mb-3">
                    <div class="badge bg-success rounded-pill px-3 py-2 fs-6">৪</div>
                    <h5 class="text-success mb-0">ব্যক্তিগত ও অফিশিয়াল তথ্য <small class="text-muted fs-6">(সিস্টেম সেটিং থেকে কনফিগার করা)</small></h5>
                </div>
                <div class="card border-success border-opacity-25 mb-4">
                    <div class="card-body">
                        <div class="row g-3">
                            @foreach($customFields as $field)
                                @php
                                    $validCoreColumns = ['phone', 'designation', 'photo', 'nid', 'address', 'gender', 'blood_group', 'father_name', 'mother_name', 'education', 'bank_name', 'bank_account_name', 'bank_account_no', 'department'];
                                    if (!empty($field['db_column']) && in_array($field['db_column'], $validCoreColumns)) {
                                        $fieldName = $field['db_column'];
                                    } else {
                                        $fieldName = 'custom_' . \Illuminate\Support\Str::slug($field['label'], '_');
                                    }
                                    $required = !empty($field['required']) ? 'required' : '';
                                @endphp

                                <div class="col-md-{{ in_array($field['type'], ['textarea']) ? '12' : '6' }}">
                                    <label class="form-label {{ !empty($field['required']) ? 'fw-bold' : '' }}">
                                        {{ $field['label'] }}
                                        @if(!empty($field['required'])) <span class="text-danger">*</span> @endif
                                    </label>

                                    @if(in_array($field['type'], ['text', 'email', 'number', 'date']))
                                        <input type="{{ $field['type'] }}" name="{{ $fieldName }}"
                                            class="form-control @error($fieldName) is-invalid @enderror"
                                            value="{{ old($fieldName) }}" {{ $required }}>

                                    @elseif($field['type'] == 'textarea')
                                        <textarea name="{{ $fieldName }}"
                                            class="form-control @error($fieldName) is-invalid @enderror"
                                            rows="3" {{ $required }}>{{ old($fieldName) }}</textarea>

                                    @elseif($field['type'] == 'select')
                                        <select name="{{ $fieldName }}"
                                            class="form-select @error($fieldName) is-invalid @enderror" {{ $required }}>
                                            <option value="">নির্বাচন করুন</option>
                                            @if(!empty($field['options']))
                                                @foreach(explode(',', $field['options']) as $option)
                                                    <option value="{{ trim($option) }}" {{ old($fieldName) == trim($option) ? 'selected' : '' }}>
                                                        {{ trim($option) }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>

                                    @elseif($field['type'] == 'file')
                                        <input type="file" name="{{ $fieldName }}"
                                            class="form-control @error($fieldName) is-invalid @enderror"
                                            {{ $fieldName == 'photo' ? 'accept="image/*"' : '' }} {{ $required }}>

                                    @elseif($field['type'] == 'checkbox')
                                        @php
                                            $checkboxValue = !empty($field['options']) ? trim(explode(',', $field['options'])[0]) : '1';
                                        @endphp
                                        <div class="form-check mt-2">
                                            <input class="form-check-input" type="checkbox"
                                                name="{{ $fieldName }}" value="{{ $checkboxValue }}"
                                                id="{{ $fieldName }}" {{ old($fieldName) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="{{ $fieldName }}">{{ $field['label'] }}</label>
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
                    <strong>কোনো অতিরিক্ত ফিল্ড সেট করা নেই।</strong>
                    <a href="{{ route('admin.settings.index') }}#staff-recruitment" class="alert-link">সিস্টেম সেটিংস → নিয়োগ</a> ট্যাব থেকে custom fields যোগ করুন।
                </div>
                @endif

                <div class="text-end mt-3">
                    <a href="{{ route('admin.staff.index') }}" class="btn btn-secondary me-2">বাতিল</a>
                    <button type="submit" class="btn btn-success btn-lg px-5">
                        <i class="bi bi-check2-circle"></i> তথ্য সেভ করুন
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection