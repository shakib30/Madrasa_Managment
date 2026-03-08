@extends('layouts.admin')

@section('title', 'মেসেজ')

@section('content')
    <div class="container-fluid p-0">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="fw-bold text-dark">বার্তা
                    @if($unreadCount > 0)
                        <span class="badge bg-danger">{{ $unreadCount }} নতুন</span>
                    @endif
                </h2>
                <p class="text-muted">অ্যাডমিনের সাথে যোগাযোগ করুন।</p>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">কথোপকথন</h5>
                    </div>
                    <div class="card-body">
                        @forelse($messages as $partner_id => $conversation)
                            @php
                                $lastMessage = $conversation->first();
                                $partner = $lastMessage->sender_id == Auth::id() ? $lastMessage->receiver : $lastMessage->sender;
                            @endphp
                            <div class="mb-4 p-3 border rounded">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="mb-0 fw-bold">{{ $partner->name }}</h6>
                                    <small class="text-muted">{{ $lastMessage->created_at->diffForHumans() }}</small>
                                </div>

                                <div class="message-thread mb-3" style="max-height: 300px; overflow-y: auto;">
                                    @foreach($conversation->sortBy('created_at') as $msg)
                                        <div class="mb-2 {{ $msg->sender_id == Auth::id() ? 'text-end' : '' }}">
                                            <div class="d-inline-block p-2 rounded {{ $msg->sender_id == Auth::id() ? 'bg-primary text-white' : 'bg-light' }}"
                                                style="max-width: 70%;">
                                                <small class="d-block fw-bold">{{ $msg->sender->name }}</small>
                                                <p class="mb-0">{{ $msg->message }}</p>
                                                <small class="{{ $msg->sender_id == Auth::id() ? 'text-white-50' : 'text-muted' }}"
                                                    style="font-size: 0.75rem;">{{ $msg->created_at->format('h:i A') }}</small>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <form action="{{ route('admin.teacher.messages.send') }}" method="POST">
                                    @csrf
                                    {{-- Determine receiver from conservation context --}}
                                    @php
                                        // $partner is already defined above
                                        // We need to map class name to simple type string for the controller
                                        $typeStr = 'user';
                                        if (get_class($partner) == 'App\Models\Student')
                                            $typeStr = 'student';
                                        elseif (get_class($partner) == 'App\Models\Guardian')
                                            $typeStr = 'guardian';
                                    @endphp
                                    <input type="hidden" name="recipient_type" value="{{ $typeStr }}">
                                    <input type="hidden" name="receiver_id" value="{{ $partner->id }}">

                                    <div class="input-group">
                                        <input type="text" name="message" class="form-control" placeholder="বার্তা লিখুন..."
                                            required>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-send"></i> পাঠান
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @empty
                            <div class="text-center py-5 text-muted">
                                <i class="bi bi-chat-dots display-4 d-block mb-3"></i>
                                <p>কোনো বার্তা নেই। নিচে নতুন বার্তা পাঠান।</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- New Message Section -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">নতুন বার্তা পাঠান</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.teacher.messages.send') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <select name="recipient_type" class="form-select" id="recipientType"
                                        onchange="toggleRecipientList()">
                                        <option value="student">শিক্ষার্থী (Student)</option>
                                        <option value="guardian">অভিভাবক (Guardian)</option>
                                        {{-- <option value="user">অন্যান্য স্টাফ (Staff)</option> --}}
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <!-- Students List -->
                                    <select name="receiver_id" id="studentList" class="form-select recipient-list">
                                        <option value="">একজন শিক্ষার্থী নির্বাচন করুন</option>
                                        @foreach($students as $student)
                                            <option value="{{ $student->id }}">{{ $student->name }} (Roll:
                                                {{ $student->roll_no }})
                                            </option>
                                        @endforeach
                                    </select>

                                    <!-- Guardians List -->
                                    <select name="receiver_id" id="guardianList" class="form-select recipient-list d-none"
                                        disabled>
                                        <option value="">একজন অভিভাবক নির্বাচন করুন</option>
                                        @foreach($guardians as $guardian)
                                            <option value="{{ $guardian->id }}">{{ $guardian->name }} ({{ $guardian->phone }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="bi bi-send"></i> শুরু করুন
                                    </button>
                                </div>
                            </div>
                            <div class="mt-3">
                                <textarea name="message" class="form-control" placeholder="আপনার বার্তা লিখুন..." rows="2"
                                    required></textarea>
                            </div>
                        </form>
                    </div>
                </div>

                <script>
                    function toggleRecipientList() {
                        const type = document.getElementById('recipientType').value;
                        const studentList = document.getElementById('studentList');
                        const guardianList = document.getElementById('guardianList');

                        // Hide all first
                        studentList.classList.add('d-none');
                        studentList.disabled = true;
                        guardianList.classList.add('d-none');
                        guardianList.disabled = true;

                        // Show selected
                        if (type === 'student') {
                            studentList.classList.remove('d-none');
                            studentList.disabled = false;
                        } else if (type === 'guardian') {
                            guardianList.classList.remove('d-none');
                            guardianList.disabled = false;
                        }
                    }
                </script>
            </div>
        </div>
    </div>
    </div>
    </div>
@endsection