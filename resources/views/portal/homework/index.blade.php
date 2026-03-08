@extends('portal.layout')

@section('title', 'হোমওয়ার্ক')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-primary">আমার হোমওয়ার্ক</h5>
            </div>
            <div class="card-body">
                @if($homeworks->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>তারিখ</th>
                                <th>বিষয়</th>
                                <th>শিক্ষক</th>
                                <th>শিরোনাম</th>
                                <th>জমা দেওয়ার শেষ তারিখ</th>
                                <th>ফাইল</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($homeworks as $hw)
                            <tr>
                                <td>{{ $hw->created_at->format('d M') }}</td>
                                <td>{{ $hw->subject->name ?? '-' }}</td>
                                <td>{{ $hw->teacher->name ?? '-' }}</td>
                                <td>
                                    <strong>{{ $hw->title }}</strong>
                                    @if($hw->description)
                                        <p class="text-muted small mb-0">{{ Str::limit($hw->description, 50) }}</p>
                                    @endif
                                </td>
                                <td><span class="text-danger">{{ \Carbon\Carbon::parse($hw->submission_date)->format('d M, Y') }}</span></td>
                                <td>
                                    @if($hw->attachment)
                                        <a href="{{ asset('storage/'.$hw->attachment) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-download"></i> ডাউনলোড
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $homeworks->links() }}
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-book display-4"></i>
                        <p class="mt-3">কোনো হোমওয়ার্ক পাওয়া যায়নি।</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
