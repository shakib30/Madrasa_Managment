@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1"><i class="bi bi-speedometer2 text-primary"></i> ড্যাশবোর্ড</h4>
                <small class="text-muted"><i class="bi bi-calendar3"></i>
                    {{ \Carbon\Carbon::now()->format('d M, Y - l') }}</small>
            </div>
            <div>
                <span class="badge bg-primary fs-6 px-3 py-2"><i class="bi bi-mortarboard"></i> সেশন:
                    {{ \App\Models\Setting::get('current_session', date('Y')) }}</span>
            </div>
        </div>

        {{-- Discipline Alerts --}}
        @if(isset($disciplineAlerts) && $disciplineAlerts->count() > 0)
            <div class="mb-4">
                @foreach($disciplineAlerts as $alert)
                    <div class="alert alert-{{ $alert->type == 'reward' ? 'success' : ($alert->type == 'warning' ? 'warning' : ($alert->type == 'note' ? 'info' : 'danger')) }} alert-dismissible fade show shadow-sm border-start border-5 border-{{ $alert->type == 'reward' ? 'success' : ($alert->type == 'warning' ? 'warning' : ($alert->type == 'note' ? 'info' : 'danger')) }}"
                        role="alert">
                        <div class="d-flex align-items-center">
                            <div class="fs-1 me-3">
                                <i class="bi {{ $alert->icon }}"></i>
                            </div>
                            <div>
                                <h5 class="alert-heading fw-bold mb-1"><i class="bi bi-exclamation-circle-fill me-1"></i>
                                    {{ $alert->title }}</h5>
                                <p class="mb-0">{{ $alert->message }}</p>
                                <a href="{{ route('admin.discipline.index') }}"
                                    class="btn btn-sm btn-outline-{{ $alert->type == 'reward' ? 'success' : ($alert->type == 'warning' ? 'dark' : ($alert->type == 'note' ? 'info' : 'danger')) }} mt-2">
                                    বিস্তারিত দেখুন <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Stat Cards Row 1 --}}
        <div class="row g-3 mb-4">
            <div class="col-xl-3 col-sm-6">
                <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #4361ee !important;">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-circle bg-primary bg-opacity-10 p-3 me-3">
                            <i class="bi bi-people-fill text-primary fs-3"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold">{{ number_format($totalStudents) }}</h3>
                            <small class="text-muted">মোট ছাত্র</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #7209b7 !important;">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-circle bg-purple bg-opacity-10 p-3 me-3"
                            style="background: rgba(114,9,183,0.1);">
                            <i class="bi bi-person-badge-fill fs-3" style="color: #7209b7;"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold">{{ $totalStaff }}</h3>
                            <small class="text-muted">মোট স্টাফ ({{ $totalTeachers }} শিক্ষক)</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #2ec4b6 !important;">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-circle p-3 me-3" style="background: rgba(46,196,182,0.1);">
                            <i class="bi bi-currency-dollar fs-3" style="color: #2ec4b6;"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold">৳{{ number_format($thisMonthFeeCollection) }}</h3>
                            <small class="text-muted">এই মাসে আদায়</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #e63946 !important;">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-circle p-3 me-3" style="background: rgba(230,57,70,0.1);">
                            <i class="bi bi-exclamation-triangle-fill fs-3" style="color: #e63946;"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold">৳{{ number_format($totalDue) }}</h3>
                            <small class="text-muted">মোট বকেয়া</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Stat Cards Row 2 --}}
        <div class="row g-3 mb-4">
            <div class="col-xl-3 col-sm-6">
                <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #f77f00 !important;">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-circle p-3 me-3" style="background: rgba(247,127,0,0.1);">
                            <i class="bi bi-cash-stack fs-3" style="color: #f77f00;"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold">৳{{ number_format($todayFeeCollection) }}</h3>
                            <small class="text-muted">আজকের আদায়</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #06d6a0 !important;">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-circle p-3 me-3" style="background: rgba(6,214,160,0.1);">
                            <i class="bi bi-check-circle-fill fs-3" style="color: #06d6a0;"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold">{{ $todayPresent }}</h3>
                            <small class="text-muted">আজ উপস্থিত</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #ef476f !important;">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-circle p-3 me-3" style="background: rgba(239,71,111,0.1);">
                            <i class="bi bi-x-circle-fill fs-3" style="color: #ef476f;"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold">{{ $todayAbsent }}</h3>
                            <small class="text-muted">আজ অনুপস্থিত</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #118ab2 !important;">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-circle p-3 me-3" style="background: rgba(17,138,178,0.1);">
                            <i class="bi bi-pie-chart-fill fs-3" style="color: #118ab2;"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold">{{ $attendancePercent }}%</h3>
                            <small class="text-muted">হাজিরা শতাংশ</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Charts Row --}}
        <div class="row g-3 mb-4">
            {{-- Income vs Expense Chart --}}
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold"><i class="bi bi-graph-up text-primary"></i> মাসিক আয় বনাম ব্যয়</h6>
                        <span class="badge bg-light text-muted">শেষ ৬ মাস</span>
                    </div>
                    <div class="card-body">
                        <canvas id="incomeExpenseChart" height="280"></canvas>
                    </div>
                </div>
            </div>

            {{-- Attendance Donut --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0">
                        <h6 class="mb-0 fw-bold"><i class="bi bi-pie-chart text-success"></i> আজকের হাজিরা</h6>
                    </div>
                    <div class="card-body d-flex align-items-center justify-content-center">
                        <canvas id="attendanceChart" height="250"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            {{-- Class-wise Students Bar Chart --}}
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0">
                        <h6 class="mb-0 fw-bold"><i class="bi bi-bar-chart text-info"></i> ক্লাসভিত্তিক ছাত্র সংখ্যা</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="classwiseChart" height="280"></canvas>
                    </div>
                </div>
            </div>

            {{-- Recent Activities --}}
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0">
                        <h6 class="mb-0 fw-bold"><i class="bi bi-activity text-warning"></i> সাম্প্রতিক কার্যক্রম</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            @forelse($recentActivities as $activity)
                                <div class="list-group-item d-flex align-items-start border-0 px-4 py-3">
                                    <div class="rounded-circle p-2 me-3 flex-shrink-0"
                                        style="background: rgba(var(--bs-{{ $activity['color'] }}-rgb), 0.1);">
                                        <i class="bi {{ $activity['icon'] }} text-{{ $activity['color'] }}"></i>
                                    </div>
                                    <div>
                                        <p class="mb-0 small">{{ $activity['text'] }}</p>
                                        <small class="text-muted">{{ $activity['time'] }}</small>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-1"></i>
                                    <p>কোনো সাম্প্রতিক কার্যক্রম নেই</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Access --}}
        <div class="row g-3">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h6 class="mb-0 fw-bold"><i class="bi bi-lightning-charge text-warning"></i> দ্রুত প্রবেশ</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-auto">
                                <a href="{{ route('admin.students.create') }}" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-person-plus"></i> নতুন ছাত্র
                                </a>
                            </div>
                            <div class="col-auto">
                                <a href="{{ route('admin.attendance.create') }}" class="btn btn-outline-success btn-sm">
                                    <i class="bi bi-check2-square"></i> হাজিরা
                                </a>
                            </div>
                            <div class="col-auto">
                                <a href="{{ route('admin.fee-collection.create') }}" class="btn btn-outline-info btn-sm">
                                    <i class="bi bi-cash"></i> ফি সংগ্রহ
                                </a>
                            </div>
                            <div class="col-auto">
                                <a href="{{ route('admin.marks.create') }}" class="btn btn-outline-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i> নম্বর এন্ট্রি
                                </a>
                            </div>
                            <div class="col-auto">
                                <a href="{{ route('admin.notices.index') }}" class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-megaphone"></i> নোটিশ
                                </a>
                            </div>
                            <div class="col-auto">
                                <a href="{{ route('admin.finance.report') }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-graph-up"></i> আর্থিক রিপোর্ট
                                </a>
                            </div>
                            <div class="col-auto">
                                <a href="{{ route('admin.settings.index') }}" class="btn btn-outline-dark btn-sm">
                                    <i class="bi bi-gear"></i> সেটিংস
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Chart.js CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        // Income vs Expense Line Chart
        const incomeExpenseCtx = document.getElementById('incomeExpenseChart').getContext('2d');
        new Chart(incomeExpenseCtx, {
            type: 'line',
            data: {
                labels: @json(collect($monthlyData)->pluck('month')),
                datasets: [{
                    label: 'আয়',
                    data: @json(collect($monthlyData)->pluck('income')),
                    borderColor: '#06d6a0',
                    backgroundColor: 'rgba(6, 214, 160, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 5,
                    pointBackgroundColor: '#06d6a0',
                }, {
                    label: 'ব্যয়',
                    data: @json(collect($monthlyData)->pluck('expense')),
                    borderColor: '#ef476f',
                    backgroundColor: 'rgba(239, 71, 111, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 5,
                    pointBackgroundColor: '#ef476f',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) { return ctx.dataset.label + ': ৳' + ctx.parsed.y.toLocaleString(); }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { callback: v => '৳' + (v / 1000) + 'k' }
                    }
                }
            }
        });

        // Attendance Donut
        const attendanceCtx = document.getElementById('attendanceChart').getContext('2d');
        new Chart(attendanceCtx, {
            type: 'doughnut',
            data: {
                labels: ['উপস্থিত', 'অনুপস্থিত'],
                datasets: [{
                    data: [{{ $todayPresent }}, {{ $todayAbsent }}],
                    backgroundColor: ['#06d6a0', '#ef476f'],
                    borderWidth: 0,
                    cutout: '70%',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' },
                }
            }
        });

        // Classwise Students Bar Chart
        const classwiseCtx = document.getElementById('classwiseChart').getContext('2d');
        new Chart(classwiseCtx, {
            type: 'bar',
            data: {
                labels: @json($classwiseStudents->pluck('class_name')),
                datasets: [{
                    label: 'ছাত্র সংখ্যা',
                    data: @json($classwiseStudents->pluck('total')),
                    backgroundColor: [
                        '#4361ee', '#7209b7', '#f72585', '#4cc9f0', '#06d6a0',
                        '#ffd166', '#ef476f', '#118ab2', '#073b4c', '#3d5a80'
                    ],
                    borderRadius: 8,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } },
                    x: { grid: { display: false } }
                }
            }
        });
    </script>
@endsection