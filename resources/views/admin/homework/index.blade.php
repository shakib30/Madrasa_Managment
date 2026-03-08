@extends('layouts.admin')

@section('title', 'হোমওয়ার্ক ম্যানেজমেন্ট')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0 text-primary"><i class="bi bi-book me-2"></i>হোমওয়ার্ক</h4>
            <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addHomeworkModal">
                <i class="bi bi-plus-lg me-2"></i>নতুন হোমওয়ার্ক
            </button>
        </div>

        {{-- ফিল্টার সেকশন --}}
        <div class="card mb-4 border-0 shadow-sm bg-light">
            <div class="card-body">
                <form action="{{ route('admin.homework.index') }}" method="GET">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-2">
                            <label class="form-label small fw-bold">ক্লাস</label>
                            <select name="class_id" id="filter_class_id" class="form-select form-select-sm">
                                <option value="">সকল ক্লাস</option>
                                @foreach($classes as $cls)
                                    <option value="{{ $cls->id }}" {{ request('class_id') == $cls->id ? 'selected' : '' }}>
                                        {{ $cls->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold">সেকশন</label>
                            <select name="section_id" id="filter_section_id" class="form-select form-select-sm">
                                <option value="">সকল সেকশন</option>
                                @foreach($sections as $sec)
                                    <option value="{{ $sec->id }}" {{ request('section_id') == $sec->id ? 'selected' : '' }}>
                                        {{ $sec->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold">বিষয়</label>
                            <select name="subject_id" id="filter_subject_id" class="form-select form-select-sm">
                                <option value="">সকল বিষয়</option>
                                @foreach($subjects as $sub)
                                    <option value="{{ $sub->id }}" {{ request('subject_id') == $sub->id ? 'selected' : '' }}>
                                        {{ $sub->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label small fw-bold">শুরু</label>
                            <input type="date" name="start_date" class="form-control form-control-sm"
                                value="{{ request('start_date') }}">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label small fw-bold">শেষ</label>
                            <input type="date" name="end_date" class="form-control form-control-sm"
                                value="{{ request('end_date') }}">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label small fw-bold">পেইজ</label>
                            <select name="per_page" class="form-select form-select-sm">
                                @foreach([10, 20, 30, 50, 100, 500, 1000] as $limit)
                                    <option value="{{ $limit }}" {{ request('per_page', 20) == $limit ? 'selected' : '' }}>
                                        {{ $limit }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex gap-1">
                                <button type="submit" class="btn btn-dark btn-sm w-100 shadow-sm"><i
                                        class="bi bi-search"></i></button>
                                <a href="{{ route('admin.homework.index') }}"
                                    class="btn btn-outline-secondary btn-sm shadow-sm" title="রিসেট"><i
                                        class="bi bi-arrow-counterclockwise"></i></a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>তারিখ</th>
                                <th>ক্লাস</th>
                                <th>বিষয়</th>
                                <th>শিরোনাম</th>
                                <th>জমা দেওয়ার শেষ তারিখ</th>
                                <th>ফাইল</th>
                                <th>অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($homeworks as $hw)
                                <tr>
                                    <td>{{ $hw->created_at->format('d M, Y') }}</td>
                                    <td>{{ $hw->class->name ?? '-' }} ({{ $hw->section->name ?? '-' }})</td>
                                    <td>{{ $hw->subject->name ?? '-' }}</td>
                                    <td>{{ $hw->title }}</td>
                                    <td><span
                                            class="text-danger">{{ \Carbon\Carbon::parse($hw->submission_date)->format('d M, Y') }}</span>
                                    </td>
                                    <td>
                                        @if($hw->attachment)
                                            <a href="{{ asset('storage/' . $hw->attachment) }}" target="_blank"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-download"></i>
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        <form action="{{ route('admin.homework.destroy', $hw->id) }}" method="POST"
                                            onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($homeworks->hasPages())
                    <div class="mt-4 border-top pt-3">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                            <div class="text-muted small">
                                দেখানো হচ্ছে <strong>{{ $homeworks->firstItem() ?? 0 }}</strong> থেকে
                                <strong>{{ $homeworks->lastItem() ?? 0 }}</strong> সর্বমোট
                                <strong>{{ $homeworks->total() }}</strong> টি রেকর্ডের মধ্যে।
                            </div>
                            <div>
                                {{ $homeworks->appends(request()->query())->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Add Modal -->
    <div class="modal fade" id="addHomeworkModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">নতুন হোমওয়ার্ক যোগ করুন</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.homework.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">ক্লাস</label>
                                <select name="class_id" id="hw_class_id" class="form-select" required>
                                    <option value="">নির্বাচন করুন</option>
                                    @foreach($classes as $cls)
                                        <option value="{{ $cls->id }}">{{ $cls->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">সেকশন (ঐচ্ছিক)</label>
                                <select name="section_id" id="hw_section_id" class="form-select">
                                    <option value="">-- প্রথমে ক্লাস নির্বাচন করুন --</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">বিষয়</label>
                                <select name="subject_id" id="hw_subject_id" class="form-select" required>
                                    <option value="">-- প্রথমে ক্লাস নির্বাচন করুন --</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">শিরোনাম</label>
                                <input type="text" name="title" class="form-control" required>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">বিস্তারিত</label>
                                <textarea name="description" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">জমা দেওয়ার শেষ তারিখ</label>
                                <input type="date" name="submission_date" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">ফাইল (ঐচ্ছিক)</label>
                                <input type="file" name="attachment" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">বন্ধ করুন</button>
                        <button type="submit" class="btn btn-primary">সংরক্ষণ করুন</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $('#hw_class_id').on('change', function () {
                var classId = $(this).val();
                var sectionDropdown = $('#hw_section_id');
                var subjectDropdown = $('#hw_subject_id');

                if (classId) {
                    // Fetch Sections
                    sectionDropdown.html('<option value="">লোড হচ্ছে...</option>');
                    $.ajax({
                        url: "{{ url('/api/get-sections') }}/" + classId,
                        type: 'GET',
                        success: function (data) {
                            sectionDropdown.html('<option value="">-- নির্বাচন করুন (ঐচ্ছিক) --</option>');
                            if (data && data.length > 0) {
                                $.each(data, function (key, value) {
                                    sectionDropdown.append('<option value="' + value.id + '">' + value.name + '</option>');
                                });
                            }
                        }
                    });

                    // Fetch Subjects
                    subjectDropdown.html('<option value="">লোড হচ্ছে...</option>');
                    $.ajax({
                        url: "{{ url('/api/get-subjects') }}/" + classId,
                        type: 'GET',
                        success: function (response) {
                            subjectDropdown.html('<option value="">-- বিষয় নির্বাচন করুন --</option>');
                            // API returns { subjects: [...], can_take_general_attendance: bool }
                            var subjects = response.subjects || [];
                            if (subjects.length > 0) {
                                $.each(subjects, function (key, value) {
                                    subjectDropdown.append('<option value="' + value.id + '">' + value.name + '</option>');
                                });
                            }
                        }
                    });
                } else {
                    sectionDropdown.html('<option value="">-- প্রথমে ক্লাস নির্বাচন করুন --</option>');
                    subjectDropdown.html('<option value="">-- প্রথমে ক্লাস নির্বাচন করুন --</option>');
                }
            });

            // Filter JS
            $('#filter_class_id').on('change', function () {
                var classId = $(this).val();
                var sectionDropdown = $('#filter_section_id');
                var subjectDropdown = $('#filter_subject_id');

                if (classId) {
                    // Fetch Sections
                    sectionDropdown.html('<option value="">লোড হচ্ছে...</option>');
                    $.ajax({
                        url: "{{ url('/api/get-sections') }}/" + classId,
                        type: 'GET',
                        success: function (data) {
                            sectionDropdown.html('<option value="">সকল সেকশন</option>');
                            if (data && data.length > 0) {
                                $.each(data, function (key, value) {
                                    sectionDropdown.append('<option value="' + value.id + '">' + value.name + '</option>');
                                });
                            }
                        }
                    });

                    // Fetch Subjects
                    subjectDropdown.html('<option value="">লোড হচ্ছে...</option>');
                    $.ajax({
                        url: "{{ url('/api/get-subjects') }}/" + classId,
                        type: 'GET',
                        success: function (response) {
                            subjectDropdown.html('<option value="">সকল বিষয়</option>');
                            var subjects = response.subjects || [];
                            if (subjects.length > 0) {
                                $.each(subjects, function (key, value) {
                                    subjectDropdown.append('<option value="' + value.id + '">' + value.name + '</option>');
                                });
                            }
                        }
                    });
                } else {
                    sectionDropdown.html('<option value="">সকল সেকশন</option>');
                    subjectDropdown.html('<option value="">সকল বিষয়</option>');
                }
            });
        });
    </script>
@endpush