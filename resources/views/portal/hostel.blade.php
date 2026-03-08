@extends('portal.layout')

@section('title', 'হোস্টেল তথ্য')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-primary">হোস্টেল বিস্তারিত</h5>
            </div>
            <div class="card-body">
                @if($hostel)
                    <div class="row align-items-center">
                        <div class="col-md-4 text-center mb-3 mb-md-0">
                            <i class="bi bi-building display-1 text-secondary"></i>
                        </div>
                        <div class="col-md-8">
                            <h4 class="mb-3">{{ $hostel->room->hostel->name ?? 'Hostel Name' }}</h4>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center ps-0">
                                    <span class="text-muted">রুম নম্বর</span>
                                    <span class="fw-bold">{{ $hostel->room->room_number ?? '-' }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center ps-0">
                                    <span class="text-muted">বেড নম্বর</span>
                                    <span class="fw-bold">{{ $hostel->bed_number ?? '-' }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center ps-0">
                                    <span class="text-muted">যোগদানের তারিখ</span>
                                    <span>{{ \Carbon\Carbon::parse($hostel->join_date)->format('d M, Y') }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center ps-0">
                                    <span class="text-muted">স্ট্যাটাস</span>
                                    <span class="badge bg-success">Active</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-house-door display-4"></i>
                        <p class="mt-3">আপনি কোনো হোস্টেলে অ্যাসাইন করা হননি।</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
