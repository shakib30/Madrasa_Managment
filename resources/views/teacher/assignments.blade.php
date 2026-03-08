@extends('layouts.admin')

@section('content')
    <div class="container">
        {{-- Form for assigning teachers --}}
        <div class="card mb-4">
            <div class="card-header">
                <h3>শিক্ষকদের দায়িত্ব দিন</h3>
            </div>
            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div> @endif
                @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div> @endif

                <form action="{{ route('admin.teacher-assignments.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label for="teacher_id" class="form-label">শিক্ষক</label>
                            <select name="teacher_id" id="teacher_id" class="form-select" required>
                                <option value="">-- শিক্ষক নির্বাচন করুন --</option>
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="class_id_assign" class="form-label">ক্লাস</label>
                            <select name="academic_class_id" id="class_id_assign" class="form-select" required>
                                <option value="">-- ক্লাস নির্বাচন করুন --</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="section_id_assign" class="form-label">সেকশন</label>
                            <select name="section_id" id="section_id_assign" class="form-select" required>
                                <option value="">-- প্রথমে ক্লাস নির্বাচন করুন --</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="subject_id_assign" class="form-label">বিষয় (ঐচ্ছিক)</label>
                            <select name="subject_id" id="subject_id_assign" class="form-select">
                                <option value="">-- কোনো নির্দিষ্ট বিষয় নয় --</option>
                            </select>
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Assign</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- List of assignments --}}
        <div class="card">
            <div class="card-header">
                <h3>দায়িত্বপ্রাপ্তদের তালিকা</h3>
            </div>
            <div class="card-body">
                <div class="card mb-4 bg-light border-0">
                    <div class="card-body">
                        <form action="{{ route('admin.teacher-assignments.index') }}" method="GET"
                            class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label class="fw-bold">শিক্ষক</label>
                                <select name="teacher_id" class="form-select">
                                    <option value="">সকল শিক্ষক</option>
                                    @foreach($teachers as $t)
                                        <option value="{{ $t->id }}" {{ request('teacher_id') == $t->id ? 'selected' : '' }}>
                                            {{ $t->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="fw-bold">ক্লাস</label>
                                <select name="class_id" class="form-select">
                                    <option value="">সকল ক্লাস</option>
                                    @foreach($classes as $c)
                                        <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>
                                            {{ $c->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i>
                                        খুঁজুন</button>
                                    <a href="{{ route('admin.teacher-assignments.index') }}" class="btn btn-secondary"><i
                                            class="bi bi-arrow-clockwise"></i> রিসেট</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>শিক্ষকের নাম</th>
                            <th>ক্লাস</th>
                            <th>সেকশন</th>
                            <th>বিষয়</th>
                            <th>অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assignments as $assignment)
                            <tr>
                                <td>{{ $assignment->teacher_name }}</td>
                                <td>{{ $assignment->class_name }}</td>
                                <td>{{ $assignment->section_name }}</td>
                                <td>{{ $assignment->subject_name ?? 'N/A (Class Teacher)' }}</td>
                                <td>
                                    <form action="{{ route('admin.teacher-assignments.destroy', $assignment->id) }}"
                                        method="POST" onsubmit="return confirm('Are you sure?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No assignments found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $('#class_id_assign').on('change', function () {
                var classId = $(this).val();
                var sectionDropdown = $('#section_id_assign');
                var subjectDropdown = $('#subject_id_assign');
                sectionDropdown.html('<option value="">লোড হচ্ছে...</option>');
                subjectDropdown.html('<option value="">-- কোনো নির্দিষ্ট বিষয় নয় --</option>');
                if (classId) {
                    // Load Sections
                    $.ajax({
                        url: "{{ url('/api/get-sections/') }}/" + classId,
                        type: 'GET',
                        success: function (data) {
                            sectionDropdown.html('<option value="">-- সেকশন নির্বাচন করুন --</option>');
                            $.each(data, function (key, value) {
                                sectionDropdown.append(`<option value="${value.id}">${value.name}</option>`);
                            });
                        }
                    });

                    // Load Subjects
                    $.ajax({
                        url: "{{ url('/api/get-subjects/') }}/" + classId,
                        type: 'GET',
                        success: function (response) {
                            subjectDropdown.html('<option value="">-- কোনো নির্দিষ্ট বিষয় নয় (Class Teacher) --</option>');
                            // Handle both direct array and object with 'subjects' key
                            let subjects = response.subjects ? response.subjects : response;

                            $.each(subjects, function (key, value) {
                                subjectDropdown.append(`<option value="${value.id}">${value.name}</option>`);
                            });
                        }
                    });
                }
            });
        });
    </script>
@endpush