@extends('layouts.admin')

@section('title', 'Chat - ' . ($receiver->name ?? ''))

@section('content')
    <div class="container-fluid p-0">
        <div class="row mb-4">
            <div class="col-12">
                <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-secondary mb-3">
                    <i class="bi bi-arrow-left"></i> ফিরে যান
                </a>
                <h2 class="fw-bold text-dark">{{ $receiver->name ?? 'N/A' }} <small
                        class="text-muted fs-6">({{ ucfirst($type) }})</small></h2>
                @if($type == 'student')
                    <p class="text-muted">Roll: {{ $receiver->roll_no ?? '' }}</p>
                @elseif($type == 'guardian')
                    <p class="text-muted">Phone: {{ $receiver->phone ?? '' }}</p>
                @endif
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div id="messageContainer" class="mb-4"
                            style="max-height: 500px; overflow-y: auto; border: 1px solid #e0e0e0; border-radius: 8px; padding: 20px;">
                            @forelse($messages as $msg)
                                <div
                                    class="mb-3 {{ $msg->sender_id == Auth::id() && $msg->sender_type == get_class(Auth::user()) ? 'text-end' : '' }}">
                                    <div class="d-inline-block p-3 rounded {{ $msg->sender_id == Auth::id() && $msg->sender_type == get_class(Auth::user()) ? 'bg-primary text-white' : 'bg-light' }}"
                                        style="max-width: 70%;">
                                        <small class="d-block fw-bold mb-1">{{ $msg->sender->name ?? '' }}</small>
                                        <p class="mb-1">{{ $msg->message }}</p>
                                        <small
                                            style="font-size: 0.75rem; opacity: 0.8;">{{ $msg->created_at->format('d M, h:i A') }}</small>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-5 text-muted">
                                    <i class="bi bi-chat-dots display-4 d-block mb-3"></i>
                                    <p>এখনো কোনো বার্তা নেই। প্রথম বার্তা পাঠান!</p>
                                </div>
                            @endforelse
                        </div>

                        <form action="{{ route('admin.messages.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="recipient_type" value="{{ $type }}">
                            <input type="hidden" name="receiver_id" value="{{ $receiver->id }}">

                            <div class="input-group">
                                <input type="text" name="message" class="form-control form-control-lg"
                                    placeholder="বার্তা লিখুন..." required autofocus>
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-send"></i> পাঠান
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const container = document.getElementById('messageContainer');
            if (container) container.scrollTop = container.scrollHeight;
        });
    </script>
@endsection