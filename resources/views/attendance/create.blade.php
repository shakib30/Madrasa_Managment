@extends('layouts.admin')

@section('content')
    <div class="container">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-calendar-check"></i> হাজিরা গ্রহণ করুন</h4>
            </div>
            <div class="card-body">
                <form id="attendanceForm">
                    @csrf
                    <div class="row g-3 align-items-end mb-4">
                        <div class="col-md-3">
                            <label class="fw-bold">ক্লাস</label>
                            <select name="academic_class_id" id="class_id" class="form-select" required>
                                <option value="">-- নির্বাচন করুন --</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="fw-bold">সেকশন</label>
                            <select name="section_id" id="section_id" class="form-select" required>
                                <option value="">-- আগে ক্লাস দিন --</option>
                            </select>
                        </div>

                        {{-- SUBJECT DROPDOWN (NEW) --}}
                        <div class="col-md-3">
                            <label class="fw-bold">বিষয় / ধরন</label>
                            <select name="subject_id" id="subject_id" class="form-select">
                                <option value="">🔴 জেনারেল / দৈনিক হাজিরা</option>
                                {{-- AJAX দিয়ে সাবজেক্ট লোড হবে --}}
                            </select>

                        </div>

                        <div class="col-md-2">
                            <label class="fw-bold">তারিখ</label>
                            <input type="date" name="attendance_date" id="date" class="form-control"
                                value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>

                    <div class="d-grid gap-2 mb-3">
                        <button type="button" id="loadStudents" class="btn btn-info text-white">ছাত্র লোড করুন</button>
                    </div>

                    {{-- Student List Table --}}
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light text-center">
                                <tr>
                                    <th>রোল</th>
                                    <th>নাম</th>
                                    <th width="35%">স্ট্যাটাস</th>
                                </tr>
                            </thead>
                            <tbody id="student_list">
                                <tr>
                                    <td colspan="3" class="text-center text-muted">প্রথমে উপরের তথ্য দিয়ে 'ছাত্র লোড করুন'
                                        বাটনে চাপুন।</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-success px-5 btn-lg"><i class="bi bi-save"></i> হাজিরা সেভ
                            করুন</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {

            // ১. ক্লাস বদলালে সেকশন এবং সাবজেক্ট লোড করা
            $('#class_id').on('change', function () {
                var classId = $(this).val();

                // সেকশন লোড
                $.get("{{ url('/api/get-sections/') }}/" + classId, function (data) {
                    $('#section_id').html('<option value="">-- সেকশন --</option>');
                    $.each(data, function (k, v) { $('#section_id').append(`<option value="${v.id}">${v.name}</option>`); });
                });

                // সাবজেক্ট লোড
                $.get("{{ url('/api/get-subjects/') }}/" + classId, function (response) {
                    var options = '';
                    if (response.can_take_general_attendance) {
                        options += '<option value="">🔴 জেনারেল / দৈনিক হাজিরা</option>';
                    } else {
                        options += '<option value="">-- সাবজেক্ট নির্বাচন করুন --</option>';
                    }

                    $.each(response.subjects, function (k, v) {
                        options += `<option value="${v.id}">${v.name}</option>`;
                    });

                    $('#subject_id').html(options);
                });
            });

            // ২. ছাত্র এবং আগের হাজিরা লোড করা
            $('#loadStudents').click(function () {
                var classId = $('#class_id').val();
                var sectionId = $('#section_id').val();
                var subjectId = $('#subject_id').val();
                var date = $('#date').val();

                if (!classId || !sectionId) { alert('ক্লাস এবং সেকশন নির্বাচন করুন!'); return; }

                $.ajax({
                    url: "{{ route('api.get-students-for-attendance') }}",
                    type: "GET",
                    data: { class_id: classId, section_id: sectionId, date: date, subject_id: subjectId },
                    success: function (res) {
                        var html = '';
                        $.each(res.students, function (k, st) {
                            var status = res.attendance[st.id] || 'present'; // Default Present

                            html += `
                            <tr>
                                <td class="text-center fw-bold">${st.roll_no}</td>
                                <td>${st.name}</td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <input type="radio" class="btn-check" name="attendances[${st.id}]" value="present" id="p_${st.id}" ${status == 'present' ? 'checked' : ''}>
                                        <label class="btn btn-outline-success" for="p_${st.id}">P</label>

                                        <input type="radio" class="btn-check" name="attendances[${st.id}]" value="absent" id="a_${st.id}" ${status == 'absent' ? 'checked' : ''}>
                                        <label class="btn btn-outline-danger" for="a_${st.id}">A</label>

                                        <input type="radio" class="btn-check" name="attendances[${st.id}]" value="late" id="l_${st.id}" ${status == 'late' ? 'checked' : ''}>
                                        <label class="btn btn-outline-warning" for="l_${st.id}">L</label>

                                        <input type="radio" class="btn-check" name="attendances[${st.id}]" value="leave" id="lv_${st.id}" ${status == 'leave' ? 'checked' : ''}>
                                        <label class="btn btn-outline-info" for="lv_${st.id}">Lv</label>
                                    </div>
                                </td>
                            </tr>
                        `;
                        });
                        $('#student_list').html(html);
                    },
                    error: function (xhr) {
                        if (xhr.status === 403) alert(xhr.responseJSON.error);
                        else alert('ডাটা লোড করতে সমস্যা হয়েছে।');
                        $('#student_list').html('');
                    }
                });
            });

            // ৩. হাজিরা সেভ করা
            $('#attendanceForm').submit(function (e) {
                e.preventDefault();
                $.ajax({
                    url: "{{ route('admin.attendance.store') }}",
                    type: "POST",
                    data: $(this).serialize(),
                    success: function (res) {
                        alert(res.success);
                    },
                    error: function () {
                        alert('সেভ করতে সমস্যা হয়েছে।');
                    }
                });
            });
        });
    </script>
@endpush