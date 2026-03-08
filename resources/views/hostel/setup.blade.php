@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row g-4">
        {{-- Left Column: Forms --}}
        <div class="col-lg-4">
            
            {{-- 1. Add Building --}}
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-building"></i> নতুন ভবন যোগ করুন</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.hostel.setup.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-muted">ভবনের নাম</label>
                            <input type="text" name="name" class="form-control" placeholder="যেমন: উসমান (রা:) ভবন" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">ঠিকানা/বর্ণনা</label>
                            <textarea name="address" class="form-control" rows="2"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-plus-circle"></i> সেভ করুন</button>
                    </form>
                </div>
            </div>

            {{-- 2. Add Room --}}
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold text-success"><i class="bi bi-door-open"></i> নতুন রুম কনফিগারেশন</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.hostel.setup.room.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-muted">ভবন নির্বাচন করুন</label>
                            <select name="hostel_id" class="form-select" required>
                                @foreach($hostels as $h)
                                    <option value="{{ $h->id }}">{{ $h->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row g-2">
                            <div class="col-6 mb-3">
                                <label class="form-label text-muted">রুম নং</label>
                                <input type="text" name="room_number" class="form-control" placeholder="101" required>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label text-muted">মোট সিট</label>
                                <input type="number" name="capacity" class="form-control" placeholder="5" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success w-100"><i class="bi bi-plus-circle"></i> রুম যুক্ত করুন</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Right Column: List --}}
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-list-ul"></i> ভবন ও রুমের তালিকা</h5>
                    <span class="badge bg-secondary">{{ $hostels->count() }} টি ভবন</span>
                </div>
                <div class="card-body p-0">
                    @if($hostels->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-inbox display-4"></i>
                            <p class="mt-2">কোনো তথ্য পাওয়া যায়নি</p>
                        </div>
                    @else
                        <div class="accordion accordion-flush" id="hostelAccordion">
                            @foreach($hostels as $key => $hostel)
                            <div class="accordion-item border-bottom">
                                <h2 class="accordion-header" id="heading{{ $key }}">
                                    <button class="accordion-button collapsed bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $key }}">
                                        <div class="d-flex align-items-center w-100">
                                            <i class="bi bi-building me-2 text-primary"></i>
                                            <span class="fw-bold text-dark">{{ $hostel->name }}</span> 
                                            <span class="badge bg-info rounded-pill ms-auto me-3">{{ $hostel->rooms->count() }} টি রুম</span>
                                        </div>
                                    </button>
                                </h2>
                                <div id="collapse{{ $key }}" class="accordion-collapse collapse" data-bs-parent="#hostelAccordion">
                                    <div class="accordion-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-hover mb-0 align-middle">
                                                <thead class="table-light text-secondary small text-uppercase">
                                                    <tr>
                                                        <th class="ps-4">রুম নং</th>
                                                        <th class="text-center">মোট সিট</th>
                                                        <th class="text-center">বুকড</th>
                                                        <th class="text-center">খালি</th>
                                                        <th class="text-end pe-4">অ্যাকশন</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($hostel->rooms as $room)
                                                    @php 
                                                        $occupied = $room->members->count();
                                                        $vacant = $room->capacity - $occupied;
                                                    @endphp
                                                    <tr>
                                                        <td class="ps-4 fw-bold text-dark">{{ $room->room_number }}</td>
                                                        <td class="text-center"><span class="badge bg-secondary">{{ $room->capacity }}</span></td>
                                                        <td class="text-center"><span class="badge bg-danger">{{ $occupied }}</span></td>
                                                        <td class="text-center"><span class="badge bg-success">{{ $vacant }}</span></td>
                                                        <td class="text-end pe-4">
                                                            <div class="btn-group btn-group-sm">
                                                                <button type="button" class="btn btn-outline-primary" 
                                                                        data-bs-toggle="modal" 
                                                                        data-bs-target="#editRoomModal{{ $room->id }}"
                                                                        title="এডিট">
                                                                    <i class="bi bi-pencil"></i>
                                                                </button>
                                                                <form action="{{ route('admin.hostel.room.destroy', $room->id) }}" method="POST" onsubmit="return confirm('আপনি কি নিশ্চিত যে আপনি এই রুমটি ডিলিট করতে চান?')" class="d-inline">
                                                                    @csrf @method('DELETE')
                                                                    <button class="btn btn-outline-danger" title="ডিলিট"><i class="bi bi-trash"></i></button>
                                                                </form>
                                                            </div>

                                                            <!-- Edit Modal -->
                                                            <div class="modal fade text-start" id="editRoomModal{{ $room->id }}" tabindex="-1">
                                                                <div class="modal-dialog modal-dialog-centered">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header bg-light">
                                                                            <h5 class="modal-title"><i class="bi bi-pencil-square"></i> রুম এডিট করুন</h5>
                                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                                        </div>
                                                                        <form action="{{ route('admin.hostel.setup.room.update', $room->id) }}" method="POST">
                                                                            @csrf @method('PUT')
                                                                            <div class="modal-body">
                                                                                <div class="mb-3">
                                                                                    <label class="form-label">রুম নং</label>
                                                                                    <input type="text" name="room_number" class="form-control" value="{{ $room->room_number }}" required>
                                                                                </div>
                                                                                <div class="mb-3">
                                                                                    <label class="form-label">মোট সিট</label>
                                                                                    <input type="number" name="capacity" class="form-control" value="{{ $room->capacity }}" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="modal-footer bg-light">
                                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">বন্ধ করুন</button>
                                                                                <button type="submit" class="btn btn-primary">আপডেট করুন</button>
                                                                            </div>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @empty
                                                    <tr>
                                                        <td colspan="5" class="text-center text-muted py-3">কোনো রুম নেই</td>
                                                    </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection