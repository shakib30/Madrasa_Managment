@extends('layouts.guardian')
@section('title', 'নোটিশ বোর্ড - গার্ডিয়ান পোর্টাল')

@section('content')
    <div class="container-fluid p-0">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-dark mb-0"><i class="bi bi-bell text-primary me-2"></i>নোটিশ বোর্ড</h4>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($notices as $notice)
                        <div class="list-group-item p-4">
                            <div class="d-flex w-100 justify-content-between mb-2">
                                <h5 class="mb-1 fw-bold text-dark">{{ $notice->title }}</h5>
                                <small class="text-muted">{{ $notice->created_at->format('d M, Y h:i A') }}</small>
                            </div>
                            <p class="mb-1 text-secondary">{{ $notice->message }}</p>
                            @if(isset($notice->attachment))
                                <a href="{{ asset($notice->attachment) }}" class="btn btn-sm btn-light mt-2" download>
                                    <i class="bi bi-paperclip"></i> সংযুক্তি ডাউনলোড
                                </a>
                            @endif
                        </div>
                    @empty
                        <div class="p-5 text-center text-muted">
                            <i class="bi bi-bell-slash fs-1 d-block mb-3"></i>
                            কোনো নোটিশ পাওয়া যায়নি।
                        </div>
                    @endforelse
                </div>
            </div>
            @if($notices->hasPages())
                <div class="card-footer bg-white py-3">
                    {{ $notices->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection