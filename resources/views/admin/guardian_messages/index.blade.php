@extends('layouts.admin')
@section('title', 'গার্ডিয়ান বার্তা - অ্যাডমিন প্যানেল')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-dark mb-0"><i class="bi bi-chat-left-text text-primary me-2"></i>গার্ডিয়ান বার্তা</h4>
        </div>

        <div class="row">
            <!-- Guardians List -->
            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">গার্ডিয়ান</th>
                                        <th>ফোন</th>
                                        <th>সর্বশেষ বার্তা</th>
                                        <th>অবস্থা</th>
                                        <th class="text-end pe-4">অ্যাকশন</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($guardians as $guardian)
                                        @php
                                            $lastMessage = $guardian->contactMessages->last();
                                            $unreadCount = $guardian->contactMessages->where('sender_type', 'guardian')->where('status', 'unread')->count();
                                        @endphp
                                        <tr class="{{ $unreadCount > 0 ? 'bg-light fw-bold' : '' }}">
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-initials bg-primary text-white rounded-circle me-3 d-flex align-items-center justify-content-center"
                                                        style="width: 40px; height: 40px;">
                                                        {{ strtoupper(substr($guardian->name, 0, 1)) }}
                                                    </div>
                                                    <div>
                                                        <div class="text-dark">{{ $guardian->name }}</div>
                                                        <small class="text-muted">{{ count($guardian->students) }} জন
                                                            শিক্ষার্থী</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $guardian->phone }}</td>
                                            <td>
                                                @if($lastMessage)
                                                    <div class="text-truncate" style="max-width: 200px;">
                                                        {{ $lastMessage->sender_type == 'admin' ? 'You: ' : '' }}{{ $lastMessage->message }}
                                                    </div>
                                                    <small
                                                        class="text-muted">{{ $lastMessage->created_at->diffForHumans() }}</small>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($unreadCount > 0)
                                                    <span class="badge bg-danger rounded-pill">{{ $unreadCount }} নতুন বার্তা</span>
                                                @else
                                                    <span class="badge bg-secondary rounded-pill">কোনো নতুন বার্তা নেই</span>
                                                @endif
                                            </td>
                                            <td class="text-end pe-4">
                                                <a href="{{ route('admin.guardian-messages.show', $guardian->id) }}"
                                                    class="btn btn-sm btn-primary">
                                                    <i class="bi bi-chat-dots-fill me-1"></i> বার্তালাপ দেখুন
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection