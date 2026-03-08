@extends('layouts.admin')

@section('title', 'Teacher Dashboard')

@section('content')
    <div class="container-fluid p-0">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="fw-bold text-dark">স্বাগতম, {{ Auth::user()->name }}! 👋</h2>
                <p class="text-muted">শিক্ষক প্যানেলে আপনাকে স্বাগতম।</p>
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

        <div class="row g-4 mb-5">
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1 fw-medium">আমার ছাত্রছাত্রী</p>
                                <h3 class="fw-bold mb-0 text-primary">{{ $totalStudents }}</h3>
                            </div>
                            <div class="icon-box bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                                <i class="bi bi-people-fill fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            {{-- Quick Actions --}}
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 text-primary"><i class="bi bi-lightning-charge"></i> কুইক অ্যাকশন</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <a href="{{ route('admin.teacher.attendance') }}"
                                    class="btn btn-outline-success w-100 p-3 text-start">
                                    <i class="bi bi-calendar-check me-2 fs-5"></i> আমার হাজিরা
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('admin.teacher.salary') }}"
                                    class="btn btn-outline-info w-100 p-3 text-start">
                                    <i class="bi bi-cash-stack me-2 fs-5"></i> বেতন ইতিহাস
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('admin.teacher.notices') }}"
                                    class="btn btn-outline-warning w-100 p-3 text-start">
                                    <i class="bi bi-bell me-2 fs-5"></i> নোটিশ বোর্ড
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('admin.teacher.profile') }}"
                                    class="btn btn-outline-primary w-100 p-3 text-start">
                                    <i class="bi bi-person-circle me-2 fs-5"></i> আমার প্রোফাইল
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('admin.teacher.messages') }}"
                                    class="btn btn-outline-danger w-100 p-3 text-start">
                                    <i class="bi bi-chat-dots me-2 fs-5"></i> মেসেজ
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom-0 py-3">
                        <h5 class="fw-bold mb-0">আজকের ক্লাস রুটিন</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>সময়</th>
                                        <th>ক্লাস</th>
                                        <th>সেকশন</th>
                                        <th>বিষয়</th>
                                        <th>রুম</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($todaysClasses as $routine)
                                        <tr>
                                            <td>
                                                <span class="badge bg-light text-dark border">
                                                    {{ date('h:i A', strtotime($routine->start_time)) }} -
                                                    {{ date('h:i A', strtotime($routine->end_time)) }}
                                                </span>
                                            </td>
                                            <td>{{ $routine->academicClass->name ?? '-' }}</td>
                                            <td>{{ $routine->section->name ?? '-' }}</td>
                                            <td>{{ $routine->subject->name ?? '-' }}</td>
                                            <td>{{ $routine->room_no ?? '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">আজকে আপনার কোনো ক্লাস নেই।</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection