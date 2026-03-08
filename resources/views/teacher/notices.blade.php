@extends('layouts.admin')

@section('title', 'নোটিশ বোর্ড')

@section('content')
    <div class="container-fluid p-0">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="fw-bold text-dark">নোটিশ বোর্ড</h2>
                <p class="text-muted">আপনার জন্য সকল নোটিশ।</p>
            </div>
        </div>

        <div class="row">
            @forelse($notices as $notice)
                <div class="col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h6 class="fw-bold mb-0">{{ $notice->title }}</h6>
                            <span
                                class="badge bg-{{ $notice->type == 'urgent' ? 'danger' : ($notice->type == 'important' ? 'warning' : 'info') }}">
                                {{ $notice->type ?? 'সাধারণ' }}
                            </span>
                        </div>
                        <div class="card-body">
                            <p class="text-muted">{{ Str::limit($notice->content, 150) }}</p>
                        </div>
                        <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="bi bi-calendar me-1"></i>
                                {{ $notice->published_at ? $notice->published_at->format('d M, Y') : $notice->created_at->format('d M, Y') }}
                            </small>
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                data-bs-target="#notice{{ $notice->id }}">
                                বিস্তারিত
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Modal -->
                <div class="modal fade" id="notice{{ $notice->id }}" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title fw-bold">{{ $notice->title }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                {!! nl2br(e($notice->content)) !!}
                            </div>
                            <div class="modal-footer">
                                <small class="text-muted me-auto">
                                    প্রকাশিত:
                                    {{ $notice->published_at ? $notice->published_at->format('d M, Y h:i A') : $notice->created_at->format('d M, Y h:i A') }}
                                </small>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">বন্ধ করুন</button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-megaphone display-4 d-block mb-3"></i>
                        <p>কোনো নোটিশ নেই।</p>
                    </div>
                </div>
            @endforelse
        </div>

        @if($notices->hasPages())
            <div class="d-flex justify-content-center mt-3">
                {{ $notices->links() }}
            </div>
        @endif
    </div>
@endsection