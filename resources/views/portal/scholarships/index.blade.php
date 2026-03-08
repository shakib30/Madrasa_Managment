@extends('portal.layout')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-secondary"><i class="bi bi-mortarboard-fill me-2"></i>বৃত্তির আবেদনসমূহ
                    </h5>
                    <a href="{{ route('portal.scholarships.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg"></i> নতুন আবেদন
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th>তারিখ</th>
                                    <th>বৃত্তির নাম</th>
                                    <th>পরিমাণ (চাহিদা)</th>
                                    <th>স্ট্যাটাস</th>
                                    <th>মন্তব্য</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($applications as $app)
                                    <tr>
                                        <td>{{ $app->created_at->format('d M, Y') }}</td>
                                        <td>
                                            @if($app->scholarship)
                                                <span class="badge bg-info text-dark">{{ $app->scholarship->name }}</span>
                                            @else
                                                <span class="badge bg-secondary">সাধারণ সাহায্য</span>
                                            @endif
                                        </td>
                                        <td class="fw-bold">
                                            {{ $app->amount_requested ? '৳' . number_format($app->amount_requested) : '-' }}
                                        </td>
                                        <td>
                                            @if($app->status == 'pending')
                                                <span class="badge bg-warning text-dark">অপেক্ষমান</span>
                                            @elseif($app->status == 'approved')
                                                <span class="badge bg-success">অনুমোদিত</span>
                                            @else
                                                <span class="badge bg-danger">প্রত্যাখ্যাত</span>
                                            @endif
                                        </td>
                                        <td class="text-muted small">
                                            {{ $app->admin_remark ?? '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                            কোনো আবেদন পাওয়া যায়নি
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection