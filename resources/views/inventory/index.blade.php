@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="bi bi-box-seam"></i> ইনভেন্টরি ম্যানেজমেন্ট</h3>
        <div>
            <a href="{{ route('admin.inventory.stock') }}" class="btn btn-warning me-2">
                <i class="bi bi-arrow-left-right"></i> স্টক ইন/আউট
            </a>
            <button type="button" class="btn btn-info me-2 text-white" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                <i class="bi bi-tags"></i> নতুন ক্যাটাগরি
            </button>
            <a href="{{ route('admin.inventory.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> নতুন আইটেম
            </a>
        </div>
    </div>

    {{-- Filter --}}
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="আইটেম খুঁজুন..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <select name="category" class="form-select">
                        <option value="">সব ক্যাটাগরি</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-dark"><i class="bi bi-search"></i> খুঁজুন</button>
                    <a href="{{ route('admin.inventory.index') }}" class="btn btn-secondary">রিসেট</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Inventory Table --}}
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>আইটেম</th>
                            <th>ক্যাটাগরি</th>
                            <th class="text-center">স্টক</th>
                            <th>ইউনিট</th>
                            <th>অবস্থা</th>
                            <th>লোকেশন</th>
                            <th class="text-end">মূল্য</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->name }}</strong>
                                @if($item->description)
                                    <br><small class="text-muted">{{ Str::limit($item->description, 50) }}</small>
                                @endif
                            </td>
                            <td><span class="badge bg-secondary">{{ $item->category->name }}</span></td>
                            <td class="text-center">
                                <span class="badge {{ $item->quantity > 10 ? 'bg-success' : ($item->quantity > 0 ? 'bg-warning' : 'bg-danger') }}">
                                    {{ $item->quantity }}
                                </span>
                            </td>
                            <td>{{ $item->unit }}</td>
                            <td>
                                @php
                                    $conditionColors = [
                                        'new' => 'success',
                                        'good' => 'primary',
                                        'fair' => 'warning',
                                        'poor' => 'danger'
                                    ];
                                    $conditionLabels = [
                                        'new' => 'নতুন',
                                        'good' => 'ভালো',
                                        'fair' => 'মোটামুটি',
                                        'poor' => 'খারাপ'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $conditionColors[$item->condition] ?? 'secondary' }}">
                                    {{ $conditionLabels[$item->condition] ?? $item->condition }}
                                </span>
                            </td>
                            <td>{{ $item->location ?? '-' }}</td>
                            <td class="text-end">{{ $item->purchase_price ? '৳' . number_format($item->purchase_price, 2) : '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">কোনো আইটেম পাওয়া যায়নি</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($items->hasPages())
        <div class="card-footer">
            {{ $items->links() }}
        </div>
        @endif
    </div>
    {{-- Add Category Modal --}}
    <div class="modal fade" id="addCategoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">নতুন ক্যাটাগরি যোগ করুন</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.inventory.category.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">ক্যাটাগরির নাম</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">বিবরণ (ঐচ্ছিক)</label>
                            <textarea name="description" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">বন্ধ করুন</button>
                        <button type="submit" class="btn btn-primary">সংরক্ষণ করুন</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
