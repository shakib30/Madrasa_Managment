@extends('layouts.admin')

@section('title', 'রোল সম্পাদনা')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12">
            <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary mb-3">
                <i class="bi bi-arrow-left"></i> ফিরে যান
            </a>
            <h2 class="fw-bold text-dark">রোল সম্পাদনা: {{ $role->name }}</h2>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.roles.update', $role->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label for="name" class="form-label fw-bold">রোলের নাম</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $role->name) }}" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">পারমিশন নির্বাচন করুন</label>
                    <div class="mb-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="document.querySelectorAll('input[name=\'permissions[]\']').forEach(cb => cb.checked = true)">সব সিলেক্ট</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="document.querySelectorAll('input[name=\'permissions[]\']').forEach(cb => cb.checked = false)">সব রিমুভ</button>
                    </div>
                    <div class="row">
                        @php
                            $permLabels = [
                                'student-list' => 'ছাত্র তালিকা দেখা',
                                'student-create' => 'ছাত্র ভর্তি করা',
                                'student-edit' => 'ছাত্র তথ্য এডিট',
                                'student-delete' => 'ছাত্র ডিলিট করা',
                                'fee-collect' => 'ফি আদায় করা',
                                'fee-reports' => 'ফি রিপোর্ট দেখা',
                                'fee-setup' => 'ফি সেটআপ করা',
                                'attendance-take' => 'হাজিরা নেওয়া',
                                'attendance-report' => 'হাজিরা রিপোর্ট দেখা',
                                'exam-setup' => 'পরীক্ষা সেটআপ',
                                'marks-entry' => 'নম্বর এন্ট্রি',
                                'result-view' => 'ফলাফল দেখা',
                                'staff-management' => 'স্টাফ ব্যবস্থাপনা',
                                'leave-management' => 'ছুটি ব্যবস্থাপনা',
                                'payroll-manage' => 'বেতন ব্যবস্থাপনা',
                                'salary-disburse' => 'বেতন প্রদান',
                                'role-permission-management' => 'রোল ও পারমিশন',
                                'hostel-management' => 'হোস্টেল ব্যবস্থাপনা',
                                'hostel-room-manage' => 'রুম ব্যবস্থাপনা',
                                'meal-manage' => 'মিল ব্যবস্থাপনা',
                                'hostel-attendance' => 'হোস্টেল হাজিরা',
                                'inventory-manage' => 'ইনভেন্টরি ব্যবস্থাপনা',
                                'stock-report' => 'স্টক রিপোর্ট',
                                'item-category-manage' => 'আইটেম ক্যাটাগরি',
                                'book-list' => 'বইয়ের তালিকা',
                                'book-issue' => 'বই ইস্যু করা',
                                'book-return' => 'বই ফেরত নেওয়া',
                                'library-report' => 'লাইব্রেরি রিপোর্ট',
                                'transport-manage' => 'ট্রান্সপোর্ট ব্যবস্থাপনা',
                                'notice-manage' => 'নোটিশ ব্যবস্থাপনা',
                                'visitor-log' => 'ভিজিটর লগ',
                                'admission-inquiry' => 'ভর্তি অনুসন্ধান',
                                'income-entry' => 'আয় এন্ট্রি',
                                'expense-entry' => 'ব্যয় এন্ট্রি',
                                'admit-card-generate' => 'এডমিট কার্ড তৈরি',
                                'result-publish' => 'ফলাফল প্রকাশ',
                                'tabulation-sheet' => 'টেবুলেশন শিট',
                                'allow-discount' => 'ডিসকাউন্ট প্রদান',
                                'daily-activity-view' => 'দৈনিক কার্যক্রম দেখা',
                                'daily-activity-create' => 'দৈনিক কার্যক্রম তৈরি',
                                'daily-activity-delete' => 'দৈনিক কার্যক্রম ডিলিট',
                                'scholarship-application-view' => 'বৃত্তি আবেদন দেখা',
                                'scholarship-application-action' => 'বৃত্তি অ্যাকশন (Approve/Reject)',
                                'application-view' => 'সাধারণ আবেদন দেখা',
                                'application-action' => 'সাধারণ আবেদন অ্যাকশন',
                                'academic-setup' => 'একাডেমিক সেটআপ (ক্লাস/সেকশন/বিষয়)',
                                'donation-manage' => 'ডোনেশন/যাকাত ব্যবস্থাপনা',
                                'hifz-manage' => 'হিফজ ট্র্যাকিং',
                                'routine-manage' => 'রুটিন ব্যবস্থাপনা',
                                'syllabus-manage' => 'সিলেবাস ব্যবস্থাপনা',
                                'seat-plan-manage' => 'সিট প্ল্যান ব্যবস্থাপনা',
                                'password-reset-manage' => 'পাসওয়ার্ড রিসেট ব্যবস্থাপনা',
                                'payment-method-manage' => 'পেমেন্ট মেথড ব্যবস্থাপনা',
                                'homework-manage' => 'হোমওয়ার্ক ব্যবস্থাপনা',
                                'online-admission-manage' => 'অনলাইন ভর্তি ব্যবস্থাপনা',
                                'gallery-manage' => 'গ্যালারি ব্যবস্থাপনা',
                                'discipline-manage' => 'ডিসিপ্লিন/শৃঙ্খলা রেকর্ড',
                                'report-card-generate' => 'রিপোর্ট কার্ড তৈরি',
                                'audit-log-view' => 'অডিট লগ দেখা',
                                'data-export' => 'ডেটা এক্সপোর্ট (Excel/PDF)',
                                'certificate-manage' => 'সার্টিফিকেট ব্যবস্থাপনা',
                                'scholarship-fund-manage' => 'বৃত্তি তহবিল ব্যবস্থাপনা',
                                'cash-disbursement-manage' => 'নগদ অর্থ বিতরণ',
                                'bulk-sms-manage' => 'বাল্ক এসএমএস/মেসেজ',
                                'calendar-manage' => 'ক্যালেন্ডার ব্যবস্থাপনা',
                                'guardian-manage' => 'গার্ডিয়ান ব্যবস্থাপনা',
                                'message-manage' => 'মেসেজিং ব্যবস্থাপনা'
                            ];
                        @endphp
                        @foreach($permissions as $permission)
                            <div class="col-md-4 mb-2">
                                <div class="form-check">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                           class="form-check-input" id="perm_{{ $permission->id }}"
                                           {{ in_array($permission->name, old('permissions', $rolePermissions)) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="perm_{{ $permission->id }}">
                                        {{ $permLabels[$permission->name] ?? $permission->name }}
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i> আপডেট করুন
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
