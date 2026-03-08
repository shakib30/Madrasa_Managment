@extends('layouts.admin')

@section('content')

{{-- প্রিন্ট স্টাইল --}}
<style>
    @media print {
        .no-print { display: none !important; }
        .card { border: none !important; box-shadow: none !important; }
        .table th, .table td { border: 1px solid #000 !important; }
    }
</style>

<div class="container">
    
    {{-- হেডার এবং প্রিন্ট বাটন --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>হাজিরা রিপোর্ট</h3>
        <button onclick="window.print()" class="btn btn-outline-dark btn-sm no-print">
            <i class="bi bi-printer"></i> প্রিন্ট করুন
        </button>
    </div>

    {{-- Filter Card (No Print) --}}
    <div class="card mb-4 no-print">
        <div class="card-header">
            <i class="bi bi-filter"></i> ফিল্টার অপশন
        </div>
        <div class="card-body">
            <form action="{{ route('admin.attendance.report') }}" method="GET" class="row g-3 align-items-end">
                {{-- Date Range --}}
                <div class="col-md-4 col-lg-3">
                    <label for="start_date" class="form-label">শুরুর তারিখ</label>
                    <input type="date" name="start_date" id="start_date" class="form-control" value="{{ request('start_date', date('Y-m-01')) }}">
                </div>
                <div class="col-md-4 col-lg-3">
                    <label for="end_date" class="form-label">শেষ তারিখ</label>
                    <input type="date" name="end_date" id="end_date" class="form-control" value="{{ request('end_date', date('Y-m-d')) }}">
                </div>

                {{-- Class --}}
                <div class="col-md-4 col-lg-3">
                    <label for="class_id" class="form-label">ক্লাস</label>
                    <select name="academic_class_id" id="class_id" class="form-select">
                        <option value="">সব ক্লাস</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ request('academic_class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Section --}}
                <div class="col-md-4 col-lg-3">
                    <label for="section_id" class="form-label">সেকশন</label>
                    <select name="section_id" id="section_id" class="form-select">
                        <option value="">-- প্রথমে ক্লাস নির্বাচন করুন --</option>
                    </select>
                </div>

                {{-- Subject / Type (NEW ADDITION) --}}
                <div class="col-md-4 col-lg-3">
                    <label for="subject_id_filter" class="form-label">বিষয় / ধরন</label>
                    <select name="subject_id" id="subject_id_filter" class="form-select">
                        <option value="">সকল (জেনারেল ও বিষয়ভিত্তিক)</option>
                        {{-- JS দিয়ে লোড হবে --}}
                    </select>
                </div>

                {{-- Student Search --}}
                <div class="col-md-4 col-lg-3">
                    <label for="student_id_search" class="form-label">ছাত্র খুঁজুন</label>
                    <select name="student_id" id="student_id_search" class="form-select">
                        @if(request('student_id') && $selectedStudent = App\Models\Student::find(request('student_id')))
                            <option value="{{ $selectedStudent->id }}" selected>
                                {{ $selectedStudent->name }} (রোল: {{ $selectedStudent->roll_no }})
                            </option>
                        @endif
                    </select>
                </div>

                {{-- Status --}}
                <div class="col-md-4 col-lg-3">
                    <label for="status" class="form-label">স্ট্যাটাস</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">সব স্ট্যাটাস</option>
                        <option value="present" {{ request('status') == 'present' ? 'selected' : '' }}>Present</option>
                        <option value="absent" {{ request('status') == 'absent' ? 'selected' : '' }}>Absent</option>
                        <option value="late" {{ request('status') == 'late' ? 'selected' : '' }}>Late</option>
                        <option value="leave" {{ request('status') == 'leave' ? 'selected' : '' }}>Leave</option>
                    </select>
                </div>

                {{-- Per Page --}}
                <div class="col-md-4 col-lg-3">
                    <label class="form-label">পেইজ</label>
                    <select name="per_page" class="form-select">
                        @foreach([10, 20, 30, 50, 100, 500, 1000] as $limit)
                            <option value="{{ $limit }}" {{ request('per_page', 20) == $limit ? 'selected' : '' }}>{{ $limit }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Buttons --}}
                <div class="col-md-4 col-lg-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">রিপোর্ট দেখুন</button>
                        <a href="{{ route('admin.attendance.report') }}" class="btn btn-secondary w-100">রিসেট</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Attendance Report Table --}}
    <div class="card shadow-sm">
        <div class="card-body">
            {{-- প্রিন্ট হেডার (শুধু প্রিন্টে আসবে) --}}
            <div class="d-none d-print-block text-center mb-4">
                <h3>আপনার মাদ্রাসার নাম</h3>
                <p>হাজিরা রিপোর্ট ({{ request('start_date') }} থেকে {{ request('end_date') }})</p>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>তারিখ</th>
                            <th>ছাত্রের নাম (রোল)</th>
                            <th>ক্লাস (সেকশন)</th>
                            <th>বিষয় / ধরন</th> {{-- NEW COLUMN --}}
                            <th>স্ট্যাটাস</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $attendance)
                        <tr>
                            <td class="text-center">{{ \Carbon\Carbon::parse($attendance->attendance_date)->format('d M, Y') }}</td>
                            <td>
                                {{ $attendance->student->name ?? 'N/A' }} <br>
                                <small class="text-muted">Roll: {{ $attendance->student->roll_no ?? 'N/A' }}</small>
                            </td>
                            <td class="text-center">
                                {{ $attendance->academicClass->name ?? 'N/A' }} <br>
                                <small>({{ $attendance->section->name ?? 'N/A' }})</small>
                            </td>
                            
                            {{-- NEW COLUMN DATA --}}
                            <td class="text-center">
                                @if($attendance->subject)
                                    <span class="badge bg-info text-dark">{{ $attendance->subject->name }}</span>
                                @else
                                    <span class="badge bg-secondary">জেনারেল হাজিরা</span>
                                @endif
                            </td>

                            <td class="text-center">
                                @if($attendance->status == 'present')
                                    <span class="badge bg-success">Present</span>
                                @elseif($attendance->status == 'absent')
                                    <span class="badge bg-danger">Absent</span>
                                @elseif($attendance->status == 'late')
                                    <span class="badge bg-warning text-dark">Late</span>
                                @elseif($attendance->status == 'leave')
                                    <span class="badge bg-info text-dark">Leave</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center p-4">কোনো রেকর্ড পাওয়া যায়নি।</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{-- Pagination Links (No Print) --}}
            @if($attendances->hasPages())
                <div class="mt-4 border-top pt-3 no-print">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                        <div class="text-muted small">
                            দেখানো হচ্ছে <strong>{{ $attendances->firstItem() ?? 0 }}</strong> থেকে <strong>{{ $attendances->lastItem() ?? 0 }}</strong> সর্বমোট <strong>{{ $attendances->total() }}</strong> টি রেকর্ডের মধ্যে।
                        </div>
                        <div>
                            {{ $attendances->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // --- Initialize Select2 for Student Search ---
    $('#student_id_search').select2({
        theme: "bootstrap-5",
        placeholder: 'নাম বা রোল দিয়ে খুঁজুন',
        allowClear: true,
        ajax: {
            url: "{{ route('api.search-students') }}",
            dataType: 'json',
            delay: 250,
            data: function (params) { return { q: params.term }; },
            processResults: function (data) {
                return { results: $.map(data, function (item) {
                    return { id: item.id, text: `${item.name} (রোল: ${item.roll_no})` }
                })};
            },
        }
    });

    // --- Dependent Dropdown for Class, Section AND Subject ---
    function fetchDependentData(classId, selectedSectionId = null) {
        var sectionDropdown = $('#section_id');
        var subjectDropdown = $('#subject_id_filter');

        if (!classId) {
            sectionDropdown.html('<option value="">-- প্রথমে ক্লাস নির্বাচন করুন --</option>');
            subjectDropdown.html('<option value="">সকল (জেনারেল ও বিষয়ভিত্তিক)</option>');
            return;
        }

        // 1. Fetch Sections
        $.ajax({
            url: "{{ url('/api/get-sections/') }}/" + classId,
            type: 'GET',
            success: function(data) {
                sectionDropdown.html('<option value="">সব সেকশন</option>');
                if (data && data.length > 0) {
                    $.each(data, function(key, value) {
                        let isSelected = selectedSectionId && value.id == selectedSectionId ? 'selected' : '';
                        sectionDropdown.append(`<option value="${value.id}" ${isSelected}>${value.name}</option>`);
                    });
                }
            }
        });

        // 2. Fetch Subjects (NEW ADDITION)
        $.ajax({
            url: "{{ url('/api/get-subjects/') }}/" + classId,
            type: 'GET',
            success: function(data) {
                subjectDropdown.html('<option value="">সকল (জেনারেল ও বিষয়ভিত্তিক)</option>');
                // এখানে সাবজেক্টগুলো লোড হবে
                if (data && data.length > 0) {
                    $.each(data, function(key, value) {
                        // যদি আগে সিলেক্ট করা থাকে, সেটা ধরে রাখা
                        let isSelected = "{{ request('subject_id') }}" == value.id ? 'selected' : '';
                        subjectDropdown.append(`<option value="${value.id}" ${isSelected}>${value.name}</option>`);
                    });
                }
            }
        });
    }

    var initialClassId = $('#class_id').val();
    var searchSectionId = "{{ request('section_id') }}";
    
    if (initialClassId) {
        fetchDependentData(initialClassId, searchSectionId);
    }

    $('#class_id').on('change', function() {
        fetchDependentData($(this).val());
    });
});
</script>
@endpush