@extends('layouts.admin')


@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        
        {{-- হিস্ট্রি দেখার বাটন --}}
        <a href="{{ route('admin.promotion.manage') }}" class="btn btn-outline-secondary shadow-sm">
            <i class="bi bi-clock-history"></i> প্রমোশন হিস্ট্রি ও রোলব্যাক
        </a>
    </div>
    <h3 class="mb-4"><i class="bi bi-arrow-up-circle-fill"></i> স্টুডেন্ট প্রমোশন (ক্লাস পরিবর্তন)</h3>

    {{-- ১. সার্চ বক্স --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-light"><strong>ধাপ ১: বর্তমান ক্লাসের ছাত্র খুঁজুন</strong></div>
        <div class="card-body">
            <form action="{{ route('admin.promotion.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">বর্তমান ক্লাস</label>
                    <select name="class_id" id="current_class_id" class="form-select" required>
                        <option value="">নির্বাচন করুন</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">বর্তমান সেকশন</label>
                    <select name="section_id" id="current_section_id" class="form-select" required>
                        <option value="">আগে ক্লাস দিন</option>
                        {{-- জাভাস্ক্রিপ্ট দিয়ে লোড হবে --}}
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">খুঁজুন</button>
                </div>
            </form>
        </div>
    </div>

    @if(count($students) > 0)
        {{-- ২. প্রমোশন ফর্ম --}}
        <form action="{{ route('admin.promotion.store') }}" method="POST" onsubmit="return confirm('আপনি কি নিশ্চিত?')">
            @csrf
            
            <div class="card shadow-sm border-primary">
                <div class="card-header bg-primary text-white"><strong>ধাপ ২: নতুন ক্লাসে প্রমোশন দিন</strong></div>
                <div class="card-body">
                    
                    {{-- টার্গেট ক্লাস সিলেকশন --}}
                    <div class="row mb-4 p-3 bg-light border rounded mx-1">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">পরবর্তী শিক্ষাবর্ষ (Session)</label>
                            <input type="text" name="next_session_year" class="form-control" placeholder="যেমন: 2026" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">পরবর্তী ক্লাস</label>
                            <select name="next_class_id" id="next_class_id" class="form-select" required>
                                <option value="">নির্বাচন করুন</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">পরবর্তী সেকশন</label>
                            <select name="next_section_id" id="next_section_id" class="form-select" required>
                                <option value="">আগে ক্লাস দিন</option>
                            </select>
                        </div>
                    </div>

                    {{-- ছাত্রদের তালিকা --}}
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th width="50"><input type="checkbox" id="checkAll"></th>
                                    <th>বর্তমান রোল</th>
                                    <th>নাম</th>
                                    <th>পিতার নাম</th>
                                    <th>মোবাইল</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($students as $student)
                                <tr>
                                    <td>
                                        <input type="checkbox" name="student_ids[]" value="{{ $student->id }}" class="student-check" checked>
                                    </td>
                                    <td>{{ $student->roll_no }}</td>
                                    <td>{{ $student->name }}</td>
                                    <td>{{ $student->father_name }}</td>
                                    <td>{{ $student->phone }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3 text-end">
                        <button type="submit" class="btn btn-success btn-lg shadow">
                            <i class="bi bi-check-circle"></i> প্রমোশন সম্পন্ন করুন
                        </button>
                    </div>
                </div>
            </div>
        </form>
    @elseif(request('class_id'))
        <div class="alert alert-warning text-center">এই ক্লাসে কোনো ছাত্র পাওয়া যায়নি।</div>
    @endif
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // সেকশন লোড করার কমন ফাংশন
    function loadSections(classSelectId, sectionSelectId) {
        $(classSelectId).on('change', function() {
            var classId = $(this).val();
            var sectionDropdown = $(sectionSelectId);
            
            if (classId) {
                $.ajax({
                    url: "{{ url('/api/get-sections/') }}/" + classId,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        sectionDropdown.empty();
                        sectionDropdown.append('<option value="">সেকশন নির্বাচন করুন</option>');
                        $.each(data, function(key, value) {
                            sectionDropdown.append('<option value="'+ value.id +'">'+ value.name +'</option>');
                        });
                    }
                });
            } else {
                sectionDropdown.empty();
            }
        });
    }

    // ১. বর্তমান ক্লাসের জন্য সেকশন লোড
    loadSections('#current_class_id', '#current_section_id');
    
    // ২. নেক্সট ক্লাসের জন্য সেকশন লোড
    loadSections('#next_class_id', '#next_section_id');

    // Check All Functionality
    $('#checkAll').click(function() {
        $('.student-check').prop('checked', this.checked);
    });
});

// সার্চ করার পর যাতে সেকশন সিলেক্টেড থাকে (Optional UX improvement)
var urlParams = new URLSearchParams(window.location.search);
if(urlParams.has('class_id') && urlParams.has('section_id')) {
    var classId = urlParams.get('class_id');
    var sectionId = urlParams.get('section_id');
    
    // Manually trigger ajax to load sections and select the correct one
    $.ajax({
        url: "{{ url('/api/get-sections/') }}/" + classId,
        type: "GET",
        dataType: "json",
        success: function(data) {
            var sectionDropdown = $('#current_section_id');
            sectionDropdown.empty();
            $.each(data, function(key, value) {
                var selected = (value.id == sectionId) ? 'selected' : '';
                sectionDropdown.append('<option value="'+ value.id +'" '+selected+'>'+ value.name +'</option>');
            });
        }
    });
}
</script>
@endpush