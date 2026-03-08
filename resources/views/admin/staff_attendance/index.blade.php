@extends('layouts.admin')

@section('title', 'স্টাফ হাজিরা তালিকা')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">স্টাফ হাজিরা ({{ date('d-M-Y', strtotime($date)) }})</h4>
            <div>
                <a href="{{ route('admin.staff-attendance.create') }}" class="btn btn-primary"><i
                        class="bi bi-plus-circle"></i> নতুন হাজিরা নিন</a>
                <a href="{{ route('admin.staff-attendance.report') }}" class="btn btn-info text-white"><i
                        class="bi bi-file-earmark-bar-graph"></i> মাসিক রিপোর্ট</a>
            </div>
        </div>
        <div class="card-body">

            <form action="{{ route('admin.staff-attendance.index') }}" method="GET" class="row g-3 mb-4 align-items-end">
                <div class="col-md-4">
                    <label for="date" class="form-label">তারিখ পরিবর্তন করুন</label>
                    <input type="date" name="date" id="date" class="form-control" value="{{ $date }}">
                </div>
                <div class="col-md-2">
                    <label for="per_page" class="form-label">পেইজ</label>
                    <select name="per_page" id="per_page" class="form-select">
                        @foreach([10, 20, 30, 50, 100, 500, 1000] as $limit)
                            <option value="{{ $limit }}" {{ request('per_page', 20) == $limit ? 'selected' : '' }}>{{ $limit }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-secondary w-100">দেখুন</button>
                </div>
            </form>

            <div class="row mb-4 text-center">
                <div class="col-md-3">
                    <div class="p-3 bg-light border rounded">
                        <h3 class="text-success">{{ $attendances->where('status', 'present')->count() }}</h3>
                        <span>উপস্থিত</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 bg-light border rounded">
                        <h3 class="text-danger">{{ $attendances->where('status', 'absent')->count() }}</h3>
                        <span>অনুপস্থিত</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 bg-light border rounded">
                        <h3 class="text-warning">{{ $attendances->where('status', 'late')->count() }}</h3>
                        <span>দেরি</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 bg-light border rounded">
                        <h3 class="text-info">{{ $attendances->where('status', 'leave')->count() }}</h3>
                        <span>ছুটি</span>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>স্টাফ নাম</th>
                            <th>স্ট্যাটাস</th>
                            <th>ইন টাইম</th>
                            <th>আউট টাইম</th>
                            <th>নোট</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $row)
                            <tr>
                                <td>{{ $row->staff->user->name ?? 'N/A' }} <br> <small
                                        class="text-muted">{{ $row->staff->designation ?? '' }}</small></td>
                                <td>
                                    @if($row->status == 'present')
                                        <span class="badge bg-success">উপস্থিত</span>
                                    @elseif($row->status == 'absent')
                                        <span class="badge bg-danger">অনুপস্থিত</span>
                                    @elseif($row->status == 'late')
                                        <span class="badge bg-warning text-dark">দেরি</span>
                                    @elseif($row->status == 'leave')
                                        <span class="badge bg-info text-dark">ছুটি</span>
                                    @endif
                                </td>
                                <td>{{ $row->check_in_time ? date('h:i A', strtotime($row->check_in_time)) : '-' }}</td>
                                <td>{{ $row->check_out_time ? date('h:i A', strtotime($row->check_out_time)) : '-' }}</td>
                                <td>{{ $row->note ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="bi bi-calendar-x fs-1 d-block mb-2"></i>
                                    এই তারিখে কোনো হাজিরা পাওয়া যায়নি।
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
@endsection