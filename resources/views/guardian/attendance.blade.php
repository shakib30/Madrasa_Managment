@extends('layouts.guardian')
@section('title', 'উপস্থিতি ও ছুটি - গার্ডিয়ান পোর্টাল')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <!-- Student & Month Selector -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
            <h4 class="fw-bold text-dark mb-0"><i class="bi bi-calendar-check text-primary me-2"></i>উপস্থিতি</h4>
            <div class="d-flex gap-2">
                <form action="{{ route('guardian.attendance') }}" method="GET" class="d-flex gap-2">
                    <select name="student_id" class="form-select border-primary fw-bold" onchange="this.form.submit()">
                        @foreach($students as $navStudent)
                            <option value="{{ $navStudent->id }}" {{ $selectedStudent->id == $navStudent->id ? 'selected' : '' }}>
                                {{ $navStudent->name }}
                            </option>
                        @endforeach
                    </select>
                    <input type="month" name="month" class="form-control border-primary" value="{{ $currentMonth->format('Y-m') }}" onchange="this.form.submit()">
                </form>
            </div>
        </div>

        <!-- Attendance Stats -->
        <div class="row g-3 mb-4">
            <div class="col-4">
                <div class="card bg-success bg-opacity-10 border-0 text-center py-3">
                    <h2 class="fw-bold text-success mb-0">{{ $presentCount }}</h2>
                    <small class="text-muted fw-bold">উপস্থিত</small>
                </div>
            </div>
            <div class="col-4">
                <div class="card bg-danger bg-opacity-10 border-0 text-center py-3">
                    <h2 class="fw-bold text-danger mb-0">{{ $absentCount }}</h2>
                    <small class="text-muted fw-bold">অনুপস্থিত</small>
                </div>
            </div>
            <div class="col-4">
                <div class="card bg-warning bg-opacity-10 border-0 text-center py-3">
                    <h2 class="fw-bold text-warning mb-0">{{ $lateCount }}</h2>
                    <small class="text-muted fw-bold">বিলম্ব</small>
                </div>
            </div>
        </div>

        <!-- Calendar View -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <div class="row text-center fw-bold mb-3 border-bottom pb-2">
                    <div class="col text-danger">রবি</div>
                    <div class="col">সোম</div>
                    <div class="col">মঙ্গল</div>
                    <div class="col">বুধ</div>
                    <div class="col">বৃহঃ</div>
                    <div class="col text-success">শুক্র</div>
                    <div class="col">শনি</div>
                </div>
                <!-- Dynamic Calendar Grid -->
                <!-- Note: Simple grid generation for visualization -->
                @php
                    $startOfMonth = $currentMonth->copy()->startOfMonth();
                    $daysInMonth = $currentMonth->daysInMonth;
                    $startDayOfWeek = $startOfMonth->dayOfWeek; // 0 (Sun) - 6 (Sat)
                @endphp
                
                <div class="row row-cols-7 g-2 text-center">
                    @for($i = 0; $i < $startDayOfWeek; $i++)
                        <div class="col"><div class="p-3"></div></div>
                    @endfor
                    
                    @for($day = 1; $day <= $daysInMonth; $day++)
                        @php
                            $dateStr = $currentMonth->copy()->day($day)->format('Y-m-d');
                            $status = $attendanceData[$dateStr]->status ?? null;
                            $bgColor = 'bg-light';
                            $textColor = 'text-dark';
                            
                            if ($status == 'present') { $bgColor = 'bg-success text-white'; }
                            elseif ($status == 'absent') { $bgColor = 'bg-danger text-white'; }
                            elseif ($status == 'late') { $bgColor = 'bg-warning text-dark'; }
                            elseif ($status == 'leave') { $bgColor = 'bg-info text-white'; }
                            
                            // Weekend (Friday)
                            $isFriday = $currentMonth->copy()->day($day)->dayOfWeek == 5;
                            if (!$status && $isFriday) $textColor = 'text-success fw-bold';
                        @endphp
                        <div class="col">
                            <div class="p-2 rounded {{ $bgColor }} {{ $textColor }} shadow-sm h-100 d-flex flex-column justify-content-center" style="min-height: 50px;">
                                <span class="fw-bold">{{ $day }}</span>
                                @if($status)
                                    <small style="font-size: 0.6rem;">
                                        {{ $status == 'present' ? 'P' : ($status == 'absent' ? 'A' : ($status == 'late' ? 'L' : 'Lv')) }}
                                    </small>
                                @endif
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>

    <!-- Leave Application Sidebar -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-bold py-3"><i class="bi bi-envelope-plus me-2 text-primary"></i>ছুটির আবেদন</div>
            <div class="card-body">
                <form action="{{ route('guardian.leave.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="student_id" value="{{ $selectedStudent->id }}">
                    
                    <div class="mb-3">
                        <label class="form-label small text-muted">শুরুর তারিখ</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small text-muted">শেষ তারিখ</label>
                        <input type="date" name="end_date" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small text-muted">কারন</label>
                        <textarea name="reason" class="form-control" rows="3" required placeholder="ছুটির কারণ বিস্তারিত লিখুন..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">আবেদন করুন</button>
                </form>
            </div>
        </div>
        
        <!-- Leave History -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold py-3">আবেদনের ইতিহাস</div>
            <div class="list-group list-group-flush">
                @forelse($leaveApplications as $leave)
                <div class="list-group-item">
                    <div class="d-flex justify-content-between">
                        <small class="fw-bold">{{ $leave->start_date }} - {{ $leave->end_date }}</small>
                        @if($leave->status == 'pending') <span class="badge bg-warning text-dark">অপেক্ষমান</span>
                        @elseif($leave->status == 'approved') <span class="badge bg-success">অনুমোদিত</span>
                        @else <span class="badge bg-danger">বাতিল</span> @endif
                    </div>
                    <p class="mb-0 small text-muted mt-1 text-truncate">{{ $leave->reason }}</p>
                </div>
                @empty
                <div class="p-3 text-center text-muted small">কোনো পূর্ববর্তী আবেদন নেই</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
