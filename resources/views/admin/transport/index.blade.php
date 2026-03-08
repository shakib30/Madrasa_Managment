@extends('layouts.admin')
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4><i class="bi bi-bus-front text-primary"></i> পরিবহন ব্যবস্থাপনা</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRouteModal"><i
                    class="bi bi-plus-circle"></i> নতুন রুট</button>
        </div>
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button"
        class="btn-close" data-bs-dismiss="alert"></button></div>@endif

        <div class="row g-3">
            @forelse($routes as $route)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="fw-bold"><i class="bi bi-signpost-split text-primary"></i> {{ $route->route_name }}</h5>
                            <div class="mb-2"><small class="text-muted"><i class="bi bi-truck"></i>
                                    {{ $route->vehicle_no ?? 'N/A' }}</small></div>
                            <div class="mb-2"><small><i class="bi bi-person"></i> {{ $route->driver_name ?? 'N/A' }} | <i
                                        class="bi bi-phone"></i> {{ $route->driver_phone ?? 'N/A' }}</small></div>
                            <div class="mb-2"><span
                                    class="badge bg-success">৳{{ number_format($route->monthly_fee) }}/মাস</span> <span
                                    class="badge bg-info">{{ $route->students_count }} ছাত্র</span></div>
                            <hr>
                            <form action="{{ route('admin.transport.destroy', $route->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> মুছুন</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5"><i class="bi bi-bus-front fs-1"></i>
                    <p>কোনো পরিবহন রুট নেই</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="modal fade" id="addRouteModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admin.transport.store') }}" method="POST">@csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">নতুন রুট</h5><button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3"><label class="form-label">রুটের নাম *</label><input type="text" name="route_name"
                                class="form-control" required></div>
                        <div class="mb-3"><label class="form-label">গাড়ি নম্বর</label><input type="text" name="vehicle_no"
                                class="form-control"></div>
                        <div class="row">
                            <div class="col-6 mb-3"><label class="form-label">ড্রাইভারের নাম</label><input type="text"
                                    name="driver_name" class="form-control"></div>
                            <div class="col-6 mb-3"><label class="form-label">ড্রাইভারের ফোন</label><input type="text"
                                    name="driver_phone" class="form-control"></div>
                        </div>
                        <div class="mb-3"><label class="form-label">মাসিক ফি (৳) *</label><input type="number"
                                name="monthly_fee" class="form-control" required></div>
                    </div>
                    <div class="modal-footer"><button type="submit" class="btn btn-primary">সেভ</button></div>
                </div>
            </form>
        </div>
    </div>
@endsection