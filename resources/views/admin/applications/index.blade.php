@extends('layouts.admin')

@section('title', 'আবেদনপত্র (Applications)')

@section('content')
<div class="container-fluid">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">শিক্ষার্থীদের আবেদনসমূহ</h5>
        </div>
        <div class="card-body">
            <!-- Filter Section -->
            <form action="{{ route('admin.applications.index') }}" method="GET" class="mb-4">
                <div class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label small text-muted">শ্রেণি</label>
                        <select name="class_id" class="form-select form-select-sm">
                            <option value="">সকল শ্রেণি</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small text-muted">সেকশন</label>
                        <select name="section_id" class="form-select form-select-sm">
                            <option value="">সকল সেকশন</option>
                            @foreach($sections as $section)
                                <option value="{{ $section->id }}" {{ request('section_id') == $section->id ? 'selected' : '' }}>
                                    {{ $section->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small text-muted">আবেদনের ধরন</label>
                        <select name="type" class="form-select form-select-sm">
                            <option value="">সকল</option>
                            <option value="leave" {{ request('type') == 'leave' ? 'selected' : '' }}>ছুটি (Leave)</option>
                            <option value="tc" {{ request('type') == 'tc' ? 'selected' : '' }}>ট্রান্সফার (TC)</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small text-muted">স্ট্যাটাস</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="">সকল</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>অপেক্ষমান</option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>অনুমোদিত</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>প্রত্যাখ্যাত</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small text-muted">পেইজ রো</label>
                        <select name="per_page" class="form-select form-select-sm">
                            @foreach([10, 20, 30, 50, 100, 500, 1000] as $limit)
                                <option value="{{ $limit }}" {{ request('per_page', 20) == $limit ? 'selected' : '' }}>
                                    {{ $limit }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-sm w-100">
                                <i class="bi bi-funnel"></i> ফিল্টার
                            </button>
                            <a href="{{ route('admin.applications.index') }}" class="btn btn-secondary btn-sm">
                                <i class="bi bi-arrow-counterclockwise"></i> রিসেট
                            </a>
                        </div>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>তারিখ</th>
                            <th>শিক্ষার্থী</th>
                            <th>ধরন</th>
                            <th>বিষয়</th>
                            <th>সময়কাল</th>
                            <th>স্ট্যাটাস</th>
                            <th>অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($applications as $app)
                        <tr>
                            <td>{{ $app->created_at->format('d M, Y') }}</td>
                            <td>
                                <div>{{ $app->student->name ?? '-' }}</div>
                                <small class="text-muted">Roll: {{ $app->student->roll_no ?? '-' }}</small>
                                @if($app->student && $app->student->guardian)
                                    <div class="small mt-1 border-top pt-1">
                                        <i class="bi bi-person text-secondary"></i> {{ $app->student->guardian->name }} <br>
                                        <a href="tel:{{ $app->student->guardian->phone }}" class="text-decoration-none fw-bold text-success">
                                            <i class="bi bi-telephone-fill"></i> {{ $app->student->guardian->phone }}
                                        </a>
                                    </div>
                                @endif
                            </td>
                            <td>
                                @if($app->type == 'leave')
                                    <span class="badge bg-info">ছুটি</span>
                                @else
                                    <span class="badge bg-warning text-dark">TC</span>
                                @endif
                            </td>
                            <td>{{ $app->subject }}</td>
                            <td>
                                @if($app->start_date)
                                    {{ \Carbon\Carbon::parse($app->start_date)->format('d M') }} - 
                                    {{ \Carbon\Carbon::parse($app->end_date)->format('d M, Y') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($app->status == 'approved')
                                    <span class="badge bg-success">অনুমোদিত</span>
                                @elseif($app->status == 'rejected')
                                    <span class="badge bg-danger">প্রত্যাখ্যাত</span>
                                @else
                                    <span class="badge bg-secondary">অপেক্ষমান</span>
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#viewApp{{ $app->id }}">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- View/Action Modal -->
                        <div class="modal fade" id="viewApp{{ $app->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">আবেদনের বিস্তারিত</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('admin.applications.updateStatus', $app->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <small class="text-muted">শিক্ষার্থী</small>
                                                    <div class="fw-bold">{{ $app->student->name ?? '-' }} (Roll: {{ $app->student->roll_no ?? '-' }})</div>
                                                </div>
                                                @if($app->student && $app->student->guardian)
                                                <div class="col-md-6 border-start">
                                                    <small class="text-muted">অভিভাবক</small>
                                                    <div class="fw-bold">{{ $app->student->guardian->name }}</div>
                                                    <a href="tel:{{ $app->student->guardian->phone }}" class="d-block mt-1 text-decoration-none fw-bold text-success">
                                                        <i class="bi bi-telephone-fill me-1"></i> কল করুন: {{ $app->student->guardian->phone }}
                                                    </a>
                                                </div>
                                                @endif
                                            </div>
                                            <p><strong>বিস্তারিত:</strong> {{ $app->description }}</p>
                                            <hr>
                                            <div class="mb-3">
                                                <label class="form-label">অ্যাডমিন নোট</label>
                                                <textarea name="admin_note" class="form-control" rows="2">{{ $app->admin_note }}</textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">স্ট্যাটাস পরিবর্তন</label>
                                                <select name="status" class="form-select">
                                                    <option value="pending" {{ $app->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                    <option value="approved" {{ $app->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                                    <option value="rejected" {{ $app->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">বন্ধ করুন</button>
                                            <button type="submit" class="btn btn-primary">আপডেট করুন</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($applications->hasPages())
                <div class="card-footer bg-white border-top-0 py-4 px-4 border-top">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                        <div class="text-muted small">
                            দেখানো হচ্ছে <strong>{{ $applications->firstItem() ?? 0 }}</strong> থেকে <strong>{{ $applications->lastItem() ?? 0 }}</strong> সর্বমোট <strong>{{ $applications->total() }}</strong> টি রেকর্ডের মধ্যে।
                        </div>
                        <div>
                            {{ $applications->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
