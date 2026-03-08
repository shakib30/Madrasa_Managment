@extends('portal.layout')

@section('title', 'আবেদনপত্র')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 text-primary">আমার আবেদনসমূহ</h4>
        <a href="{{ route('portal.applications.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>নতুন আবেদন
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            @if($applications->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>আবেদনের তারিখ</th>
                                <th>ধরন</th>
                                <th>বিষয়</th>
                                <th>বর্তমান অবস্থা (Status)</th>
                                <th>অ্যাকশন/মন্তব্য</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($applications as $app)
                                <tr>
                                    <td>
                                        <div class="fw-bold">{{ $app->created_at->format('d M, Y') }}</div>
                                        <small class="text-muted">{{ $app->created_at->format('h:i A') }}</small>
                                    </td>
                                    <td>
                                        @if($app->type == 'leave')
                                            <span class="badge bg-info bg-opacity-10 text-info border border-info">ছুটি</span>
                                        @elseif($app->type == 'tc')
                                            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning">TC</span>
                                        @elseif($app->type == 'certificate')
                                            <span
                                                class="badge bg-success bg-opacity-10 text-success border border-success">সার্টিফিকেট</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($app->type) }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $app->subject }}</td>
                                    <td>
                                        @if($app->status == 'approved')
                                            <div class="d-flex align-items-center text-success">
                                                <i class="bi bi-check-circle-fill me-2"></i>
                                                <div>
                                                    <div class="fw-bold">অনুমোদিত</div>
                                                    <small>আপনার আবেদন গ্রহণ করা হয়েছে</small>
                                                </div>
                                            </div>
                                        @elseif($app->status == 'rejected')
                                            <div class="d-flex align-items-center text-danger">
                                                <i class="bi bi-x-circle-fill me-2"></i>
                                                <div>
                                                    <div class="fw-bold">প্রত্যাখ্যাত</div>
                                                    <small>দুঃখিত, আবেদন বাতিল হয়েছে</small>
                                                </div>
                                            </div>
                                        @else
                                            <div class="d-flex align-items-center text-warning">
                                                <i class="bi bi-hourglass-split me-2"></i>
                                                <div>
                                                    <div class="fw-bold">অপেক্ষমান</div>
                                                    <small>প্রক্রিয়াধীন আছে...</small>
                                                </div>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($app->admin_note)
                                            <div class="alert alert-light border mb-0 p-2 small">
                                                <strong>অ্যাডমিন নোট:</strong> {{ $app->admin_note }}
                                            </div>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-file-earmark-text display-4"></i>
                    <p class="mt-3">আপনি এখনো কোনো সাধারণ আবেদন (ছুটি/TC) করেননি।</p>
                    <a href="{{ route('portal.applications.create') }}" class="btn btn-outline-primary btn-sm mt-2">
                        এখনই আবেদন করুন
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection