@extends('portal.layout')

@section('title', 'সিট প্ল্যান')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0">আমার সিট প্ল্যান</h5>
            </div>
            <div class="card-body py-5">
                @if($seatPlan)
                    <div class="mb-4">
                        <i class="bi bi-person-workspace display-1 text-primary"></i>
                    </div>
                    <h2 class="fw-bold mb-3">{{ $seatPlan->room_number }}</h2>
                    <p class="text-muted mb-4">রুম নম্বর</p>
                    
                    <div class="row g-3 justify-content-center">
                        <div class="col-6">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted d-block">রোল (শুরু)</small>
                                <strong>{{ $seatPlan->start_roll }}</strong>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted d-block">রোল (শেষ)</small>
                                <strong>{{ $seatPlan->end_roll }}</strong>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center text-muted">
                        <i class="bi bi-exclamation-circle display-4"></i>
                        <p class="mt-3">আপনার জন্য কোনো সিট বরাদ্দ করা হয়নি।</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
