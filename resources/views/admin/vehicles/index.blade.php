@extends('layouts.admin')
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4><i class="bi bi-truck text-primary"></i> যানবাহন ব্যবস্থাপনা</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addVehicleModal"><i
                    class="bi bi-plus-circle"></i> নতুন গাড়ি</button>
        </div>
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button"
        class="btn-close" data-bs-dismiss="alert"></button></div>@endif

        <div class="row g-3">
            @forelse($vehicles as $vehicle)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="fw-bold"><i class="bi bi-truck text-primary"></i> {{ $vehicle->vehicle_number }}</h5>
                            <div class="mb-2"><small class="text-muted"><i class="bi bi-bookmark"></i>
                                    মডেল: {{ $vehicle->vehicle_model ?? 'N/A' }}</small></div>
                            <div class="mb-2"><small><i class="bi bi-person"></i> {{ $vehicle->driver_name ?? 'N/A' }} | <i
                                        class="bi bi-phone"></i> {{ $vehicle->driver_phone ?? 'N/A' }}</small></div>
                            <div class="mb-2"><span class="badge bg-info">আসন: {{ $vehicle->seat_capacity }}</span>
                                @if($vehicle->status)
                                    <span class="badge bg-success">সক্রিয়</span>
                                @else
                                    <span class="badge bg-danger">নিষ্ক্রিয়</span>
                                @endif
                            </div>
                            <hr>
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                data-bs-target="#editVehicleModal{{ $vehicle->id }}"><i class="bi bi-pencil"></i> এডিট</button>
                            <form action="{{ route('admin.transport-vehicles.destroy', $vehicle->id) }}" method="POST"
                                class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('আপনি কি নিশ্চিত?')"><i
                                        class="bi bi-trash"></i> মুছুন</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Edit Modal -->
                <div class="modal fade" id="editVehicleModal{{ $vehicle->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <form action="{{ route('admin.transport-vehicles.update', $vehicle->id) }}" method="POST">
                            @csrf @method('PUT')
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">গাড়ির তথ্য এডিট</h5><button type="button" class="btn-close"
                                        data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3"><label class="form-label">গাড়ি নম্বর *</label><input type="text"
                                            name="vehicle_number" class="form-control" value="{{ $vehicle->vehicle_number }}"
                                            required></div>
                                    <div class="mb-3"><label class="form-label">গাড়ির মডেল</label><input type="text"
                                            name="vehicle_model" class="form-control" value="{{ $vehicle->vehicle_model }}">
                                    </div>
                                    <div class="row">
                                        <div class="col-6 mb-3"><label class="form-label">ড্রাইভারের নাম *</label><input
                                                type="text" name="driver_name" class="form-control"
                                                value="{{ $vehicle->driver_name }}" required></div>
                                        <div class="col-6 mb-3"><label class="form-label">ড্রাইভারের ফোন *</label><input
                                                type="text" name="driver_phone" class="form-control"
                                                value="{{ $vehicle->driver_phone }}" required></div>
                                    </div>
                                    <div class="mb-3"><label class="form-label">আসন সংখ্যা *</label><input type="number"
                                            name="seat_capacity" class="form-control" value="{{ $vehicle->seat_capacity }}"
                                            required></div>
                                    <div class="mb-3"><label class="form-label">নোট</label><textarea name="note"
                                            class="form-control">{{ $vehicle->note }}</textarea></div>
                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" name="status" value="1"
                                            id="statusCheck{{ $vehicle->id }}" {{ $vehicle->status ? 'checked' : '' }}>
                                        <label class="form-check-label" for="statusCheck{{ $vehicle->id }}">সক্রিয়</label>
                                    </div>
                                </div>
                                <div class="modal-footer"><button type="submit" class="btn btn-primary">আপডেট</button></div>
                            </div>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5"><i class="bi bi-truck fs-1"></i>
                    <p>কোনো গাড়ি নিবন্ধিত নেই</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Add Modal -->
    <div class="modal fade" id="addVehicleModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admin.transport-vehicles.store') }}" method="POST">@csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">নতুন গাড়ি যুক্ত করুন</h5><button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3"><label class="form-label">গাড়ি নম্বর *</label><input type="text"
                                name="vehicle_number" class="form-control" required></div>
                        <div class="mb-3"><label class="form-label">গাড়ির মডেল</label><input type="text"
                                name="vehicle_model" class="form-control"></div>
                        <div class="row">
                            <div class="col-6 mb-3"><label class="form-label">ড্রাইভারের নাম *</label><input type="text"
                                    name="driver_name" class="form-control" required></div>
                            <div class="col-6 mb-3"><label class="form-label">ড্রাইভারের ফোন *</label><input type="text"
                                    name="driver_phone" class="form-control" required></div>
                        </div>
                        <div class="mb-3"><label class="form-label">আসন সংখ্যা *</label><input type="number"
                                name="seat_capacity" class="form-control" required></div>
                        <div class="mb-3"><label class="form-label">নোট</label><textarea name="note"
                                class="form-control"></textarea></div>
                        <div class="mb-3 form-check" style="display: none;">
                            <input type="checkbox" class="form-check-input" name="status" value="1" checked>
                        </div>
                    </div>
                    <div class="modal-footer"><button type="submit" class="btn btn-primary">সেভ</button></div>
                </div>
            </form>
        </div>
    </div>
@endsection