@extends('layouts.admin')

@section('content')

    {{-- প্রিন্ট স্টাইল --}}
    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            .card {
                border: none !important;
                box-shadow: none !important;
            }

            .table th,
            .table td {
                border: 1px solid #000 !important;
            }

            .print-header {
                display: block !important;
            }

            body {
                background: white !important;
                padding: 0 !important;
            }

            .container-fluid {
                padding: 0 !important;
            }
        }

        .print-header {
            display: none;
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .print-logo {
            max-height: 80px;
            margin-bottom: 10px;
        }

        .print-title {
            color: #d63384;
            margin-top: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }
    </style>

    <div class="container-fluid">

        @php
            $siteLogo = \App\Models\Setting::get('site_logo');
            $siteName = \App\Models\Setting::get('site_name_en') ?: \App\Models\Setting::get('site_name', 'Madrasa Management System');
            $siteAddress = \App\Models\Setting::get('address', '');
            $sitePhone = \App\Models\Setting::get('phone', '');
        @endphp

        {{-- হেডার (শুধু প্রিন্টে দেখাবে) --}}
        <div class="print-header">
            @if($siteLogo)
                <img src="{{ Storage::url($siteLogo) }}" class="print-logo" alt="Logo">
            @endif
            <h2 class="mb-1">{{ $siteName }}</h2>
            @if($siteAddress)
            <div class="mb-1">{{ $siteAddress }}</div> @endif
            @if($sitePhone)
            <div class="mb-1">Phone: {{ $sitePhone }}</div> @endif
            <h4 class="print-title mt-3">ব্যয় বিবরণী রিপোর্ট</h4>
            <p class="mb-0">সময়কাল: {{ request('start_date', 'শুরু') }} থেকে {{ request('end_date', 'বর্তমান') }}</p>
        </div>

        {{-- Header & Actions --}}
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <h3><i class="bi bi-cash-coin"></i> ব্যয় ব্যবস্থাপনা (Expense)</h3>
            <div>
                <button onclick="window.print()" class="btn btn-secondary me-2">
                    <i class="bi bi-printer"></i> প্রিন্ট করুন
                </button>
                {{-- বাকি বাটনগুলো আগের মতোই --}}
                <button class="btn btn-info text-white me-2" data-bs-toggle="modal" data-bs-target="#manageCategoryModal">
                    <i class="bi bi-tags"></i> খাত ব্যবস্থাপনা
                </button>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addExpenseModal">
                    <i class="bi bi-plus-lg"></i> খরচ যুক্ত করুন
                </button>
            </div>
        </div>

        {{-- ADVANCED FILTER SECTION --}}
        <div class="card mb-4 border-0 shadow-sm bg-light no-print">
            <div class="card-body">
                <form action="{{ route('admin.expenses.index') }}" method="GET">
                    <div class="row g-3 align-items-end">
                        {{-- Date Range --}}
                        <div class="col-md-3">
                            <label class="form-label fw-bold">শুরুর তারিখ</label>
                            <input type="date" name="start_date" class="form-control"
                                value="{{ request('start_date', date('Y-m-01')) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">শেষ তারিখ</label>
                            <input type="date" name="end_date" class="form-control"
                                value="{{ request('end_date', date('Y-m-d')) }}">
                        </div>

                        {{-- Category Filter (NEW) --}}
                        <div class="col-md-3">
                            <label class="form-label fw-bold">খাত অনুযায়ী দেখুন</label>
                            <select name="category_id" class="form-select">
                                <option value="all">সব খাত (All Categories)</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Per Page --}}
                        <div class="col-md-3">
                            <label class="form-label fw-bold">পেইজ রো</label>
                            <select name="per_page" class="form-select">
                                @foreach([10, 20, 30, 50, 100, 500, 1000] as $limit)
                                    <option value="{{ $limit }}" {{ request('per_page', 20) == $limit ? 'selected' : '' }}>
                                        {{ $limit }} টি করে দেখুন
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-dark w-100"><i class="bi bi-filter"></i> ফিল্টার
                                    করুন</button>
                                <a href="{{ route('admin.expenses.index') }}" class="btn btn-outline-secondary"><i
                                        class="bi bi-arrow-clockwise"></i></a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- SUMMARY BOX (DYNAMIC TOTAL) --}}
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="alert alert-danger d-flex justify-content-between align-items-center border-0 shadow-sm">
                    <div>
                        <h5 class="mb-0"><i class="bi bi-calculator"></i> নির্বাচিত সময়ের মোট খরচ:</h5>
                        <small>
                            @if(request('category_id') && request('category_id') != 'all')
                                (খাত: {{ $categories->firstWhere('id', request('category_id'))->name ?? '' }})
                            @else
                                (সকল খাত)
                            @endif
                        </small>
                    </div>
                    <h2 class="mb-0 fw-bold">{{ number_format($totalExpense, 2) }} টাকা</h2>
                </div>
            </div>
        </div>

        {{-- EXPENSE TABLE --}}
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>তারিখ</th>
                            <th>খাত (Category)</th>
                            <th>বিবরণ</th>
                            <th>টাকা</th>
                            <th>এন্ট্রি দিয়েছেন</th>
                            <th>অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expenses as $expense)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($expense->date)->format('d M, Y') }}</td>
                                <td><span class="badge bg-secondary">{{ $expense->category->name ?? 'N/A' }}</span></td>
                                <td>
                                    {{ $expense->title }}
                                    @if($expense->description)
                                        <br><small class="text-muted">{{ $expense->description }}</small>
                                    @endif
                                </td>
                                <td class="fw-bold text-danger">{{ number_format($expense->amount, 2) }}</td>
                                <td>{{ $expense->user->name ?? 'N/A' }}</td>
                                <td>
                                    <form action="{{ route('admin.expenses.destroy', $expense->id) }}" method="POST"
                                        onsubmit="return confirm('নিশ্চিত?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center p-5 text-muted">কোনো খরচের রেকর্ড পাওয়া যায়নি।</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($expenses->hasPages())
                <div class="card-footer bg-white border-top-0 py-4 px-4 border-top">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                        <div class="text-muted small">
                            দেখানো হচ্ছে <strong>{{ $expenses->firstItem() ?? 0 }}</strong> থেকে
                            <strong>{{ $expenses->lastItem() ?? 0 }}</strong> সর্বমোট <strong>{{ $expenses->total() }}</strong>
                            টি রেকর্ডের মধ্যে।
                        </div>
                        <div>
                            {{ $expenses->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- MODAL 1: ADD EXPENSE --}}
    <div class="modal fade" id="addExpenseModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admin.expenses.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title">নতুন খরচ যুক্ত করুন</h5><button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>তারিখ</label>
                            <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="mb-3">
                            <label>খাত নির্বাচন করুন</label>
                            <select name="expense_category_id" class="form-select" required>
                                <option value="">-- নির্বাচন করুন --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>বিবরণ (Title)</label>
                            <input type="text" name="title" class="form-control" placeholder="যেমন: মাগরিবের নাস্তা"
                                required>
                        </div>
                        <div class="mb-3">
                            <label>টাকার পরিমাণ</label>
                            <input type="number" name="amount" class="form-control" step="0.01" required>
                        </div>
                        <div class="mb-3">
                            <label>বিস্তারিত (Optional)</label>
                            <textarea name="description" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer"><button type="submit" class="btn btn-primary">সেভ করুন</button></div>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL 2: MANAGE CATEGORIES (ADD & DELETE) --}}
    <div class="modal fade" id="manageCategoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">খাত ব্যবস্থাপনা (Categories)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                    {{-- Add New Category Form --}}
                    <form action="{{ route('admin.expenses.category.store') }}" method="POST" class="mb-4">
                        @csrf
                        <label class="form-label">নতুন খাত তৈরি করুন</label>
                        <div class="input-group">
                            <input type="text" name="name" class="form-control" placeholder="যেমন: বিদ্যুৎ বিল" required>
                            <button class="btn btn-success" type="submit">যোগ করুন</button>
                        </div>
                    </form>

                    <hr>
                    <h6 class="text-muted mb-3">বিদ্যমান খাতসমূহ (Delete করতে ডানপাশের বাটনে চাপুন)</h6>

                    {{-- List of Categories --}}
                    <ul class="list-group" style="max-height: 300px; overflow-y: auto;">
                        @foreach($categories as $cat)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>{{ $cat->name }}</span>
                                <form action="{{ route('admin.expenses.category.destroy', $cat->id) }}" method="POST"
                                    onsubmit="return confirm('সতর্কতা: এই খাতটি ডিলিট করলে আর ফিরিয়ে আনা যাবে না। আপনি কি নিশ্চিত?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection