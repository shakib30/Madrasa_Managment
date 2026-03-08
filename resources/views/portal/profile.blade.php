@extends('portal.layout')

@section('content')
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body p-4">
                    <div class="mb-3">
                        @if($student->photo)
                            <img src="{{ asset('storage/' . $student->photo) }}"
                                class="rounded-circle border border-3 border-light shadow-sm" width="120" height="120"
                                style="object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center border border-3 border-light shadow-sm"
                                style="width: 120px; height: 120px;">
                                <i class="bi bi-person-fill display-4 text-secondary"></i>
                            </div>
                        @endif
                    </div>
                    <h4 class="fw-bold mb-1">{{ $student->name }}</h4>
                    <p class="text-muted mb-1">রেজিস্ট্রেশন আইডি: <strong>{{ $student->registration_id ?? 'N/A' }}</strong>
                    </p>
                    <p class="text-muted mb-3">রোল: {{ $student->roll_no ?? 'N/A' }}</p>
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                        {{ $student->academicClass->name ?? 'Class N/A' }}
                    </span>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">ব্যক্তিগত তথ্য</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="small text-muted">পিতার নাম</label>
                            <p class="fw-medium">{{ $student->father_name ?? '-' }}</p>
                        </div>
                        <div class="col-sm-6">
                            <label class="small text-muted">মাতার নাম</label>
                            <p class="fw-medium">{{ $student->mother_name ?? '-' }}</p>
                        </div>
                        <div class="col-sm-6">
                            <label class="small text-muted">মোবাইল নম্বর</label>
                            <p class="fw-medium">{{ $student->phone ?? '-' }}</p>
                        </div>
                        <div class="col-sm-6">
                            <label class="small text-muted">জন্ম তারিখ</label>
                            <p class="fw-medium">
                                {{ $student->dob ? \Carbon\Carbon::parse($student->dob)->format('d M, Y') : '-' }}
                            </p>
                        </div>
                        <div class="col-12">
                            <label class="small text-muted">ঠিকানা</label>
                            <p class="fw-medium">{{ $student->address ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Attached Documents --}}
            @php
                $attachments = [];
                if ($student->birth_certificate)
                    $attachments['জন্ম নিবন্ধন'] = $student->birth_certificate;
                if ($student->student_signature)
                    $attachments['শিক্ষার্থীর স্বাক্ষর'] = $student->student_signature;
                if ($student->guardian_signature)
                    $attachments['অভিভাবকের স্বাক্ষর'] = $student->guardian_signature;

                if (!empty($student->custom_values) && is_array($student->custom_values)) {
                    foreach ($student->custom_values as $key => $val) {
                        if (is_string($val) && (str_contains(strtolower($val), '.jpg') || str_contains(strtolower($val), '.jpeg') || str_contains(strtolower($val), '.png') || str_contains(strtolower($val), '.pdf') || str_contains($val, 'student_docs/'))) {
                            $attachments[$key] = $val;
                        }
                    }
                }
            @endphp

            @if(count($attachments) > 0)
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-paperclip"></i> সংযুক্ত ডকুমেন্টস</h5>
                    </div>
                    <div class="card-body pt-0">
                        <div class="row g-3">
                            @foreach($attachments as $label => $file)
                                <div class="col-6 col-sm-4 col-md-3">
                                    <div class="border rounded p-2 text-center h-100 bg-light">
                                        <a href="{{ Storage::url($file) }}" target="_blank" class="text-decoration-none">
                                            @if(Str::endsWith(strtolower($file), ['.pdf']))
                                                <i class="bi bi-file-earmark-pdf text-danger" style="font-size: 2.5rem;"></i>
                                            @else
                                                <img src="{{ Storage::url($file) }}" class="img-fluid rounded mb-2 shadow-sm"
                                                    style="max-height: 80px; object-fit: cover;" alt="{{ $label }}">
                                            @endif
                                            <div class="small fw-semibold text-dark text-truncate" title="{{ $label }}"
                                                style="font-size: 12px;">{{ $label }}</div>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold text-danger">পাসওয়ার্ড পরিবর্তন</h5>
                </div>
                <div class="card-body">
                    <form action="#" method="POST">
                        @csrf
                        <div class="row g-3 align-items-end">
                            <div class="col-md-5">
                                <label class="form-label">বর্তমান পাসওয়ার্ড</label>
                                <input type="password" class="form-control" name="current_password">
                            </div>
                            <div class="col-md-5">
                                <label class="form-label">নতুন পাসওয়ার্ড</label>
                                <input type="password" class="form-control" name="new_password">
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-danger w-100" disabled>সেভ</button>
                            </div>
                        </div>
                        <small class="text-muted mt-2 d-block">* পাসওয়ার্ড পরিবর্তনের সুবিধা বর্তমানে বন্ধ আছে।</small>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection