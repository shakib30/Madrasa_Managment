@extends('portal.layout')

@section('title', 'পরীক্ষার রুটিন')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 text-primary">পরীক্ষার রুটিন</h5>
    </div>
    <div class="card-body">
        @if($routines->count() > 0)
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>তারিখ</th>
                        <th>বার</th>
                        <th>বিষয়</th>
                        <th>সময়</th>
                        <th>রুম</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($routines as $routine)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($routine->date)->format('d M, Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($routine->date)->format('l') }}</td>
                        <td>{{ $routine->subject->name ?? '-' }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($routine->start_time)->format('h:i A') }} - 
                            {{ \Carbon\Carbon::parse($routine->end_time)->format('h:i A') }}
                        </td>
                        <td>{{ $routine->room_number ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
            <div class="text-center py-5 text-muted">
                <i class="bi bi-calendar-x display-4"></i>
                <p class="mt-3">কোনো পরীক্ষার রুটিন পাওয়া যায়নি।</p>
            </div>
        @endif
    </div>
</div>
@endsection
