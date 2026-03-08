<!DOCTYPE html>
<html lang="bn">

<head>
    <title>ফলাফল অনুসন্ধান | {{ $settings['site_name'] ?? config('app.name') }}</title>
    @include('partials.public-head')
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <style>
        .select2-container--bootstrap-5 .select2-selection {
            font-size: 1rem;
            min-height: calc(3.5rem + 2px);
            padding: 1rem 0.75rem;
            border-radius: 0.75rem !important;
        }

        .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
            line-height: 1.5;
            padding-left: 0;
        }
    </style>
</head>

<body style="background:var(--light);">
    @include('partials.public-navbar')

    <div class="page-header">
        <h1><i class="bi bi-mortarboard me-2"></i>ফলাফল অনুসন্ধান</h1>
        <p>ফলাফল জানতে নিচের তথ্যগুলো প্রদান করুন</p>
    </div>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-md-5">
                        @if(session('error'))
                            <div class="alert alert-danger rounded-3">{{ session('error') }}</div>
                        @endif

                        <form action="{{ route('results.check') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold">পরীক্ষা নির্বাচন করুন</label>
                                <select name="exam_id" class="form-select form-select-lg rounded-3" required>
                                    <option value="">-- নির্বাচন করুন --</option>
                                    @foreach($exams as $exam)
                                        <option value="{{ $exam->id }}" {{ old('exam_id') == $exam->id ? 'selected' : '' }}>
                                            {{ $exam->name }} ({{ $exam->academic_year }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">শ্রেণি নির্বাচন করুন</label>
                                <select name="academic_class_id" id="academic_class_id"
                                    class="form-select form-select-lg rounded-3" required>
                                    <option value="">-- নির্বাচন করুন --</option>
                                    @foreach($classes as $class)
                                        <option value="{{ $class->id }}" {{ old('academic_class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">সেকশন (ঐচ্ছিক)</label>
                                <select name="section_id" id="section_id" class="form-select form-select-lg rounded-3">
                                    <option value="">-- প্রথমে শ্রেণি নির্বাচন করুন --</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">শিক্ষার্থী নির্বাচন করুন</label>
                                <select name="student_id" id="student_id_search"
                                    class="form-select form-select-lg rounded-3" required>
                                    <option value="">-- নাম বা রোল দিয়ে শিক্ষার্থী খুঁজুন --</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-3 fw-bold"><i
                                    class="bi bi-search me-2"></i>ফলাফল দেখুন</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.public-footer')
    <!-- jQuery and Select2 JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function () {
            // Fetch sections when class changes
            $('#academic_class_id').on('change', function () {
                var classId = $(this).val();
                var sectionDropdown = $('#section_id');

                if (classId) {
                    sectionDropdown.html('<option value="">লোড হচ্ছে...</option>');
                    $.ajax({
                        url: "{{ url('/api/public/get-sections') }}/" + classId,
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
                    sectionDropdown.html('<option value="">-- প্রথমে শ্রেণি নির্বাচন করুন --</option>');
                }
            });

            $('#student_id_search').select2({
                theme: "bootstrap-5",
                placeholder: 'নাম বা রোল দিয়ে শিক্ষার্থী খুঁজুন',
                ajax: {
                    url: "{{ route('api.public.search-students') }}",
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            q: params.term,
                            class_id: $('#academic_class_id').val(),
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
                    cache: true
                }
            });
        });
    </script>
</body>

</html>