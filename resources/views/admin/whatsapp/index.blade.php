@extends('layouts.admin')
@section('content')
    <div class="container-fluid">
        <h4 class="mb-4"><i class="bi bi-send-check text-primary"></i> Bulk Sender</h4>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <ul class="nav nav-pills mb-4" id="bulkSenderTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="wa-tab" data-bs-toggle="pill" data-bs-target="#wa-pane" type="button" role="tab" aria-controls="wa-pane" aria-selected="true">
                    <i class="bi bi-whatsapp"></i> WhatsApp Messaging
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="email-tab" data-bs-toggle="pill" data-bs-target="#email-pane" type="button" role="tab" aria-controls="email-pane" aria-selected="false">
                    <i class="bi bi-envelope"></i> Email Sender
                </button>
            </li>
        </ul>

        <div class="tab-content" id="bulkSenderTabsContent">
            <div class="tab-pane fade show active" id="wa-pane" role="tabpanel" aria-labelledby="wa-tab" tabindex="0">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-white">
                                <h6 class="mb-0 fw-bold"><i class="bi bi-chat-dots"></i> Single WhatsApp Message</h6>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.whatsapp.send') }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label">Phone Number *</label>
                                        <input type="text" name="phone" class="form-control" required placeholder="880171XXXXXXX">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Message *</label>
                                        <textarea name="message" class="form-control" rows="4" required placeholder="Write your message..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-success w-100"><i class="bi bi-send"></i> Send</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-white">
                                <h6 class="mb-0 fw-bold"><i class="bi bi-broadcast"></i> Bulk WhatsApp Message</h6>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.whatsapp.bulk') }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label">Phone Numbers * (one per line)</label>
                                        <textarea name="phones" class="form-control" rows="4" required placeholder="880171XXXXXXX&#10;880181XXXXXXX&#10;880191XXXXXXX"></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Message *</label>
                                        <textarea name="message" class="form-control" rows="4" required placeholder="Same message for all recipients..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-send-fill"></i> Send Bulk</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="email-pane" role="tabpanel" aria-labelledby="email-tab" tabindex="0">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-white">
                                <h6 class="mb-0 fw-bold"><i class="bi bi-envelope-paper"></i> Single Email</h6>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.whatsapp.email.send') }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label">Email Address *</label>
                                        <input type="email" name="email" class="form-control" required placeholder="example@email.com">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Subject *</label>
                                        <input type="text" name="subject" class="form-control" required placeholder="Email subject">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Message *</label>
                                        <textarea name="message" class="form-control" rows="4" required placeholder="Write email body..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-success w-100"><i class="bi bi-send"></i> Send Email</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-white">
                                <h6 class="mb-0 fw-bold"><i class="bi bi-envelope-open"></i> Bulk Email</h6>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.whatsapp.email.bulk') }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label">Email Addresses * (one per line)</label>
                                        <textarea name="emails" class="form-control" rows="4" required placeholder="first@email.com&#10;second@email.com&#10;third@email.com"></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Subject *</label>
                                        <input type="text" name="subject" class="form-control" required placeholder="Email subject for all recipients">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Message *</label>
                                        <textarea name="message" class="form-control" rows="4" required placeholder="Same email body for all recipients..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-send-fill"></i> Send Bulk Email</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
