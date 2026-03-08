@extends('portal.layout')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold"><i class="bi bi-calendar-week me-2 text-primary"></i>ক্লাস রুটিন</h5>
                <button class="btn btn-primary btn-sm" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i> প্রিন্ট
                </button>
            </div>
            <div class="card-body">
                @if($routines->isEmpty())
                    <div class="text-center py-5">
                        <i class="bi bi-calendar-x display-1 text-muted"></i>
                        <p class="text-muted mt-3">আপনার ক্লাসের জন্য কোনো রুটিন পাওয়া যায়নি।</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="bg-light text-center">
                                <tr>
                                    <th style="width: 150px;">বার</th>
                                    <th>ক্লাস ও সময়</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $days = ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
                                @endphp
                                
                                @foreach($days as $day)
                                    @if(isset($routines[$day]))
                                    <tr>
                                        <td class="fw-bold text-center bg-light">{{ $day }}</td>
                                        <td>
                                            <div class="row g-2">
                                                @foreach($routines[$day] as $routine)
                                                <div class="col-md-4 col-lg-3">
                                                    <div class="p-2 border rounded bg-white h-100 shadow-sm">
                                                        <div class="fw-bold text-primary">{{ $routine->subject->name ?? 'Subject' }}</div>
                                                        <div class="small text-muted">
                                                            <i class="bi bi-clock me-1"></i>
                                                            {{ \Carbon\Carbon::parse($routine->start_time)->format('h:i A') }} - 
                                                            {{ \Carbon\Carbon::parse($routine->end_time)->format('h:i A') }}
                                                        </div>
                                                        @if($routine->teacher)
                                                        <div class="small text-dark mt-1">
                                                            <i class="bi bi-person me-1"></i> {{ $routine->teacher->name }}
                                                        </div>
                                                        @endif
                                                        @if($routine->room_number)
                                                        <div class="small text-muted">
                                                            <i class="bi bi-geo-alt me-1"></i> Room: {{ $routine->room_number }}
                                                        </div>
                                                        @endif
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </td>
                                    </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
