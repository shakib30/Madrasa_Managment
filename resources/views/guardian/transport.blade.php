@extends('layouts.guardian')
@section('title', 'পরিবহন সুবিধা - গার্ডিয়ান পোর্টাল')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1"><i class="bi bi-bus-front text-primary me-2"></i>পরিবহন সুবিধা</h4>
            <p class="text-muted mb-0">আপনার সন্তানের জন্য পরিবহন সুবিধার তথ্যাদি।</p>
        </div>
        
        <div class="bg-white p-2 rounded-3 shadow-sm d-flex align-items-center border">
            <i class="bi bi-people text-primary fs-5 ms-2 me-2"></i>
            <form action="{{ route('guardian.transport') }}" method="GET" class="m-0">
                <select name="student_id" class="form-select border-0 bg-transparent fw-bold text-dark"
                    style="width: 200px; padding-left: 0;" onchange="this.form.submit()">
                    @forelse($students as $navStudent)
                        <option value="{{ $navStudent->id }}" {{ isset($selectedStudent) && $selectedStudent->id == $navStudent->id ? 'selected' : '' }}>
                            {{ $navStudent->name }}
                        </option>
                    @empty
                        <option>কোন সন্তান নেই</option>
                    @endforelse
                </select>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mb-4">
            @if($activeApp)
                <!-- Active Transport Details -->
                <div class="card border-0 shadow-sm border-top border-success border-3">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-4">
                            <div class="bg-success bg-opacity-10 p-3 rounded-circle me-3">
                                <i class="bi bi-check-circle-fill text-success fs-3"></i>
                            </div>
                            <div>
                                <h5 class="mb-1 fw-bold text-success">পরিবহন সুবিধা সক্রিয়</h5>
                                <p class="mb-0 text-muted"><strong>{{ $selectedStudent->name }}</strong>-এর জন্য একটি সিট বরাদ্দ করা হয়েছে।</p>
                            </div>
                        </div>

                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="bg-light p-3 rounded h-100">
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
                    <div class="card-body p-4">
                        <div class="text-center py-5">
                            <i class="bi bi-hourglass-split text-warning fs-1 mb-3 d-block"></i>
                            <h5 class="fw-bold">আবেদনটি প্রক্রিয়াধীন আছে</h5>
                            <p class="text-muted">আপনি <strong>{{ $selectedStudent->name }}</strong>-এর জন্য <strong>{{ $pendingApp->route->title }}</strong> রুটে (স্টপেজ: <strong>{{ $pendingApp->stop->stop_name }}</strong>) পরিবহন সুবিধার আবেদন করেছেন। কর্তৃপক্ষ যাচাই করে অনুমোদন দিলে গাড়ি বরাদ্দ করা হবে।</p>
                            <p class="small text-secondary mb-0">আবেদনের তারিখ: {{ date('d M Y', strtotime($pendingApp->application_date)) }}</p>
                        </div>
                    </div>
                </div>
            @else
                <!-- Apply Form -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">নতুন পরিবহন আবেদন ({{ $selectedStudent->name }})</h5>
                        <form action="{{ route('guardian.transport.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="student_id" value="{{ $selectedStudent->id }}">
                            
                            <div class="mb-3">
                                <label class="form-label text-muted fw-bold small">রুট নির্বাচন করুন <span class="text-danger">*</span></label>
                                <select name="transport_route_id" id="routeSelect" class="form-select border-primary" required>
                                    <option value="">রুট নির্বাচন করুন</option>
                                    @foreach($routes as $route)
                                        <option value="{{ $route->id }}">{{ $route->title }} ({{ $route->start_point ?? 'N/A' }} থেকে {{ $route->end_point ?? 'N/A' }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3" id="stopSelectDiv" style="display: none;">
                                <label class="form-label text-muted fw-bold small">স্টপেজ নির্বাচন করুন <span class="text-danger">*</span></label>
                                <select name="transport_stop_id" id="stopSelect" class="form-select border-primary" required disabled>
                                    <option value="">স্টপেজ নির্বাচন করুন</option>
                                </select>
                                <div id="stopFeeInfo" class="mt-2 text-primary fw-bold" style="display: none;">
                                    মাসিক ফি: ৳<span id="feeAmount">0</span>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label text-muted fw-bold small">কোন মাস থেকে চালু করতে চান? <span class="text-danger">*</span></label>
                                <select name="start_month" class="form-select border-primary" required>
                                    @foreach(range(1, 12) as $m)
                                        @php $monthName = date('F', mktime(0, 0, 0, $m, 1)); @endphp
                                        <option value="{{ $monthName }} {{ date('Y') }}" {{ date('n') == $m ? 'selected' : '' }}>{{ $monthName }} {{ date('Y') }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold"><i class="bi bi-cursor me-2"></i> আবেদন জমা দিন</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
        
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4 bg-primary text-white">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-info-circle me-2"></i> নিয়মাবলী</h6>
                    <ul class="mb-0 ps-3 small" style="line-height: 1.8;">
                        <li>আবেদনের পর কর্তৃপক্ষ সেটি যাচাই করে অনুমোদন করবে।</li>
                        <li>অনুমোদিত হওয়ার পর শিক্ষার্থীর মাসিক ফি তে পরিবহনের ফি যুক্ত হবে।</li>
                        <li>গাড়ি নির্ধারিত সময়ে স্টপেজে পৌঁছাবে, তাই নির্দিষ্ট সময়ের আগে উপস্থিত থাকা আবশ্যক।</li>
                        <li>পরিবহন সুবিধা বাতিলের জন্য এক মাস পূর্বে লিখিত আবেদন করতে হবে।</li>
                    </ul>
                </div>
            </div>
            
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-telephone me-2 text-primary"></i>যোগাযোগের নম্বর</h6>
                </div>
                <div class="card-body pt-0 pb-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-light p-3 rounded-circle me-3"><i class="bi bi-headset text-primary fs-4"></i></div>
                        <div>
                            <p class="mb-0 fw-bold text-dark">পরিবহন নিয়ন্ত্রক</p>
                            <a href="tel:01700000000" class="text-decoration-none text-muted">01700-000000</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const routesData = {
            @foreach($routes as $route)
                "{{ $route->id }}": [
                    @foreach($route->stops as $stop)
                        { id: "{{ $stop->id }}", name: "{{ $stop->stop_name }}", fee: "{{ $stop->monthly_fee }}" },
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
@endsection
