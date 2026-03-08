@extends('portal.layout')
@section('title', 'মেসেজ - স্টুডেন্ট পোর্টাল')

@section('content')
    <div class="container-fluid p-0">
        <h4 class="fw-bold mb-4 text-dark">বার্তা (Messages)</h4>

        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 border-end">
                                <h6 class="fw-bold mb-3">শিক্ষকবৃন্দ</h6>
                                <div class="list-group list-group-flush" style="max-height: 500px; overflow-y: auto;">
                                    @foreach($teachers as $staff)
                                        @php
                                            $key = 'App\Models\User_' . $staff->user->id;
                                            $conversation = $messages->get($key);
                                            $lastMsg = $conversation ? $conversation->first() : null;
                                        @endphp
                                        <a href="#" class="list-group-item list-group-item-action py-3"
                                            onclick="loadChat('{{ $staff->user->id }}', '{{ $staff->name }}')">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h6 class="mb-1 fw-bold">{{ $staff->name }}</h6>
                                                    <small class="text-muted">{{ $staff->designation ?? 'Teacher' }}</small>
                                                </div>
                                                @if($lastMsg)
                                                    <small class="text-muted">{{ $lastMsg->created_at->diffForHumans() }}</small>
                                                @endif
                                            </div>
                                            @if($lastMsg)
                                                <p class="mb-0 text-truncate small text-secondary">{{ $lastMsg->message }}</p>
                                            @endif
                                        </a>
                                    @endforeach
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div id="chat-placeholder" class="text-center py-5 mt-5">
                                    <i class="bi bi-chat-dots fs-1 text-muted opacity-50 mb-3"></i>
                                    <p class="text-muted">বার্তালাপ শুরু করতে বাম পাশ থেকে একজন শিক্ষক নির্বাচন করুন।</p>
                                </div>

                                <div id="chat-container" class="d-none">
                                    <div class="card-header bg-white border-bottom-0 p-0 mb-3">
                                        <h6 class="fw-bold text-primary mb-0" id="chat-title"></h6>
                                    </div>

                                    <div class="chat-messages p-3 border rounded bg-light mb-3"
                                        style="height: 400px; overflow-y: auto;" id="message-list">
                                        <!-- Messages loaded via JS -->
                                    </div>

                                    <form action="{{ route('portal.messages.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="receiver_id" id="receiver_input">
                                        <div class="input-group">
                                            <input type="text" name="message" class="form-control"
                                                placeholder="বার্তা লিখুন..." required>
                                            <button class="btn btn-primary" type="submit">
                                                <i class="bi bi-send"></i> পাঠান
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const messagesData = @json($messages);
        const authId = {{ Auth::guard('student')->id() }};

        function loadChat(teacherUserId, teacherName) {
            document.getElementById('chat-placeholder').classList.add('d-none');
            document.getElementById('chat-container').classList.remove('d-none');
            document.getElementById('chat-title').innerText = teacherName;
            document.getElementById('receiver_input').value = teacherUserId;

            const messageList = document.getElementById('message-list');
            messageList.innerHTML = '';

            const key = 'App\\Models\\User_' + teacherUserId;
            let conversation = messagesData[key] || [];

            conversation.reverse().forEach(msg => {
                const isMe = (msg.sender_id == authId && msg.sender_type.includes('Student'));

                const div = document.createElement('div');
                div.className = `d-flex flex-column mb-2 ${isMe ? 'align-items-end' : 'align-items-start'}`;

                div.innerHTML = `
                            <div class="p-2 rounded ${isMe ? 'bg-primary text-white' : 'bg-white border'}" style="max-width: 75%;">
                                <p class="mb-0 small">${msg.message}</p>
                            </div>
                            <small class="text-muted" style="font-size: 0.65rem;">${new Date(msg.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}</small>
                        `;
                messageList.appendChild(div);
            });

            if (conversation.length === 0) {
                messageList.innerHTML = '<div class="text-center text-muted small mt-5">কোনো বার্তালাপ নেই।</div>';
            }
            messageList.scrollTop = messageList.scrollHeight;
        }
    </script>
@endsection