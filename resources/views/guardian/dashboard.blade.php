@extends('layouts.guardian')
@section('title', 'ড্যাশবোর্ড - গার্ডিয়ান পোর্টাল')

@section('content')
    <div class="container-fluid p-0">
        <!-- Discipline Alerts -->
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
                                <a href="{{ route('guardian.discipline') }}"
                                    class="btn btn-sm btn-outline-{{ $alert->type == 'reward' ? 'success' : ($alert->type == 'warning' ? 'dark' : ($alert->type == 'note' ? 'info' : 'danger')) }} mt-2">
                                    বিস্তারিত দেখুন <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Header & Student Switcher -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
            <div>
                <h4 class="fw-bold text-dark mb-1">আসসালামু আলাইকুম!</h4>
                <p class="text-muted mb-0">আপনার সন্তানদের অগ্রগতি এবং তথ্য এক নজরে দেখুন।</p>
            </div>

            <div class="bg-white p-2 rounded-3 shadow-sm d-flex align-items-center border">
                <i class="bi bi-people text-primary fs-5 ms-2 me-2"></i>
                <form action="{{ route('guardian.dashboard') }}" method="GET" class="m-0">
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

        @if(isset($selectedStudent))
            <!-- Student Info Setup -->
            <div class="card mb-4 border-0 bg-primary bg-opacity-10">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-white p-2 rounded-circle shadow-sm me-3 border">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                                style="width:50px;height:50px;font-size:20px;">
                                {{ mb_substr($selectedStudent->name, 0, 1) }}
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">{{ $selectedStudent->name }}</h5>
                            <p class="mb-0 text-muted">
                                <span
                                    class="badge bg-white text-dark border me-2">{{ $selectedStudent->academicClass->name ?? 'N/A' }}</span>
                                রেজিঃ আইডি: <strong>{{ $selectedStudent->registration_id ?? 'N/A' }}</strong> | রোল:
                                <strong>{{ $selectedStudent->roll_no }}</strong> | সেকশন:
                                {{ $selectedStudent->section->name ?? 'N/A' }}
                            </p>
                        </div>
                    </div>
                    <a href="#" class="btn btn-primary d-none d-md-block"><i class="bi bi-person-badge me-2"></i>প্রোফাইল</a>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="row g-4 mb-4">
                <!-- Attendance -->
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="bg-primary bg-opacity-10 text-primary p-2 rounded">
                                    <i class="bi bi-calendar-check fs-4"></i>
                                </div>
                                <span class="badge bg-light text-muted">চলতি মাস</span>
                            </div>
                            <h5 class="text-muted small mb-1">উপস্থিতি</h5>
                            <div class="d-flex align-items-end">
                                <h3 class="fw-bold mb-0 text-dark">{{ $presentCount ?? 0 }}</h3>
                                <span class="text-danger small ms-2 ps-2 border-start">{{ $absentCount ?? 0 }} অনুপস্থিত</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Hifz Activity -->
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="bg-success bg-opacity-10 text-success p-2 rounded">
                                    <i class="bi bi-book fs-4"></i>
                                </div>
                                <span class="badge bg-light text-muted">আজকের</span>
                            </div>
                            <h5 class="text-muted small mb-1">হিফজ অগ্রগতি</h5>
                            <h4 class="fw-bold mb-0 text-dark">
                                @if($hifzUpdate)
                                    {{ Str::limit($hifzUpdate->detail, 15) }}
                                @else
                                    <span class="text-muted fs-6">কোনো আপডেট নেই</span>
                                @endif
                            </h4>
                            @if($hifzUpdate)
                                <small class="text-success">{{ $hifzUpdate->rating ?? '' }}</small>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Finances -->
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="bg-warning bg-opacity-10 text-warning p-2 rounded">
                                    <i class="bi bi-currency-dollar fs-4"></i>
                                </div>
                                <a href="{{ route('guardian.financials') }}" class="text-decoration-none small">পরিশোধ করুন <i
                                        class="bi bi-arrow-right"></i></a>
                            </div>
                            <h5 class="text-muted small mb-1">মোট বকেয়া</h5>
                            <h3 class="fw-bold mb-0 {{ $totalDue > 0 ? 'text-danger' : 'text-success' }}">
                                ৳ {{ number_format($totalDue ?? 0) }}
                            </h3>
                        </div>
                    </div>
                </div>

                <!-- Notices -->
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 p-0 overflow-hidden">
                        <div class="card-header bg-white fw-bold py-3">
                            <i class="bi bi-bell me-2 text-danger"></i> নোটিশ বোর্ড
                        </div>
                        <div class="list-group list-group-flush">
                            @forelse($notices as $notice)
                                <div class="list-group-item">
                                    <p class="mb-1 small fw-bold text-truncate">{{ $notice->title }}</p>
                                    <small class="text-muted"
                                        style="font-size: 0.75rem;">{{ $notice->created_at->diffForHumans() }}</small>
                                </div>
                            @empty
                                <div class="p-3 text-center text-muted small">কোনো নোটিশ নেই</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions Grid -->
            <h5 class="fw-bold text-dark mb-3">দ্রুত এক্সেস</h5>
            <div class="row g-3">
                <div class="col-6 col-md-3">
                    <a href="{{ route('guardian.results') }}" class="card text-center py-4 text-decoration-none h-100">
                        <i class="bi bi-journal-text fs-1 text-primary mb-2"></i>
                        <h6 class="fw-bold text-dark mb-0">পরীক্ষার ফলাফল</h6>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="{{ route('guardian.attendance') }}" class="card text-center py-4 text-decoration-none h-100">
                        <i class="bi bi-calendar-date fs-1 text-success mb-2"></i>
                        <h6 class="fw-bold text-dark mb-0">ছুটির আবেদন</h6>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="{{ route('guardian.tarbiyah') }}" class="card text-center py-4 text-decoration-none h-100">
                        <i class="bi bi-clock-history fs-1 text-info mb-2"></i>
                        <h6 class="fw-bold text-dark mb-0">দৈনিক আমল</h6>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="{{ route('guardian.communication') }}" class="card text-center py-4 text-decoration-none h-100">
                        <i class="bi bi-chat-quote fs-1 text-warning mb-2"></i>
                        <h6 class="fw-bold text-dark mb-0">অভিযোগ/মতামত</h6>
                    </a>
                </div>
            </div>

        @else
            <div class="alert alert-info py-5 text-center">
                <i class="bi bi-info-circle fs-1 mb-3 d-block"></i>
                <h5>কোনো ছাত্র নির্বাচন করা হয়নি</h5>
                <p>অনুগ্রহ করে উপরের ড্রপডাউন থেকে একজন সন্তান নির্বাচন করুন।</p>
            </div>
        @endif
    </div>
@endsection