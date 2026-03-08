@extends('layouts.guardian')
@section('title', 'শিক্ষকদের সাথে যোগাযোগ - গার্ডিয়ান পোর্টাল')

@section('content')
    <div class="container-fluid p-0">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-dark mb-0"><i class="bi bi-chat-text text-primary me-2"></i>শিক্ষকদের সাথে যোগাযোগ</h4>
        </div>

        <div class="row">
            <div class="col-md-12">
                <!-- Chat Interface analogous to Admin Chat -->
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="row">
                            <!-- Sidebar: List of Teachers/Conversations -->
                            <div class="col-md-4 border-end">
                                <h6 class="fw-bold mb-3">শিক্ষকবৃন্দ</h6>
                                <div class="list-group list-group-flush" style="max-height: 500px; overflow-y: auto;">
                                    @foreach($teachers as $staff)
                                        @php
                                            // Check if conversation exists
                                            // Since we grouped by receiver/sender string in controller, we need to find the key
                                            // Key format: 'App\Models\User_ID'
                                            $key = 'App\Models\User_' . $staff->user->id;
                                            $conversation = $messages->get($key);
                                            $lastMsg = $conversation ? $conversation->first() : null;
                                        @endphp
                                        <a href="#"
                                            class="list-group-item list-group-item-action py-3 {{ request('teacher_id') == $staff->user->id ? 'active' : '' }}"
                                            onclick="loadChat('{{ $staff->user->id }}', '{{ $staff->name }}')">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h6 class="mb-1 fw-bold">{{ $staff->name }}</h6>
                                                    <small class="text-muted">{{ $staff->designation ?? 'Teacher' }}</small>
                                                </div>
                                                @if($lastMsg)
                                                    <small class="text-muted"
                                                        style="font-size: 0.7em;">{{ $lastMsg->created_at->diffForHumans() }}</small>
                                                @endif
                                            </div>
                                            @if($lastMsg)
                                                <p class="mb-0 text-truncate small text-secondary">{{ $lastMsg->message }}</p>
                                            @endif
                                        </a>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Chat Area -->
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
                                        <!-- Messages will be loaded here via JS (simulated for server-side simplicity) -->
                                        <!-- Since we are not using AJAX for fetching messages in this iteration, we will render all hidden and show selected -->
                                    </div>

                                    <form action="{{ route('guardian.teacher-messages.store') }}" method="POST">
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

    {{-- Hidden data for JS --}}
    <script>
        const messagesData = @json($messages);
        const authId = {{ Auth::guard('guardian')->id() }};

        function loadChat(teacherUserId, teacherName) {
            document.getElementById('chat-placeholder').classList.add('d-none');
            document.getElementById('chat-container').classList.remove('d-none');
            document.getElementById('chat-title').innerText = teacherName;
            document.getElementById('receiver_input').value = teacherUserId;

            const messageList = document.getElementById('message-list');
            messageList.innerHTML = '';

            const key = 'App\\Models\\User_' + teacherUserId; // Match PHP grouping key format
            // Note: In JS json_encode, backslashes might be escaped. 
            // Better to iterate and find match if keys are tricky.

            // Let's rely on server-passed data structure
            // keys in JSON object from PHP associative array

            let conversation = messagesData[key] || [];

            // Sort by id or created_at (assuming controller sorted desc, so we reverse for display)
            conversation.reverse().forEach(msg => {
                const isMe = (msg.sender_id == authId && msg.sender_type.includes('Guardian'));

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

            // Scroll to bottom
            messageList.scrollTop = messageList.scrollHeight;
        }
    </script>
@endsection