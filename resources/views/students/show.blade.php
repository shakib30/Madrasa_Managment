@extends('layouts.admin')

@section('content')

    <style>
        .history-table-container {
            max-height: 450px;
            overflow-y: auto;
            border: 1px solid #dee2e6;
        }

        .history-table-container thead th {
            position: sticky;
            top: 0;
            background: #f8f9fa;
            z-index: 1;
            border-top: none;
        }

        .filterable-row,
        .exam-year-block {
            transition: all 0.3s ease;
        }
    </style>

    <div class="container-fluid">

        {{-- Header Section --}}
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex flex-column flex-md-row align-items-center">
                            {{-- Photo --}}
                            <div class="me-md-4 mb-3 mb-md-0">
                                @if($student->photo)
                                    <img src="{{ asset('storage/' . $student->photo) }}" alt="Student"
                                        class="rounded-circle border border-3 border-primary" width="120" height="120">
                                @else
                                    <img src="https://via.placeholder.com/120" alt="Student"
                                        class="rounded-circle border border-3 border-secondary" width="120">
                                @endif
                            </div>

                            {{-- Info --}}
                            <div class="flex-grow-1 text-center text-md-start">
                                <h2 class="fw-bold text-primary mb-1">{{ $student->name }}</h2>
                                <p class="text-muted mb-1">
                                    <strong>রেজি. আইডি:</strong> {{ $student->registration_id }} |
                                    <strong>রোল:</strong> {{ $student->roll_no }} |
                                    <strong>শ্রেণি:</strong> {{ $student->academicClass->name }} |
                                    <strong>সেকশন:</strong> {{ $student->section->name }}
                                </p>
                                <span class="badge {{ $student->status == 1 ? 'bg-success' : 'bg-danger' }}">
                                    {{ $student->status == 1 ? 'Active' : 'Inactive' }}
                                </span>
                                @php
                                    $categoryName = $student->category;
                                    if (is_numeric($student->category)) {
                                        $catObj = $categories->where('id', $student->category)->first();
                                        $categoryName = $catObj ? $catObj->name : 'N/A';
                                    }

                                    // Translation
                                    if ($categoryName == 'non_residential')
                                        $categoryName = 'অনাবাসিক';
                                    if ($categoryName == 'residential')
                                        $categoryName = 'আবাসিক';
                                @endphp
                                <span class="badge bg-info text-dark ms-1">{{ $categoryName }}</span>
                            </div>

                            {{-- Quick Actions --}}
                            <div class="ms-md-4 mt-3 mt-md-0 d-grid gap-2">
                                <a href="{{ route('admin.students.id-card', $student->id) }}" target="_blank"
                                    class="btn btn-outline-primary btn-sm"><i class="bi bi-person-badge"></i> আইডি কার্ড</a>

                                <a href="{{ route('admin.students.edit', $student->id) }}"
                                    class="btn btn-outline-secondary btn-sm"><i class="bi bi-pencil"></i> এডিট</a>
                                <a href="{{ route('admin.students.download-form', $student->id) }}"
                                    class="btn btn-primary btn-sm"><i class="bi bi-file-earmark-pdf"></i> ফরম ডাউনলোড</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            {{-- Left Sidebar --}}
            <div class="col-lg-3">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light fw-bold">ব্যক্তিগত তথ্য</div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            @if($student->guardian)
                                <li class="list-group-item">
                                    <strong>গার্ডিয়ান:</strong>
                                    <a href="{{ route('admin.guardians.show', $student->guardian->id) }}"
                                        class="text-decoration-none fw-bold">
                                        {{ $student->guardian->name }} <i class="bi bi-box-arrow-up-right small"></i>
                                    </a>
                                </li>
                            @endif
                            <li class="list-group-item"><strong>পিতা:</strong> {{ $student->father_name }}</li>
                            <li class="list-group-item"><strong>মাতা:</strong> {{ $student->mother_name }}</li>
                            <li class="list-group-item"><strong>মোবাইল:</strong> {{ $student->phone }}</li>
                            <li class="list-group-item"><strong>জরুরি:</strong> {{ $student->emergency_contact ?? 'N/A' }}
                            </li>
                            <li class="list-group-item"><strong>রক্ত:</strong> {{ $student->blood_group ?? 'N/A' }}</li>
                            <li class="list-group-item"><strong>জন্ম:</strong> {{ $student->date_of_birth ?? 'N/A' }}</li>
                            <li class="list-group-item"><strong>ভর্তি:</strong>
                                {{ \Carbon\Carbon::parse($student->admission_date)->format('d M, Y') }}</li>

                            @if(!empty($student->custom_values) && is_array($student->custom_values))
                                <li class="list-group-item bg-light fw-bold text-center small text-uppercase">অন্যান্য তথ্য</li>
                                @php
                                    $customFieldsConfig = \App\Models\Setting::get('student_custom_fields') ?? [];
                                    if (is_string($customFieldsConfig)) {
                                        $customFieldsConfig = json_decode($customFieldsConfig, true) ?? [];
                                    }
                                    $customFieldsCollection = collect($customFieldsConfig);
                                @endphp
                                @foreach($student->custom_values as $label => $value)
                                    @php
                                        // For backward compatibility
                                        if ($value === "1" || $value === 1) {
                                            $matchedField = $customFieldsCollection->firstWhere('label', $label);
                                            if ($matchedField && ($matchedField['type'] ?? '') === 'checkbox') {
                                                $value = $matchedField['options'] ?: 'Yes';
                                            } else {
                                                // Fallback if not specifically found as checkbox but still 1
                                                // Assuming it's a "Yes" if it's explicitly 1 in custom fields
                                                if (trim($value) == '1' && !is_numeric(str_replace('1', '', $value))) {
                                                    // $value = 'Yes';
                                                }
                                            }
                                        }
                                    @endphp
                                    <li class="list-group-item"><strong>{{ $label }}:</strong>
                                        {{ is_array($value) ? json_encode($value) : $value }}</li>
                                @endforeach
                            @endif
                        </ul>
                        <div class="mt-3"><strong class="d-block">ঠিকানা:</strong>
                            <p class="text-muted small">{{ $student->address }}</p>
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
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-light fw-bold"><i class="bi bi-paperclip"></i> সংযুক্ত ডকুমেন্টস</div>
                        <div class="card-body p-2">
                            <div class="row g-2">
                                @foreach($attachments as $label => $file)
                                    <div class="col-6">
                                        <div class="border rounded p-2 text-center h-100">
                                            <a href="{{ Storage::url($file) }}" target="_blank" class="text-decoration-none">
                                                @if(Str::endsWith(strtolower($file), ['.pdf']))
                                                    <i class="bi bi-file-earmark-pdf text-danger" style="font-size: 2rem;"></i>
                                                @else
                                                    <img src="{{ Storage::url($file) }}" class="img-fluid rounded mb-1"
                                                        style="max-height: 50px; object-fit: cover;" alt="{{ $label }}">
                                                @endif
                                                <div class="small text-muted mt-1 text-truncate" title="{{ $label }}"
                                                    style="font-size: 11px;">{{ $label }}</div>
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Right Side: Tabs --}}
            <div class="col-lg-9">
                <div class="card shadow-sm">
                    <div class="card-header p-3 bg-white border-bottom-0">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <ul class="nav nav-tabs border-bottom-0" id="studentTab" role="tablist">
                                <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab"
                                        data-bs-target="#payment"><i class="bi bi-credit-card"></i> পেমেন্ট</button></li>
                                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab"
                                        data-bs-target="#attendance"><i class="bi bi-calendar-check"></i> হাজিরা</button>
                                </li>
                                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab"
                                        data-bs-target="#result"><i class="bi bi-award"></i> ফলাফল</button></li>
                                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#hifz"><i
                                            class="bi bi-book"></i> হিফজ</button></li>
                                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab"
                                        data-bs-target="#hostel"><i class="bi bi-house-door"></i> হোস্টেল</button></li>
                                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab"
                                        data-bs-target="#transport"><i class="bi bi-bus-front"></i> পরিবহন</button></li>
                                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab"
                                        data-bs-target="#discipline"><i class="bi bi-exclamation-triangle"></i>
                                        আচরণ</button></li>
                            </ul>
                            <div class="mt-2 mt-md-0">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-primary text-white"><i class="bi bi-funnel"></i>
                                        বর্ষ:</span>
                                    <select id="yearFilter" class="form-select fw-bold" style="min-width: 100px;">
                                        <option value="all">সব বছর</option>
                                        @if(isset($years))
                                            @foreach($years as $year) <option value="{{ $year }}">{{ $year }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-body border-top">
                        <div class="tab-content" id="studentTabContent">
                            @include('students.tabs.payment')
                            @include('students.tabs.attendance')
                            @include('students.tabs.result')
                            @include('students.tabs.hifz')
                            @include('students.tabs.hostel')
                            @include('students.tabs.transport')
                            @include('students.tabs.discipline')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            // Master Filter Logic
            $('#yearFilter').on('change', function () {
                var selectedYear = $(this).val();
                $('.filterable-row').each(function () {
                    var rowYear = $(this).data('year');
                    (selectedYear === 'all' || rowYear == selectedYear) ? $(this).show() : $(this).hide();
                });
                $('.exam-year-block').each(function () {
                    var blockYear = $(this).data('year');
                    (selectedYear === 'all' || blockYear == selectedYear) ? $(this).fadeIn() : $(this).hide();
                });
                updateAttendanceStats();
            });

            function updateAttendanceStats() {
                var visibleRows = $('#attendanceTable tbody tr:visible');
                var present = 0, absent = 0, late = 0, total = 0;
                visibleRows.each(function () {
                    var statusText = $(this).find('td:nth-child(4) span').text().trim();
                    if (statusText === 'উপস্থিত') present++; else if (statusText === 'অনুপস্থিত') absent++; else if (statusText === 'দেরি') late++;
                    if ($(this).find('td').length > 1) total++;
                });
                $('.stat-present').text(present); $('.stat-absent').text(absent); $('.stat-late').text(late); $('.stat-total').text(total);
            }

            // Hifz Edit Modal Logic
            $(document).on('click', '.edit-hifz-btn', function () {
                var id = $(this).data('id');
                $('#edit_date').val($(this).data('date'));
                $('#edit_para').val($(this).data('para'));
                $('#edit_page').val($(this).data('page'));
                $('#edit_sabaq').val($(this).data('sabaq'));
                $('#edit_sabaq_para').val($(this).data('sabaq-para'));
                $('#edit_amukhuta').val($(this).data('amukhuta'));
                $('#edit_comment').val($(this).data('comment'));
                $('#editHifzForm').attr('action', "{{ route('admin.hifz.update', ':id') }}".replace(':id', id));
            });
        });
    </script>
@endpush