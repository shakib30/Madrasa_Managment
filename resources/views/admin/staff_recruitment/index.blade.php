@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0 text-primary"><i class="bi bi-briefcase"></i> নিয়োগ আবেদনসমূহ</h4>
            <a href="{{ route('admin.staff.create') }}" class="btn btn-primary">
                <i class="bi bi-person-plus-fill"></i> নতুন স্টাফ যোগ (Direct Add)
            </a>
        </div>

        <div class="card shadow border-0">
            <div class="card-body">
                {{-- Filter --}}
                <form action="" method="GET" class="row g-3 mb-4">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control"
                            placeholder="নাম, ফোন বা ট্র্যাকিং নম্বর দিয়ে খুঁজুন..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">সকল স্ট্যাটাস</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <select name="per_page" class="form-select">
                            @foreach([10, 20, 30, 50, 100, 500, 1000] as $limit)
                                <option value="{{ $limit }}" {{ request('per_page', 20) == $limit ? 'selected' : '' }}>
                                    {{ $limit }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <div class="d-flex gap-1">
                            <button type="submit" class="btn btn-secondary w-100"><i class="bi bi-search"></i></button>
                            <a href="{{ route('admin.recruitment.index') }}" class="btn btn-outline-secondary"
                                title="রিসেট"><i class="bi bi-arrow-counterclockwise"></i></a>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>ছবি</th>
                                <th>নাম ও ফোন</th>
                                <th>পদ (Designation)</th>
                                <th>আবেদনের তারিখ</th>
                                <th>স্ট্যাটাস</th>
                                <th class="text-end">অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($applications as $app)
                                <tr>
                                    <td>{{ $app->tracking_no }}</td>
                                    <td>
                                        @if($app->photo)
                                            <img src="{{ asset('storage/' . $app->photo) }}" class="rounded-circle" width="40"
                                                height="40" alt="Photo">
                                        @else
                                            <div class="avatar-placeholder rounded-circle bg-light text-secondary d-flex align-items-center justify-content-center"
                                                style="width: 40px; height: 40px;">
                                                <i class="bi bi-person"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-bold">{{ $app->name }}</div>
                                        <div class="small text-muted">{{ $app->phone }}</div>
                                    </td>
                                    <td>{{ $app->designation }}</td>
                                    <td>{{ $app->created_at->format('d M, Y h:i A') }}</td>
                                    <td>
                                        @if($app->status == 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif($app->status == 'approved')
                                            <span class="badge bg-success">Approved</span>
                                        @else
                                            <span class="badge bg-danger">Rejected</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group">
                                            <a href="{{ route('admin.recruitment.show', $app->id) }}"
                                                class="btn btn-sm btn-info text-white" title="বিস্তারিত দেখুন">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.recruitment.preview', $app->id) }}"
                                                class="btn btn-sm btn-secondary" title="Preview & Print" target="_blank">
                                                <i class="bi bi-printer"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger"
                                                onclick="if(confirm('Are you sure?')) document.getElementById('delete-form-{{ $app->id }}').submit();">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                        <form id="delete-form-{{ $app->id }}"
                                            action="{{ route('admin.recruitment.destroy', $app->id) }}" method="POST"
                                            style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">কোনো আবেদন পাওয়া যায়নি।</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($applications->hasPages())
                    <div class="mt-4 border-top pt-3">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                            <div class="text-muted small">
                                দেখানো হচ্ছে <strong>{{ $applications->firstItem() ?? 0 }}</strong> থেকে
                                <strong>{{ $applications->lastItem() ?? 0 }}</strong> সর্বমোট
                                <strong>{{ $applications->total() }}</strong> টি রেকর্ডের মধ্যে।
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