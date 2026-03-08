@extends('layouts.admin')
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4><i class="bi bi-bell text-primary"></i> নোটিফিকেশন সেন্টার</h4>
            <div>
                <form action="{{ route('admin.notifications.mark-all-read') }}" method="POST" class="d-inline">@csrf
                    <button class="btn btn-outline-success btn-sm"><i class="bi bi-check2-all"></i> সব পঠিত</button>
                </form>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#sendNotifModal"><i
                        class="bi bi-send"></i> নতুন নোটিফিকেশন</button>
            </div>
        </div>
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button"
        class="btn-close" data-bs-dismiss="alert"></button></div>@endif

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                @forelse($notifications as $n)
                    @php $colors = ['info' => 'primary', 'success' => 'success', 'warning' => 'warning', 'danger' => 'danger']; @endphp
                    <div class="d-flex align-items-start p-3 border-bottom {{ $n->is_read ? 'bg-white' : 'bg-light' }}">
                        <div class="rounded-circle bg-{{ $colors[$n->type] ?? 'primary' }} bg-opacity-10 d-flex align-items-center justify-content-center me-3"
                            style="width:45px;height:45px;min-width:45px;">
                            <i class="bi {{ $n->icon }} text-{{ $colors[$n->type] ?? 'primary' }} fs-5"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between">
                                <h6 class="mb-1 {{ $n->is_read ? '' : 'fw-bold' }}">{{ $n->title }}</h6>
                                <small class="text-muted">{{ $n->created_at->diffForHumans() }}</small>
                            </div>
                            @if($n->message)
                            <p class="text-muted mb-1 small">{{ $n->message }}</p>@endif
                            <div>
                                @if($n->is_global)<span class="badge bg-info">সবার জন্য</span>@else<span
                                class="badge bg-secondary">ব্যক্তিগত</span>@endif
                                @if(!$n->is_read)<span class="badge bg-warning">অপঠিত</span>@endif
                            </div>
                        </div>
                        <form action="{{ route('admin.notifications.destroy', $n->id) }}" method="POST" class="ms-2">@csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                @empty
                    <div class="text-center text-muted py-5"><i class="bi bi-bell-slash fs-1"></i>
                        <p>কোনো নোটিফিকেশন নেই</p>
                    </div>
                @endforelse
            </div>
            @if($notifications->hasPages())
            <div class="card-footer">{{ $notifications->links() }}</div>@endif
        </div>
    </div>

    <div class="modal fade" id="sendNotifModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admin.notifications.store') }}" method="POST">@csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">নোটিফিকেশন পাঠান</h5><button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3"><label class="form-label fw-bold">শিরোনাম *</label><input type="text" name="title"
                                class="form-control" required></div>
                        <div class="mb-3"><label class="form-label">বার্তা</label><textarea name="message"
                                class="form-control" rows="2"></textarea></div>
                        <div class="row">
                            <div class="col-6 mb-3"><label class="form-label">ধরন</label>
                                <select name="type" class="form-select">
                                    <option value="info">ℹ️ তথ্য</option>
                                    <option value="success">✅ সফল</option>
                                    <option value="warning">⚠️ সতর্কতা</option>
                                    <option value="danger">🔴 জরুরি</option>
                                </select>
                            </div>
                            <div class="col-6 mb-3"><label class="form-label">ইউজার আইডি <small>(খালি =
                                        সবাই)</small></label>
                                <input type="number" name="user_id" class="form-control" placeholder="সবার জন্য খালি রাখুন">
                            </div>
                        </div>
                        <div class="mb-3"><label class="form-label">লিংক (ঐচ্ছিক)</label><input type="text" name="link"
                                class="form-control" placeholder="/admin/..."></div>
                    </div>
                    <div class="modal-footer"><button type="submit" class="btn btn-primary"><i class="bi bi-send"></i>
                            পাঠান</button></div>
                </div>
            </form>
        </div>
    </div>
@endsection