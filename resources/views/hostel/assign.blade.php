@extends('layouts.admin')

@section('content')
    <div class="container">
        <div class="card shadow-lg border-0 mx-auto" style="max-width: 800px;">
            <div class="card-header bg-primary text-white">নতুন সিট বরাদ্দ দিন</div>
            <div class="card-body p-4">
                <form action="{{ route('admin.hostel.store') }}" method="POST">
                    @csrf

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">ক্লাস</label>
                            <select id="hostel_class_id" class="form-select">
                                <option value="">-- নির্বাচন করুন --</option>
                                @foreach(\App\Models\AcademicClass::where('status', 1)->get() as $cls)
                                    <option value="{{ $cls->id }}">{{ $cls->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">সেকশন (ঐচ্ছিক)</label>
                            <select id="hostel_section_id" class="form-select">
                                <option value="">-- প্রথমে ক্লাস নির্বাচন করুন --</option>
                            </select>
                        </div>
                    </div>

                    {{-- Student Select2 --}}
                    <div class="mb-4">
                        <label class="form-label fw-bold">ছাত্র নির্বাচন করুন <span class="text-danger">*</span></label>
                        <select name="student_id" id="student_id" class="form-select" required></select>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">বিল্ডিং</label>
                            <select id="hostel_select" class="form-select" required>
                                <option value="">-- নির্বাচন করুন --</option>
                                @foreach($hostels as $h)
                                    <option value="{{ $h->id }}">{{ $h->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">রুম (খালি সিট সহ)</label>
                            <select name="hostel_room_id" id="room_select" class="form-select" required>
                                <option value="">-- আগে বিল্ডিং দিন --</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">সিট নম্বর (ঐচ্ছিক)</label>
                            <input type="text" name="seat_number" class="form-control" placeholder="যেমন: A-1">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">বরাদ্দের তারিখ</label>
                            <input type="date" name="join_date" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-success px-5">বরাদ্দ দিন</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            // Dynamic section fetching
            $('#hostel_class_id').on('change', function() {
                var classId = $(this).val();
                var sectionDropdown = $('#hostel_section_id');
                
                if (classId) {
                    sectionDropdown.html('<option value="">লোড হচ্ছে...</option>');
                    $.ajax({
                        url: "{{ url('/api/get-sections') }}/" + classId,
                        type: 'GET',
                        success: function(data) {
                            sectionDropdown.html('<option value="">-- সব সেকশন --</option>');
                            if (data && data.length > 0) {
                                $.each(data, function(key, value) {
                                    sectionDropdown.append('<option value="' + value.id + '">' + value.name + '</option>');
                                });
                            }
                        }
                    });
                } else {
                    sectionDropdown.html('<option value="">-- প্রথমে ক্লাস নির্বাচন করুন --</option>');
                }
            });

            // Select2 Student
            $('#student_id').select2({
                theme: "bootstrap-5",
                placeholder: 'ছাত্র খুঁজুন...',
                ajax: {
                    url: "{{ route('api.search-students') }}",
                    dataType: 'json',
                    delay: 250,
                    data: function (params) { 
                        return { 
                            q: params.term,
                            class_id: $('#hostel_class_id').val(),
                            section_id: $('#hostel_section_id').val()
                        }; 
                    },
                    processResults: function (data) {
                        return {
                            results: $.map(data, function (item) {
                                return { id: item.id, text: item.name + ' (' + item.roll_no + ')' }
                            })
                        };
                    },
                }
            });

            // Hostel Select2
            $('#hostel_select').select2({
                theme: "bootstrap-5",
                placeholder: '-- নির্বাচন করুন --',
            });

            // Hostel -> Room Logic
            $('#hostel_select').on('change', function () {
                var hostelId = $(this).val();
                var roomSelect = $('#room_select');

                roomSelect.html('<option value="">লোড হচ্ছে...</option>');

                $.get("{{ url('/api/get-hostel-rooms/') }}/" + hostelId, function (data) {
                    roomSelect.html('<option value="">-- রুম নির্বাচন করুন --</option>');

                    $.each(data, function (index, room) {
                        var color = room.vacant > 0 ? 'text-success' : 'text-danger';
                        var disabled = room.vacant > 0 ? '' : 'disabled';

                        roomSelect.append(`
                        <option value="${room.id}" ${disabled}>
                            রুম: ${room.room_number} (খালি: ${room.vacant}/${room.capacity})
                        </option>
                    `);
                    });
                });
            });
        });
    </script>
@endpush