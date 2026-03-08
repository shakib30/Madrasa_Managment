@extends('layouts.admin')

@section('title', 'মাসিক স্টাফ হাজিরা রিপোর্ট')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">মাসিক রিপোর্ট ({{ date('F Y', mktime(0, 0, 0, $month, 10, $year)) }})</h4>
            <a href="{{ route('admin.staff-attendance.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i>
                ফিরে যান</a>
        </div>
        <div class="card-body">

            <form action="{{ route('admin.staff-attendance.report') }}" method="GET" class="row g-3 mb-4 align-items-end">
                <div class="col-md-3">
                    <label for="month" class="form-label">মাস</label>
                    <select name="month" id="month" class="form-select">
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 10)) }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="year" class="form-label">বছর</label>
                    <select name="year" id="year" class="form-select">
                        @for($y = date('Y'); $y >= 2020; $y--)
                            <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">রিপোর্ট দেখুন</button>
                </div>
            </form>

            @php
                $daysInMonth = \Carbon\Carbon::create($year, $month)->daysInMonth;
            @endphp

            <div class="table-responsive">
                <table class="table table-bordered table-sm text-center align-middle" style="font-size: 0.8rem;">
                    <thead class="table-light">
                        <tr>
                            <th class="text-start" style="min-width: 150px;">স্টাফ নাম</th>
                            @for($d = 1; $d <= $daysInMonth; $d++)
                                <th style="min-width: 30px;">{{ $d }}</th>
                            @endfor
                            <th class="bg-success text-white">P</th>
                            <th class="bg-danger text-white">A</th>
                            <th class="bg-warning text-dark">L</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($staffs as $staff)
                            @php
                                $staffAttendances = $attendances[$staff->id] ?? collect();
                                $presentCount = $staffAttendances->where('status', 'present')->count();
                                $absentCount = $staffAttendances->where('status', 'absent')->count();
                                $lateCount = $staffAttendances->where('status', 'late')->count();
                            @endphp
                            <tr>
                                <td class="text-start fw-bold">{{ $staff->user->name ?? $staff->id }}</td>
                                @for($d = 1; $d <= $daysInMonth; $d++)
                                    @php
                                        $dateStr = sprintf('%04d-%02d-%02d', $year, $month, $d);
                                        $att = $staffAttendances->firstWhere('date', $dateStr);
                                    @endphp
                                    <td>
                                        @if($att)
                                            @if($att->status == 'present')
                                                <span class="text-success fw-bold" title="Present">P</span>
                                            @elseif($att->status == 'absent')
                                                <span class="text-danger fw-bold" title="Absent">A</span>
                                            @elseif($att->status == 'late')
                                                <span class="text-warning fw-bold" title="Late">L</span>
                                            @elseif($att->status == 'leave')
                                                <span class="text-info fw-bold" title="Leave">H</span>
                                            @endif
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                @endfor
                                <td class="bg-success text-white fw-bold">{{ $presentCount }}</td>
                                <td class="bg-danger text-white fw-bold">{{ $absentCount }}</td>
                                <td class="bg-warning text-dark fw-bold">{{ $lateCount }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $daysInMonth + 4 }}" class="text-center py-4 text-muted">কোনো স্টাফ ডেটা পাওয়া
                                    যায়নি।</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection