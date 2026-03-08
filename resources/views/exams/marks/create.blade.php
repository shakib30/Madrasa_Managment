@extends('layouts.admin')

@section('content')
    <div class="container">
        @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div> @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
            </div>
        @endif

        {{-- Filter to select Exam, Class, Subject --}}
        <div class="card mb-4">
            <div class="card-header">
                <h3>নম্বর ইনপুট</h3>
            </div>
            <div class="card-body">
                <form id="filter-form" action="{{ route('admin.marks.create') }}" method="GET"
                    class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label for="exam_id" class="form-label">পরীক্ষা</label>
                        <select name="exam_id" id="exam_id" class="form-select" required>
                            <option value="">-- পরীক্ষা নির্বাচন করুন --</option>
                            @foreach($exams as $exam)
                                <option value="{{ $exam->id }}" {{ request('exam_id') == $exam->id ? 'selected' : '' }}>
                                    {{ $exam->name }} ({{ $exam->academic_year }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="class_id" class="form-label">ক্লাস</label>
                        <select name="academic_class_id" id="class_id" class="form-select" required>
                            <option value="">-- ক্লাস নির্বাচন করুন --</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ request('academic_class_id') == $class->id ? 'selected' : '' }}>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="subject_id" class="form-label">বিষয়</label>
                        <select name="subject_id" id="subject_id" class="form-select" required>
                            <option value="">-- প্রথমে ক্লাস নির্বাচন করুন --</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">ছাত্র খুঁজুন</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Marks Entry Form --}}
        @if($students->count() > 0)
            <form action="{{ route('admin.marks.store') }}" method="POST">
                @csrf
                <input type="hidden" name="exam_id" value="{{ request('exam_id') }}">
                <input type="hidden" name="academic_class_id" value="{{ request('academic_class_id') }}">
                <input type="hidden" name="subject_id" value="{{ request('subject_id') }}">

                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>রোল</th>
                                        <th>নাম</th>
                                        <th>প্রাপ্ত নম্বর</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($students as $student)
                                        <tr>
                                            <td>{{ $student->roll_no }}</td>
                                            <td>{{ $student->name }}</td>
                                            <td>
                                                <input type="number" step="0.01" name="marks[{{ $student->id }}][total_mark]"
                                                    class="form-control" placeholder="নম্বর দিন"
                                                    value="{{ $existingMarks[$student->id] ?? '' }}">
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-end mt-3">
                            <button type="submit" class="btn btn-primary">নম্বর সেভ করুন</button>
                        </div>
                    </div>
                </div>
            </form>
        @elseif(request()->has('exam_id'))
            <div class="alert alert-info">এই ক্লাসে কোনো ছাত্র পাওয়া যায়নি।</div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            function fetchSubjects(classId, selectedSubjectId = null) {
                var subjectDropdown = $('#subject_id');
                if (!classId) {
                    subjectDropdown.html('<option value="">-- প্রথমে ক্লাস নির্বাচন করুন --</option>');
                    return;
                }
                $.ajax({
                    url: "{{ route('api.get-subjects', ['class_id' => ':classId']) }}".replace(':classId', classId),
                    type: 'GET',
                    success: function (data) {
                        subjectDropdown.html('<option value="">-- বিষয় নির্বাচন করুন --</option>');
                        let subjectsList = data.subjects !== undefined ? data.subjects : data;
                        if (subjectsList && subjectsList.length > 0) {
                            $.each(subjectsList, function (key, value) {
                                let isSelected = selectedSubjectId && value.id == selectedSubjectId ? 'selected' : '';
                                subjectDropdown.append(`<option value="${value.id}" ${isSelected}>${value.name}</option>`);
                            });
                        }
                    }
                });
            }

            var initialClassId = $('#class_id').val();
            var selectedSubjectId = "{{ request('subject_id') }}";
            if (initialClassId) {
                fetchSubjects(initialClassId, selectedSubjectId);
            }

            $('#class_id').on('change', function () {
                fetchSubjects($(this).val());
            });
        });
    </script>
@endpush