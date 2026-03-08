@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="card shadow-lg border-0 mx-auto" style="max-width: 800px;">
        <div class="card-header bg-warning text-dark">সিট বরাদ্দ এডিট করুন</div>
        <div class="card-body p-4">
            <form action="{{ route('admin.hostel.update', $member->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                {{-- Student Select2 --}}
                <div class="mb-4">
                    <label class="form-label fw-bold">ছাত্র নির্বাচন করুন</label>
                    <select name="student_id" id="student_id" class="form-select" required>
                        <option value="{{ $member->student_id }}" selected>
                            {{ $member->student->name ?? 'N/A' }} ({{ $member->student->roll_no ?? '' }})
                        </option>
                    </select>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">বিল্ডিং</label>
                        <select id="hostel_select" class="form-select" required>
                            <option value="">-- নির্বাচন করুন --</option>
                            @foreach($hostels as $h)
                                <option value="{{ $h->id }}" {{ ($member->room->hostel_id ?? 0) == $h->id ? 'selected' : '' }}>
                                    {{ $h->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">রুম (খালি সিট সহ)</label>
                        <select name="hostel_room_id" id="room_select" class="form-select" required>
                            {{-- JS দিয়ে লোড হবে --}}
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">সিট নম্বর (ঐচ্ছিক)</label>
                        <input type="text" name="seat_number" class="form-control" value="{{ $member->seat_number }}" placeholder="যেমন: A-1">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">বরাদ্দের তারিখ</label>
                        <input type="date" name="join_date" class="form-control" value="{{ $member->join_date }}">
                    </div>
                </div>

                <div class="text-end mt-4">
                    <a href="{{ route('admin.hostel.index') }}" class="btn btn-secondary me-2">ফিরে যান</a>
                    <button type="submit" class="btn btn-primary px-5">আপডেট করুন</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Select2 Student
    $('#student_id').select2({
        theme: "bootstrap-5",
        placeholder: 'ছাত্র খুঁজুন...',
        ajax: {
            url: "{{ route('api.search-students') }}",
            dataType: 'json',
            delay: 250,
            data: function (params) { return { q: params.term }; },
            processResults: function (data) {
                return { results: $.map(data, function (item) {
                    return { id: item.id, text: item.name + ' (' + item.roll_no + ')' }
                })};
            },
        }
    });

    // Hostel Select2
    $('#hostel_select').select2({
        theme: "bootstrap-5",
        placeholder: '-- নির্বাচন করুন --',
    });

    // Load Rooms Function
    function loadRooms(hostelId, selectedRoomId = null) {
        var roomSelect = $('#room_select');
        roomSelect.html('<option value="">লোড হচ্ছে...</option>');

        $.get("{{ url('/api/get-hostel-rooms/') }}/" + hostelId, function(data) {
            roomSelect.html('<option value="">-- রুম নির্বাচন করুন --</option>');
            
            $.each(data, function(index, room) {
                var isSelected = (selectedRoomId == room.id) ? 'selected' : '';
                var color = room.vacant > 0 ? 'text-success' : 'text-danger';
                // এডিটের সময় নিজের রুম ডিজেবল করা যাবে না
                var disabled = (room.vacant > 0 || isSelected) ? '' : 'disabled';
                
                roomSelect.append(`
                    <option value="${room.id}" ${isSelected} ${disabled}>
                        রুম: ${room.room_number} (খালি: ${room.vacant}/${room.capacity})
                    </option>
                `);
            });
        });
    }

    // Initial Load if Hostel Selected
    var initialHostelId = $('#hostel_select').val();
    var initialRoomId = "{{ $member->hostel_room_id }}";
    if(initialHostelId) {
        loadRooms(initialHostelId, initialRoomId);
    }

    // On Change
    $('#hostel_select').on('change', function() {
        var hostelId = $(this).val();
        loadRooms(hostelId);
    });
});
</script>
@endpush
