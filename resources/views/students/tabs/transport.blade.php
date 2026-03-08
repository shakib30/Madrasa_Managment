<div class="tab-pane fade" id="transport">
    <div class="card border-0 shadow-sm mt-3">
        <div class="card-header bg-white border-bottom-0 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 text-primary"><i class="bi bi-bus-front"></i> পরিবহন তথ্য</h5>
        </div>
        <div class="card-body">
            @php
                $activeApp = $student->transportApplications->where('status', 'Approved')->first();
                $pendingApp = $student->transportApplications->where('status', 'Pending')->first();
            @endphp

            @if($activeApp)
                <div class="alert alert-success d-flex align-items-center mb-4">
                    <i class="bi bi-check-circle-fill fs-4 me-3"></i>
                    <div>
                        <h6 class="alert-heading mb-1 text-success fw-bold">শিক্ষার্থী পরিবহন সুবিধা গ্রহণ করছে</h6>
                        <p class="mb-0 small">যোগদানের তারিখ:
                            {{ date('d M Y', strtotime($activeApp->application_date)) ?? 'N/A' }}</p>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card h-100 bg-light border-0">
                            <div class="card-body">
                                <h6 class="text-muted text-uppercase mb-3"><i class="bi bi-geo-alt text-primary"></i> রুট ও
                                    স্টপেজ</h6>
                                <p class="mb-2"><strong>রুট:</strong> {{ $activeApp->route->title ?? 'N/A' }}</p>
                                <p class="mb-2"><strong>স্টপেজ:</strong> {{ $activeApp->stop->stop_name ?? 'N/A' }}</p>
                                <p class="mb-2"><strong>মাসিক ফি:</strong>
                                    ৳{{ number_format($activeApp->stop->monthly_fee ?? 0) }}</p>
                                <p class="mb-0"><strong>যোগদানের মাস:</strong> {{ $activeApp->start_month ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card h-100 bg-light border-0">
                            <div class="card-body">
                                <h6 class="text-muted text-uppercase mb-3"><i class="bi bi-truck text-info"></i> বরাদ্দকৃত
                                    গাড়ি</h6>
                                @if($activeApp->vehicle)
                                    <p class="mb-2"><strong>গাড়ি নম্বর:</strong> <span
                                            class="badge bg-secondary">{{ $activeApp->vehicle->vehicle_number }}</span></p>
                                    <p class="mb-2"><strong>ড্রাইভার:</strong> {{ $activeApp->vehicle->driver_name }}</p>
                                    <p class="mb-0"><strong>মোবাইল:</strong> {{ $activeApp->vehicle->driver_phone }}</p>
                                @else
                                    <p class="text-warning"><i class="bi bi-exclamation-triangle"></i> কোনো গাড়ি বরাদ্দ করা
                                        হয়নি</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @elseif($pendingApp)
                <div class="alert alert-warning mb-4">
                    <i class="bi bi-hourglass-split"></i> একটি পরিবহন আবেদন অপেক্ষমান রয়েছে যা এখনো অনুমোদন করা হয়নি।
                    (আবেদনের তারিখ: {{ date('d M Y', strtotime($pendingApp->application_date)) }})
                </div>
            @else
                <div class="text-center py-5">
                    <div class="bg-light rounded-circle d-inline-flex justify-content-center align-items-center mb-3"
                        style="width: 80px; height: 80px;">
                        <i class="bi bi-bus-front text-muted fs-1"></i>
                    </div>
                    <h5 class="text-muted mb-2">কোনো পরিবহন তথ্য নেই</h5>
                    <p class="text-secondary small">এই শিক্ষার্থীর জন্য কোনো সক্রিয় পরিবহন বরাদ্দ নেই।</p>
                </div>
            @endif

            @if($student->transportApplications->count() > 0)
                <div class="mt-5">
                    <h6 class="fw-bold mb-3">আবেদনের ইতিহাস</h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>তারিখ</th>
                                    <th>রুট ও স্টপেজ</th>
                                    <th>মাসিক ফি</th>
                                    <th>যোগদানের মাস</th>
                                    <th>গাড়ি</th>
                                    <th>স্ট্যাটাস</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($student->transportApplications as $app)
                                    <tr>
                                        <td>{{ date('d M Y', strtotime($app->application_date)) }}</td>
                                        <td>{{ $app->route->title ?? 'N/A' }} ({{ $app->stop->stop_name ?? 'N/A' }})</td>
                                        <td>৳{{ number_format($app->stop->monthly_fee ?? 0) }}</td>
                                        <td>{{ $app->start_month ?? 'N/A' }}</td>
                                        <td>{{ $app->vehicle ? $app->vehicle->vehicle_number : '-' }}</td>
                                        <td>
                                            @if($app->status == 'Approved') <span class="badge bg-success">Approved</span>
                                            @elseif($app->status == 'Rejected') <span class="badge bg-danger">Rejected</span>
                                            @else <span class="badge bg-warning text-dark">Pending</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>