@extends('portal.layout')

@section('content')
    <div class="row g-4">
        {{-- Discipline Alerts --}}
        @if(isset($disciplineAlerts) && $disciplineAlerts->count() > 0)
            <div class="col-12">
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
                                <a href="{{ route('portal.discipline') }}"
                                    class="btn btn-sm btn-outline-{{ $alert->type == 'reward' ? 'success' : ($alert->type == 'warning' ? 'dark' : ($alert->type == 'note' ? 'info' : 'danger')) }} mt-2">
                                    বিস্তারিত দেখুন <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Welcome Section --}}
        <div class="col-12">
            <div class="card border-0 shadow-sm bg-white overflow-hidden">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="me-4 position-relative">
                            @if($student->photo)
                                <img src="{{ asset('storage/' . $student->photo) }}"
                                    class="rounded-circle border border-3 border-light shadow-sm" width="80" height="80"
                                    style="object-fit: cover;">
                            @else
                                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center border border-3 border-light shadow-sm"
                                    style="width: 80px; height: 80px;">
                                    <i class="bi bi-person-fill fs-1 text-secondary"></i>
                                </div>
                            @endif
                            <span
                                class="position-absolute bottom-0 end-0 p-2 bg-success border border-light rounded-circle"></span>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-1">স্বাগতম, {{ $student->name }}!</h4>
                            <p class="text-muted mb-0">
                                <span class="me-3"><i class="bi bi-mortarboard me-1"></i> ক্লাস:
                                    {{ $student->academicClass->name ?? '-' }}</span>
                                <span class="me-3"><i class="bi bi-person-badge me-1"></i> রেজিঃ আইডি:
                                    {{ $student->registration_id ?? 'N/A' }}</span>
                                <span><i class="bi bi-card-text me-1"></i> রোল: {{ $student->roll_no }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Stats Cards --}}
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100 overflow-hidden">
                <div class="card-body position-relative">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1 small fw-bold text-uppercase">উপস্থিতি</p>
                            <h3 class="fw-bold mb-0 text-success">{{ $totalPresent }} <span
                                    class="fs-6 text-muted fw-normal">দিন</span></h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-2 rounded">
                            <i class="bi bi-calendar-check text-success fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100 overflow-hidden">
                <div class="card-body position-relative">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1 small fw-bold text-uppercase">বকেয়া ফি</p>
                            <h3 class="fw-bold mb-0 text-danger">{{ number_format($dueInvoices) }} <span
                                    class="fs-6 text-muted fw-normal">৳</span></h3>
                        </div>
                        <div class="bg-danger bg-opacity-10 p-2 rounded">
                            <i class="bi bi-cash-coin text-danger fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100 overflow-hidden">
                <div class="card-body position-relative">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1 small fw-bold text-uppercase">লাইব্রেরি বই</p>
                            <h3 class="fw-bold mb-0 text-info">{{ $issuedBooks }} <span
                                    class="fs-6 text-muted fw-normal">টি</span></h3>
                        </div>
                        <div class="bg-info bg-opacity-10 p-2 rounded">
                            <i class="bi bi-book text-info fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100 overflow-hidden">
                <div class="card-body position-relative">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1 small fw-bold text-uppercase">অনুপস্থিতি</p>
                            <h3 class="fw-bold mb-0 text-warning">{{ $totalAbsent }} <span
                                    class="fs-6 text-muted fw-normal">দিন</span></h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-2 rounded">
                            <i class="bi bi-exclamation-triangle text-warning fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Charts & Hifz Section --}}
        <div class="col-lg-8">
            {{-- Hifz Progress --}}
            @if($hifzRecord)
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-book-half me-2 text-primary"></i>হিফজ অগ্রগতি</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3 text-center mb-4">
                            <div class="col-4">
                                <div class="p-3 bg-light rounded">
                                    <small class="text-muted d-block mb-1">বর্তমান পারা</small>
                                    <h4 class="fw-bold mb-0">{{ $hifzRecord->current_para ?? '-' }}</h4>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-3 bg-light rounded">
                                    <small class="text-muted d-block mb-1">বর্তমান পৃষ্ঠা</small>
                                    <h4 class="fw-bold mb-0">{{ $hifzRecord->current_page ?? '-' }}</h4>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-3 bg-light rounded">
                                    <small class="text-muted d-block mb-1">আজকের সবক</small>
                                    <span class="badge bg-{{ $hifzRecord->sabaq_status == 'pass' ? 'success' : 'warning' }}">
                                        {{ ucfirst($hifzRecord->sabaq_status) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Mock Progress Bar (Logic can be improved) --}}
                        @php
                            $progress = ($hifzRecord->current_para / 30) * 100;
                        @endphp
                        <p class="mb-1 small fw-bold text-muted">কুরআন মুখস্ত সম্পন্ন</p>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: {{ $progress }}%"></div>
                        </div>
                        <small class="text-muted mt-1 d-block text-end">{{ round($progress, 1) }}% সম্পন্ন</small>
                    </div>
                </div>
            @endif

            {{-- Recent Attendance Table --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2 text-primary"></i>সাম্প্রতিক উপস্থিতি</h5>
                    <a href="#" class="btn btn-sm btn-light">সব দেখুন</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">তারিখ</th>
                                <th>স্ট্যাটাস</th>
                                <th>মন্তব্য</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentAttendance as $att)
                                <tr>
                                    <td class="ps-4">{{ \Carbon\Carbon::parse($att->date)->format('d M, Y') }}</td>
                                    <td>
                                        @if($att->status == 'present')
                                            <span
                                                class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">উপস্থিত</span>
                                        @elseif($att->status == 'absent')
                                            <span
                                                class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill">অনুপস্থিত</span>
                                        @else
                                            <span
                                                class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill">{{ ucfirst($att->status) }}</span>
                                        @endif
                                    </td>
                                    <td class="text-muted small">{{ $att->remarks ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">কোনো তথ্য নেই</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Sidebar / Right Column --}}
        <div class="col-lg-4">
            {{-- Attendance Chart --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">উপস্থিতির হার</h5>
                </div>
                <div class="card-body">
                    <canvas id="attendanceChart" height="250"></canvas>
                </div>
            </div>

            {{-- Notice Board (Mock) --}}
            {{-- Upcoming Exam Widget --}}
            @if($nextExam)
                <div class="card border-0 shadow-sm mb-4 bg-primary text-white">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0 fw-bold"><i class="bi bi-calendar-event me-2"></i>আসন্ন পরীক্ষা</h5>
                            <span
                                class="badge bg-white text-primary">{{ \Carbon\Carbon::parse($nextExam->date)->diffForHumans() }}</span>
                        </div>
                        <h3 class="fw-bold mb-1">{{ $nextExam->subject->name ?? 'Subject' }}</h3>
                        <p class="mb-0 opacity-75">
                            <i class="bi bi-clock me-1"></i> {{ \Carbon\Carbon::parse($nextExam->start_time)->format('h:i A') }}
                            - {{ \Carbon\Carbon::parse($nextExam->end_time)->format('h:i A') }}
                            <span class="mx-2">|</span>
                            <i class="bi bi-geo-alt me-1"></i> রুম: {{ $nextExam->room_number ?? 'N/A' }}
                        </p>
                    </div>
                </div>
            @endif

            {{-- Tomorrow's Classes --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-journal-bookmark me-2 text-primary"></i>আগামীকালের ক্লাস
                        ({{ \Carbon\Carbon::tomorrow()->format('l') }})</h5>
                </div>
                <div class="list-group list-group-flush">
                    @forelse($nextClassRoutine as $routine)
                        <div class="list-group-item border-0 px-4 py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1 fw-bold">{{ $routine->subject->name ?? '-' }}</h6>
                                    <small class="text-muted">{{ $routine->teacher->name ?? '-' }}</small>
                                </div>
                                <div class="text-end">
                                    <span
                                        class="badge bg-light text-dark border">{{ \Carbon\Carbon::parse($routine->start_time)->format('h:i A') }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted">আগামীকাল কোনো ক্লাস নেই।</div>
                    @endforelse
                </div>
            </div>

            {{-- Notice Board --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-bell me-2 text-primary"></i>নোটিশ বোর্ড</h5>
                </div>
                <div class="list-group list-group-flush">
                    @forelse($notices as $notice)
                        <a href="#" class="list-group-item list-group-item-action border-0 px-4 py-3">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1 fw-bold text-dark">{{ $notice->title }}</h6>
                                <small class="text-muted">{{ $notice->created_at->diffForHumans() }}</small>
                            </div>
                            <p class="mb-1 small text-muted">{{ Str::limit($notice->content, 80) }}</p>
                        </a>
                    @empty
                        <div class="text-center py-4 text-muted">কোনো নোটিশ নেই।</div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    @push('scripts')
        <script>
            // Attendance Chart
            const ctx = document.getElementById('attendanceChart').getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['উপস্থিত', 'অনুপস্থিত', 'লেট'],
                    datasets: [{
                        data: [{{ $totalPresent }}, {{ $totalAbsent }}, {{ $totalLate ?? 0 }}],
                        backgroundColor: ['#198754', '#dc3545', '#ffc107'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    cutout: '70%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { usePointStyle: true, padding: 20 }
                        }
                    }
                }
            });
        </script>
    @endpush
@endsection