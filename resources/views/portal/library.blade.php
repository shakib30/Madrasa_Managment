@extends('portal.layout')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-book me-2 text-primary"></i>লাইব্রেরি রেকর্ড</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('portal.library') }}" method="GET" class="mb-3">
                    <div class="row">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control" placeholder="বইয়ের নাম খুঁজুন..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3">
                            <select name="status" class="form-select">
                                <option value="">সকল স্ট্যাটাস</option>
                                <option value="issued" {{ request('status') == 'issued' ? 'selected' : '' }}>ইস্যুকৃত</option>
                                <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>ফেরত দেওয়া</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> খুঁজুন</button>
                        </div>
                    </div>
                </form>
                @if($bookIssues->isEmpty())
                    <div class="text-center py-5">
                        <i class="bi bi-journal-bookmark display-1 text-muted"></i>
                        <p class="text-muted mt-3">লাইব্রেরি থেকে কোনো বই নেওয়া হয়নি।</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th>বইয়ের নাম</th>
                                    <th>ইস্যু তারিখ</th>
                                    <th>ফেরত দেওয়ার তারিখ</th>
                                    <th>ফেরত দেওয়া হয়েছে</th>
                                    <th>স্ট্যাটাস</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bookIssues as $issue)
                                <tr>
                                    <td class="fw-bold">{{ $issue->book->title ?? 'Unknown Book' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($issue->issue_date)->format('d M, Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($issue->return_date)->format('d M, Y') }}</td>
                                    <td>
                                        @if($issue->returned_at)
                                            {{ \Carbon\Carbon::parse($issue->returned_at)->format('d M, Y') }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($issue->status == 'returned')
                                            <span class="badge bg-success">ফেরত দেওয়া হয়েছে</span>
                                        @elseif(\Carbon\Carbon::now()->gt($issue->return_date))
                                            <span class="badge bg-danger">লেটে</span>
                                        @else
                                            <span class="badge bg-info">ইস্যুকৃত</span>
                                        @endif
                                    </td>
                                </tr>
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
