@extends('portal.layout')

@section('title', 'পরিবহন সুবিধা')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4><i class="bi bi-bus-front text-primary"></i> পরিবহন সুবিধা</h4>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8 mb-4">
            @if($activeApp)
                <!-- Active Transport Details -->
                <div class="card border-0 shadow-sm border-top border-success border-3">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-4">
                            <div class="bg-success bg-opacity-10 p-3 rounded-circle me-3">
                                <i class="bi bi-check-circle-fill text-success fs-3"></i>
                            </div>
                            <div>
                                <h5 class="mb-1 fw-bold text-success">পরিবহন সুবিধা সক্রিয়</h5>
                                <p class="mb-0 text-muted">আপনার জন্য একটি সিট বরাদ্দ করা হয়েছে।</p>
                            </div>
                        </div>

                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="bg-light p-3 rounded">
                                    <h6 class="text-uppercase text-muted small fw-bold mb-3">রুট ও স্টপেজ তথ্য</h6>
                                    <p class="mb-2"><i class="bi bi-signpost-split text-primary me-2"></i> <strong>রুট:</strong> {{ $activeApp->route->title }}</p>
                                    <p class="mb-2"><i class="bi bi-geo-alt text-danger me-2"></i> <strong>স্টপেজ:</strong> {{ $activeApp->stop->stop_name }}</p>
                                    <p class="mb-2"><i class="bi bi-cash text-success me-2"></i> <strong>মাসিক ফি:</strong> ৳{{ number_format($activeApp->stop->monthly_fee) }}</p>
                                    <p class="mb-0"><i class="bi bi-calendar-check text-warning me-2"></i> <strong>শুরুর মাস:</strong> {{ $activeApp->start_month }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="bg-light p-3 rounded h-100">
                                    <h6 class="text-uppercase text-muted small fw-bold mb-3">যানবাহন তথ্য</h6>
                                    @if($activeApp->vehicle)
                                        <p class="mb-2"><i class="bi bi-truck text-primary me-2"></i> <strong>গাড়ি নম্বর:</strong> <span class="badge bg-dark">{{ $activeApp->vehicle->vehicle_number }}</span></p>
                                        <p class="mb-2"><i class="bi bi-person text-info me-2"></i> <strong>ড্রাইভার:</strong> {{ $activeApp->vehicle->driver_name }}</p>
                                        <p class="mb-0"><i class="bi bi-telephone text-success me-2"></i> <strong>মোবাইল:</strong> <a href="tel:{{ $activeApp->vehicle->driver_phone }}">{{ $activeApp->vehicle->driver_phone }}</a></p>
                                    @else
                                        <div class="text-center py-3">
                                            <i class="bi bi-hourglass-split text-warning fs-1 mb-2"></i>
                                            <p class="text-muted mb-0">গাড়ি নির্ধারণ অপেক্ষমান</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @elseif($pendingApp)
                <!-- Pending Application -->
                <div class="card border-0 shadow-sm border-top border-warning border-3">
                    <div class="card-body">
                        <div class="text-center py-5">
                            <i class="bi bi-hourglass-split text-warning fs-1 mb-3 d-block"></i>
                            <h5 class="fw-bold">আপনার আবেদনটি প্রক্রিয়াধীন আছে</h5>
                            <p class="text-muted">আপনি <strong>{{ $pendingApp->route->title }}</strong> রুটে (স্টপেজ: <strong>{{ $pendingApp->stop->stop_name }}</strong>) পরিবহন সুবিধার জন্য আবেদন করেছেন। কর্তৃপক্ষ যাচাই করে অনুমোদন দিলে আপনাকে গাড়ি বরাদ্দ করা হবে।</p>
                            <p class="small text-secondary">আবেদনের তারিখ: {{ date('d M Y', strtotime($pendingApp->application_date)) }}</p>
                        </div>
                    </div>
                </div>
            @else
                <!-- Apply Form -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">নতুন পরিবহন আবেদন</h5>
                        <form action="{{ route('portal.transport.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">রুট নির্বাচন করুন <span class="text-danger">*</span></label>
                                <select name="transport_route_id" id="routeSelect" class="form-select border-primary" required>
                                    <option value="">রুট নির্বাচন করুন</option>
                                    @foreach($routes as $route)
                                        <option value="{{ $route->id }}">{{ $route->title }} ({{ $route->start_point ?? 'N/A' }} থেকে {{ $route->end_point ?? 'N/A' }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3" id="stopSelectDiv" style="display: none;">
                                <label class="form-label">স্টপেজ নির্বাচন করুন <span class="text-danger">*</span></label>
                                <select name="transport_stop_id" id="stopSelect" class="form-select border-primary" required disabled>
                                    <option value="">স্টপেজ নির্বাচন করুন</option>
                                </select>
                                <div id="stopFeeInfo" class="mt-2 text-primary fw-bold" style="display: none;">
                                    মাসিক ফি: ৳<span id="feeAmount">0</span>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label">কোন মাস থেকে চালু করতে চান? <span class="text-danger">*</span></label>
                                <select name="start_month" class="form-select border-primary" required>
                                    @foreach(range(1, 12) as $m)
                                        @php $monthName = date('F', mktime(0, 0, 0, $m, 1)); @endphp
                                        <option value="{{ $monthName }} {{ date('Y') }}" {{ date('n') == $m ? 'selected' : '' }}>{{ $monthName }} {{ date('Y') }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-cursor"></i> আবেদন জমা দিন</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
        
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4 bg-primary text-white">
                <div class="card-body">
                    <h6 class="fw-bold"><i class="bi bi-info-circle"></i> নিয়মাবলী</h6>
                    <ul class="mb-0 ps-3 small" style="line-height: 1.8;">
                        <li>আবেদনের পর কর্তৃপক্ষ সেটি যাচাই করে অনুমোদন করবে।</li>
                        <li>অনুমোদিত হওয়ার পর আপনার মাসিক ফি তে পরিবহনের ফি যুক্ত হবে।</li>
                        <li>গাড়ি নির্ধারিত সময়ে স্টপেজে পৌঁছাবে, তাই নির্দিষ্ট সময়ের আগে উপস্থিত থাকা আবশ্যক।</li>
                        <li>পরিবহন সুবিধা বাতিলের জন্য এক মাস পূর্বে লিখিত আবেদন করতে হবে।</li>
                    </ul>
                </div>
            </div>
            
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="mb-0 fw-bold">যোগাযোগের নম্বর</h6>
                </div>
                <div class="card-body pb-2">
                    <div class="d-flex mb-3">
                        <div class="bg-light p-2 rounded me-3"><i class="bi bi-telephone text-primary fs-4"></i></div>
                        <div>
                            <p class="mb-0 fw-bold">পরিবহন নিয়ন্ত্রক</p>
                            <a href="tel:01700000000" class="text-decoration-none text-muted">01700-000000</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Prepare stops data map from PHP to JS
        const routesData = {
            @foreach($routes as $route)
                "{{ $route->id }}": [
                    @foreach($route->stops as $stop)
                        {
                            id: "{{ $stop->id }}",
                            name: "{{ $stop->stop_name }}",
                            fee: "{{ $stop->monthly_fee }}"
                        },
                    @endforeach
                ],
            @endforeach
        };

        const routeSelect = document.getElementById('routeSelect');
        const stopSelect = document.getElementById('stopSelect');
        const stopSelectDiv = document.getElementById('stopSelectDiv');
        const stopFeeInfo = document.getElementById('stopFeeInfo');
        const feeAmount = document.getElementById('feeAmount');

        if(routeSelect) {
            routeSelect.addEventListener('change', function() {
                const routeId = this.value;
                if(routeId && routesData[routeId] && routesData[routeId].length > 0) {
                    // Populate stops
                    stopSelect.innerHTML = '<option value="">স্টপেজ নির্বাচন করুন</option>';
                    routesData[routeId].forEach(stop => {
                        const option = document.createElement('option');
                        option.value = stop.id;
                        option.textContent = stop.name;
                        option.dataset.fee = stop.fee;
                        stopSelect.appendChild(option);
                    });
                    
                    stopSelect.disabled = false;
                    stopSelectDiv.style.display = 'block';
                    stopFeeInfo.style.display = 'none';
                } else {
                    stopSelect.innerHTML = '<option value="">স্টপেজ নির্বাচন করুন</option>';
                    stopSelect.disabled = true;
                    stopSelectDiv.style.display = 'none';
                    stopFeeInfo.style.display = 'none';
                }
            });

            stopSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                if(this.value && selectedOption.dataset.fee) {
                    feeAmount.textContent = selectedOption.dataset.fee;
                    stopFeeInfo.style.display = 'block';
                } else {
                    stopFeeInfo.style.display = 'none';
                }
            });
        }
    });
</script>
@endpush
