@extends('layouts.admin')
@section('title', 'বার্তালাপ - ' . $guardian->name)

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="{{ route('admin.guardian-messages.index') }}" class="btn btn-outline-secondary btn-sm me-2">
                    <i class="bi bi-arrow-left"></i> ফিরে যান
                </a>
                <h4 class="fw-bold text-dark mb-0 d-inline-block align-middle">
                    {{ $guardian->name }} <small class="text-muted fs-6">({{ $guardian->phone }})</small>
                </h4>
            </div>
        </div>

        <div class="card shadow-sm border-0" style="height: 600px; display: flex; flex-direction: column;">
            <div class="card-body p-4" style="flex: 1; overflow-y: auto; background-color: #f8f9fa;" id="chat-box">
                @forelse($messages as $message)
                    <div
                        class="d-flex flex-column mb-3 {{ $message->sender_type == 'admin' ? 'align-items-end' : 'align-items-start' }}">
                        <div class="p-3 rounded-3 shadow-sm {{ $message->sender_type == 'admin' ? 'bg-primary text-white' : 'bg-white text-dark border' }}"
                            style="max-width: 70%; position: relative;">
                            <p class="mb-1" style="font-size: 0.95rem;">{{ $message->message }}</p>
                            <small class="{{ $message->sender_type == 'admin' ? 'text-white-50' : 'text-muted' }}"
                                style="font-size: 0.70rem;">
                                {{ $message->created_at->format('d M, h:i A') }}
                                @if($message->sender_type == 'admin')
                                    <i class="bi {{ $message->status == 'read' ? 'bi-check-all' : 'bi-check' }}"></i>
                                @endif
                            </small>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted my-5">
                        <p>কোনো বার্তালাপ নেই। বার্তা পাঠানো শুরু করুন।</p>
                    </div>
                @endforelse
            </div>

            <div class="card-footer bg-white p-3 border-top">
                <form action="{{ route('admin.guardian-messages.store', $guardian->id) }}" method="POST">
                    @csrf
                    <div class="input-group">
                        <input type="text" name="message" class="form-control border-primary" placeholder="বার্তা লিখুন..."
                            required>
                        <button class="btn btn-primary px-4" type="submit">
                            <i class="bi bi-send-fill me-1"></i> পাঠান
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Scroll to bottom
        var chatBox = document.getElementById('chat-box');
        chatBox.scrollTop = chatBox.scrollHeight;
    </script>
@endsection