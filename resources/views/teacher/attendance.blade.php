@extends('layouts.admin')

@section('title', 'My Attendance')

@section('content')
    <div class="container-fluid p-0">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="fw-bold text-dark">আমার হাজিরা</h2>
                <p class="text-muted">আপনার উপস্থিতির বিস্তারিত তথ্য।</p>
            </div>
        </div>

        {{-- Stats --}}
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-success bg-opacity-10 text-success">
                    <div class="card-body p-3 text-center">
                        <h3 class="fw-bold mb-0">{{ $present }}</h3>
                        <small class="fw-bold text-uppercase">উপস্থিত (এই মাসে)</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-danger bg-opacity-10 text-danger">
                    <div class="card-body p-3 text-center">
                        <h3 class="fw-bold mb-0">{{ $absent }}</h3>
                        <small class="fw-bold text-uppercase">অনুপস্থিত (এই মাসে)</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-warning bg-opacity-10 text-warning">
                    <div class="card-body p-3 text-center">
                        <h3 class="fw-bold mb-0">{{ $late }}</h3>
                        <small class="fw-bold text-uppercase">দেরি (এই মাসে)</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-info bg-opacity-10 text-info">
                    <div class="card-body p-3 text-center">
                        <h3 class="fw-bold mb-0">{{ $leave }}</h3>
                        <small class="fw-bold text-uppercase">ছুটি (এই মাসে)</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Table --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">হাজিরার ইতিহাস</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>তারিখ</th>
                                <th>স্ট্যাটাস</th>
                                <th>প্রবেশ সময় (Check-in)</th>
                                <th>বের হওয়ার সময় (Check-out)</th>
                                <th>নোট</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($attendances as $attendance)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($attendance->date)->format('d M, Y') }}</td>
                                    <td>
                                        @if($attendance->status == 'present')
                                            <span class="badge bg-success">উপস্থিত</span>
                                        @elseif($attendance->status == 'absent')
                                            <span class="badge bg-danger">অনুপস্থিত</span>
                                        @elseif($attendance->status == 'late')
                                            <span class="badge bg-warning text-dark">দেরি</span>
                                        @else
                                            <span class="badge bg-info">ছুটি</span>
                                        @endif
                                    </td>
                                    <td>{{ $attendance->check_in_time ? \Carbon\Carbon::parse($attendance->check_in_time)->format('h:i A') : '-' }}
                                    </td>
                                    <td>{{ $attendance->check_out_time ? \Carbon\Carbon::parse($attendance->check_out_time)->format('h:i A') : '-' }}
                                    </td>
                                    <td>{{ $attendance->note ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">কোনো তথ্য পাওয়া যায়নি।</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white">
                {{ $attendances->links() }}
            </div>
        </div>
    </div>
@endsection