@extends('layouts.admin')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>ফলাফল খুঁজুন</h3>
                    </div>
                    <div class="card-body">
                        @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div> @endif

                        <form action="{{ route('admin.results.marksheet') }}" method="GET" target="_blank">
                            <div class="mb-3">
                                <label for="exam_id" class="form-label">পরীক্ষা</label>
                                <select name="exam_id" id="exam_id" class="form-select" required>
                                    <option value="">-- পরীক্ষা নির্বাচন করুন --</option>
                                    @foreach($exams as $exam)
                                        <option value="{{ $exam->id }}">{{ $exam->name }} ({{ $exam->academic_year }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="class_id" class="form-label">ক্লাস</label>
                                <select name="academic_class_id" id="class_id" class="form-select" required>
                                    <option value="">-- ক্লাস নির্বাচন করুন --</option>
                                    @foreach($classes as $class)
                                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="section_id" class="form-label">সেকশন (ঐচ্ছিক)</label>
                                <select name="section_id" id="section_id" class="form-select">
                                    <option value="">-- প্রথমে ক্লাস নির্বাচন করুন --</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="student_id_search" class="form-label">ছাত্র</label>
                                <select name="student_id" id="student_id_search" class="form-select" required>
                                    <option value="">-- নাম বা রোল দিয়ে ছাত্র খুঁজুন --</option>
                                </select>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">মার্কশিট দেখুন</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            // Fetch sections when class changes
            $('#class_id').on('change', function () {
                var classId = $(this).val();
                var sectionDropdown = $('#section_id');

                if (classId) {
                    sectionDropdown.html('<option value="">লোড হচ্ছে...</option>');
                    $.ajax({
                        url: "{{ url('/api/get-sections') }}/" + classId,
                        type: 'GET',
                        success: function (data) {
                            sectionDropdown.html('<option value="">-- সব সেকশন --</option>');
                            if (data && data.length > 0) {
                                $.each(data, function (key, value) {
                                    sectionDropdown.append('<option value="' + value.id + '">' + value.name + '</option>');
                                });
                            }
                        }
                    });
                } else {
                    sectionDropdown.html('<option value="">-- প্রথমে ক্লাস নির্বাচন করুন --</option>');
                }
            });

            $('#student_id_search').select2({
                theme: "bootstrap-5",
                placeholder: 'নাম বা রোল দিয়ে ছাত্র খুঁজুন',
                ajax: {
                    url: "{{ route('api.search-students') }}",
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            q: params.term,
                            class_id: $('#class_id').val(),
                            section_id: $('#section_id').val()
                        };
                    },
                    processResults: function (data) {
                        return {
                            results: $.map(data, function (item) {
                                return { id: item.id, text: `${item.name} (রোল: ${item.roll_no})` }
                            })
                        };
                    },
                }
            });
        });
    </script>
@endpush