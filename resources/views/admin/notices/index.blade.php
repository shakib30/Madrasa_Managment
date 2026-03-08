@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4 align-items-center">
            <div class="col">
                <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-bullhorn text-primary me-2"></i>নোটিশ বোর্ড</h1>
            </div>
            <div class="col-auto">
                <button class="btn btn-primary shadow-sm rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#createNoticeModal">
                    <i class="fas fa-plus fa-sm text-white-50 me-2"></i> নতুন নোটিশ
                </button>
            </div>
        </div>

        {{-- ফিল্টার সেকশন --}}
        <div class="card shadow-sm border-0 mb-4 bg-light bg-gradient">
            <div class="card-body">
                <form action="{{ route('admin.notices.index') }}" method="GET">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label fw-bold small text-muted">শুরুর তারিখ</label>
                            <input type="date" name="start_date" class="form-control shadow-sm border-0"
                                value="{{ request('start_date') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold small text-muted">শেষ তারিখ</label>
                            <input type="date" name="end_date" class="form-control shadow-sm border-0"
                                value="{{ request('end_date') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold small text-muted">পেইজ রো</label>
                            <select name="per_page" class="form-select shadow-sm border-0">
                                @foreach([10, 20, 30, 50, 100] as $limit)
                                    <option value="{{ $limit }}" {{ request('per_page', 20) == $limit ? 'selected' : '' }}>
                                        {{ $limit }} টি
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-dark px-4 shadow-sm">
                                    <i class="fas fa-filter fa-sm me-2"></i> ফিল্টার
                                </button>
                                <a href="{{ route('admin.notices.index') }}"
                                    class="btn btn-outline-secondary px-4 shadow-sm">
                                    <i class="fas fa-sync-alt fa-sm me-2"></i> রিসেট
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" width="100%" cellspacing="0">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th class="px-4 py-3 border-0">শিরোনাম</th>
                                <th class="py-3 border-0 text-center">ধরন</th>
                                <th class="py-3 border-0 text-center">কাদের জন্য</th>
                                <th class="py-3 border-0 text-center">প্রকাশের সময়</th>
                                <th class="px-4 py-3 border-0 text-end">অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($notices as $notice)
                                <tr>
                                    <td class="px-4">
                                        <div class="fw-bold text-dark">{{ $notice->title }}</div>
                                        @if($notice->file_path)
                                            <small class="text-primary"><i class="fas fa-paperclip me-1"></i> ফাইল সংযুক্ত আছে</small>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $badgeClass = match($notice->type) {
                                                'info' => 'bg-info',
                                                'warning' => 'bg-warning text-dark',
                                                'danger' => 'bg-danger',
                                                'success' => 'bg-success',
                                                default => 'bg-secondary'
                                            };
                                        @endphp
                                        <span class="badge rounded-pill {{ $badgeClass }} px-3">
                                            {{ ucfirst($notice->type) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark border">
                                            <i class="fas fa-users-cog me-1"></i> {{ ucfirst($notice->audience) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="small">{{ $notice->created_at->format('d M, Y') }}</div>
                                        <div class="text-muted small">{{ $notice->created_at->format('h:i A') }}</div>
                                    </td>
                                    <td class="px-4 text-end">
                                        <div class="d-flex justify-content-end gap-2">
                                            <button class="btn btn-sm btn-outline-info shadow-sm rounded-pill px-3" 
                                                title="দেখুন"
                                                data-bs-toggle="modal" data-bs-target="#viewNoticeModal{{ $notice->id }}">
                                                <i class="fas fa-eye me-1"></i> দেখুন
                                            </button>
                                            <form action="{{ route('admin.notices.destroy', $notice->id) }}" method="POST"
                                                onsubmit="return confirm('নিশ্চিত ডিলিট করবেন?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger shadow-sm rounded-pill px-3" 
                                                    title="ডিলিট">
                                                    <i class="fas fa-trash me-1"></i> মুছুন
                                                </button>
                                            </form>
                                        </div>

                                        <!-- View Notice Modal -->
                                        <div class="modal fade text-start" id="viewNoticeModal{{ $notice->id }}" tabindex="-1"
                                            aria-hidden="true">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content border-0 shadow-lg">
                                                    <div class="modal-header bg-light border-0">
                                                        <h5 class="modal-title fw-bold">নোটিশের বিবরণ</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body p-4">
                                                        <div class="mb-4">
                                                            <h3 class="fw-bold text-primary">{{ $notice->title }}</h3>
                                                            <div class="text-muted small">
                                                                <i class="far fa-clock me-1"></i> প্রকাশের সময়: {{ $notice->created_at->format('d M, Y h:i A') }}
                                                                <span class="mx-2">|</span>
                                                                <i class="far fa-user me-1"></i> কাদের জন্য: {{ ucfirst($notice->audience) }}
                                                            </div>
                                                        </div>

                                                        <div class="notice-body p-3 bg-light rounded text-dark mb-4" style="white-space: pre-line; min-height: 150px; font-size: 16px;">
                                                            {{ $notice->content }}
                                                        </div>

                                                        @if($notice->file_path)
                                                            <div class="attachment-section border-top pt-4">
                                                                <h6 class="fw-bold mb-3"><i class="fas fa-paperclip me-2 text-primary"></i>সংযুক্ত ফাইল</h6>
                                                                @php
                                                                    $ext = pathinfo($notice->file_path, PATHINFO_EXTENSION);
                                                                    $isImage = in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif']);
                                                                @endphp

                                                                @if($isImage)
                                                                    <div class="text-center bg-dark p-2 rounded mb-3">
                                                                        <img src="{{ asset('storage/' . $notice->file_path) }}" class="img-fluid rounded shadow-sm" style="max-height: 400px;" alt="Notice Image">
                                                                    </div>
                                                                    <div class="text-center">
                                                                        <a href="{{ asset('storage/' . $notice->file_path) }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-4">
                                                                            <i class="fas fa-expand-arrows-alt me-2"></i> বড় করে দেখুন
                                                                        </a>
                                                                    </div>
                                                                @elseif(strtolower($ext) == 'pdf')
                                                                    <div class="d-flex align-items-center p-3 bg-light rounded border border-primary border-opacity-25">
                                                                        <div class="h1 mb-0 me-3 text-danger">
                                                                            <i class="fas fa-file-pdf"></i>
                                                                        </div>
                                                                        <div class="flex-grow-1">
                                                                            <div class="fw-bold">PDF নোটিশ ফাইল</div>
                                                                            <small class="text-muted">পিডিএফ ফাইলের মাধ্যমে বিস্তারিত দেখুন</small>
                                                                        </div>
                                                                        <div>
                                                                            <a href="{{ asset('storage/' . $notice->file_path) }}" target="_blank" class="btn btn-danger btn-sm rounded-pill px-4">
                                                                                <i class="fas fa-download me-2"></i> ডাউনলোড / দেখুন
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="modal-footer border-0">
                                                        <button type="button" class="btn btn-secondary px-4 rounded-pill"
                                                            data-bs-dismiss="modal">বন্ধ করুন</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-5 text-center text-muted">
                                        <i class="fas fa-info-circle fa-2x mb-3 text-light"></i>
                                        <p>কোনো নোটিশ রেকর্ড পাওয়া যায়নি।</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($notices->hasPages())
                    <div class="card-footer bg-white border-top-0 py-4 px-4 border-top">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                            <div class="text-muted small">
                                দেখানো হচ্ছে <strong>{{ $notices->firstItem() ?? 0 }}</strong> থেকে
                                <strong>{{ $notices->lastItem() ?? 0 }}</strong> সর্বমোট
                                <strong>{{ $notices->total() }}</strong> টি রেকর্ডের মধ্যে।
                            </div>
                            <div>
                                {{ $notices->appends(request()->query())->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Create Notice Modal -->
    <div class="modal fade" id="createNoticeModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content border-0 shadow-lg">
                <form action="{{ route('admin.notices.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header bg-primary text-white border-0">
                        <h5 class="modal-title fw-bold">নতুন নোটিশ তৈরি করুন</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">শিরোনাম <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control" placeholder="নোটিশের শিরোনাম লিখুন" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">বিস্তারিত নোটিশ <span class="text-danger">*</span></label>
                                <textarea name="content" class="form-control" rows="6" placeholder="নোটিশের মূল বিষয়বস্তু এখানে লিখুন..." required></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">ধরন</label>
                                <select name="type" class="form-select">
                                    <option value="info">Info (Blue)</option>
                                    <option value="success">Success (Green)</option>
                                    <option value="warning">Warning (Yellow)</option>
                                    <option value="danger">Danger (Red)</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">কাদের জন্য</label>
                                <select name="audience" class="form-select">
                                    <option value="all">সকলের জন্য</option>
                                    <option value="student">ছাত্রদের জন্য</option>
                                    <option value="teacher">শিক্ষকদের জন্য</option>
                                    <option value="staff">স্টাফদের জন্য</option>
                                </select>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">ফাইল আপলোড করুন (PDF বা ছবি)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-primary"><i class="fas fa-upload"></i></span>
                                    <input type="file" name="file" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                                </div>
                                <small class="text-muted mt-2 d-block">ফাইলের সর্বোচ্চ সাইজ ৫ এমবি হতে পারে। পিডিএফ বা ছবি ফরম্যাট সাপোর্টেড।</small>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0">
                        <button type="button" class="btn btn-secondary px-4 rounded-pill" data-bs-dismiss="modal">বাতিল</button>
                        <button type="submit" class="btn btn-primary px-5 rounded-pill shadow">প্রকাশ করুন</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .btn-light-info { background: #e0f2f1; }
        .btn-light-danger { background: #ffebee; }
        .btn-light-info:hover { background: #b2dfdb; color: #00796b !important; }
        .btn-light-danger:hover { background: #ffcdd2; color: #c62828 !important; }
        .modal-header .btn-close { filter: none; }
        .modal-lg { max-width: 800px; }
        .notice-body { border-left: 5px solid #0d6efd; line-height: 1.6; }
    </style>
@endsection