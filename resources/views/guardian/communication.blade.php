@extends('layouts.guardian')
@section('title', 'যোগাযোগ - গার্ডিয়ান পোর্টাল')

@section('content')
    <div class="container-fluid p-0">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-dark mb-0"><i class="bi bi-chat-dots text-primary me-2"></i>যোগাযোগ</h4>
        </div>

        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card shadow-sm border-0" style="height: 500px; display: flex; flex-direction: column;">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h6 class="fw-bold text-primary mb-0"><i class="bi bi-headset me-2"></i>অ্যাডমিনের সাথে বার্তালাপ
                        </h6>
                    </div>

                    <div class="card-body p-4" style="flex: 1; overflow-y: auto; background-color: #f8f9fa;" id="chat-box">
                        @forelse($messages as $message)
                            <div
                                class="d-flex flex-column mb-3 {{ $message->sender_type == 'guardian' ? 'align-items-end' : 'align-items-start' }}">
                                <div class="p-3 rounded-3 shadow-sm {{ $message->sender_type == 'guardian' ? 'bg-primary text-white' : 'bg-white text-dark border' }}"
                                    style="max-width: 75%; position: relative;">
                                    <p class="mb-1" style="font-size: 0.95rem;">{{ $message->message }}</p>
                                    <small class="{{ $message->sender_type == 'guardian' ? 'text-white-50' : 'text-muted' }}"
                                        style="font-size: 0.70rem;">
                                        {{ $message->created_at->format('d M, h:i A') }}
                                        @if($message->sender_type == 'guardian')
                                            <i class="bi {{ $message->status == 'read' ? 'bi-check-all' : 'bi-check' }}"></i>
                                        @endif
                                    </small>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted my-5">
                                <i class="bi bi-chat-square-dots fs-1 d-block mb-3 opacity-50"></i>
                                <p>এখনো কোনো বার্তালাপ শুরু হয়নি।</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection