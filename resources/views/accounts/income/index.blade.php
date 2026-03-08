@extends('layouts.admin')

@section('content')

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

            .bg-success {
                background-color: #d1e7dd !important;
                -webkit-print-color-adjust: exact;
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
            color: #1a3c5a;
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

        {{-- প্রিন্ট হেডার --}}
        <div class="print-header">
            @if($siteLogo)
                <img src="{{ Storage::url($siteLogo) }}" class="print-logo" alt="Logo">
            @endif
            <h2 class="mb-1">{{ $siteName }}</h2>
            @if($siteAddress)
            <div class="mb-1">{{ $siteAddress }}</div> @endif
            @if($sitePhone)
            <div class="mb-1">Phone: {{ $sitePhone }}</div> @endif
            <h4 class="print-title mt-3">আয় বিবরণী রিপোর্ট</h4>
            <p class="mb-0">সময়কাল: {{ request('start_date', 'শুরু') }} থেকে {{ request('end_date', 'বর্তমান') }}</p>
        </div>

        {{-- অ্যাকশন বাটন (No Print) --}}
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <h3><i class="bi bi-wallet2"></i> অন্যান্য আয় ও অনুদান</h3>
            <div>
                <button onclick="window.print()" class="btn btn-secondary me-2">
                    <i class="bi bi-printer"></i> প্রিন্ট করুন
                </button>
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addIncomeModal">
                    <i class="bi bi-plus-circle"></i> নতুন আয় যুক্ত করুন
                </button>
            </div>
        </div>

        {{-- অ্যাডভান্সড ফিল্টার (No Print) --}}
        <div class="card mb-4 border-0 shadow-sm bg-light no-print">
            <div class="card-body">
                <form action="{{ route('admin.finance.income.index') }}" method="GET">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-2">
                            <label class="form-label fw-bold">শুরুর তারিখ</label>
                            <input type="date" name="start_date" class="form-control"
                                value="{{ request('start_date', date('Y-m-01')) }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold">শেষ তারিখ</label>
                            <input type="date" name="end_date" class="form-control"
                                value="{{ request('end_date', date('Y-m-d')) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">খাত (Category)</label>
                            <select name="category" class="form-select">
                                <option value="all">সব খাত</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold">পেইজ রো</label>
                            <select name="per_page" class="form-select">
                                @foreach([10, 20, 30, 50, 100, 500, 1000] as $limit)
                                    <option value="{{ $limit }}" {{ request('per_page', 20) == $limit ? 'selected' : '' }}>
                                        {{ $limit }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-dark w-100"><i class="bi bi-filter"></i>
                                    ফিল্টার</button>
                                <a href="{{ route('admin.finance.income.index') }}" class="btn btn-outline-secondary"><i
                                        class="bi bi-arrow-clockwise"></i></a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- টোটাল সামারি বক্স --}}
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="alert alert-success d-flex justify-content-between align-items-center border-0 shadow-sm">
                    <div>
                        <h5 class="mb-0"><i class="bi bi-graph-up-arrow"></i> নির্বাচিত সময়ের মোট আয়:</h5>
                        <small>{{ request('category') && request('category') != 'all' ? '(খাত: ' . request('category') . ')' : '(সকল খাত)' }}</small>
                    </div>
                    <h2 class="mb-0 fw-bold">{{ number_format($totalIncome, 2) }} টাকা</h2>
                </div>
            </div>
        </div>

        {{-- ইনকাম টেবিল --}}
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover table-bordered mb-0">
                    <thead class="table-success text-dark">
                        <tr>
                            <th>তারিখ</th>
                            <th>খাত (Category)</th>
                            <th>উৎস/দাতা</th>
                            <th>টাকা</th>
                            <th class="no-print">অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($incomes as $income)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($income->date)->format('d M, Y') }}</td>
                                <td><span class="badge bg-info text-dark">{{ $income->category }}</span></td>
                                <td>
                                    {{ $income->source_name ?? '-' }}
                                    @if($income->description) <br><small class="text-muted">{{ $income->description }}</small>
                                    @endif
                                </td>
                                <td class="fw-bold text-success">{{ number_format($income->amount, 2) }}</td>
                                <td class="no-print">
                                    <form action="{{ route('admin.finance.income.destroy', $income->id) }}" method="POST"
                                        onsubmit="return confirm('নিশ্চিত ডিলিট করবেন?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center p-5 text-muted">কোনো আয়ের রেকর্ড পাওয়া যায়নি।</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($incomes->hasPages())
                <div class="card-footer bg-white border-0 py-4 px-4 border-top">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                        <div class="text-muted small">
                            দেখানো হচ্ছে <strong>{{ $incomes->firstItem() ?? 0 }}</strong> থেকে
                            <strong>{{ $incomes->lastItem() ?? 0 }}</strong> সর্বমোট <strong>{{ $incomes->total() }}</strong> টি
                            রেকর্ডের মধ্যে।
                        </div>
                        <div>
                            {{ $incomes->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- MODAL: ADD INCOME --}}
    <div class="modal fade" id="addIncomeModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admin.finance.income.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title">নতুন আয় যুক্ত করুন</h5><button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>তারিখ</label>
                            <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="mb-3">
                            <label>খাত (Category)</label>
                            <input type="text" name="category" class="form-control" list="income_categories"
                                placeholder="যেমন: Donation" required>
                            <datalist id="income_categories">
                                <option value="Donation (দান)">
                                <option value="Govt. Grant (সরকারি অনুদান)">
                                <option value="Rent (দোকান ভাড়া)">
                                <option value="Waz Mahfil (ওয়াজ মাহফিল)">
                                <option value="Lillah Fund (লিল্লাহ ফান্ড)">
                            </datalist>
                        </div>
                        <div class="mb-3">
                            <label>দাতার নাম / উৎস (Optional)</label>
                            <input type="text" name="source_name" class="form-control" placeholder="কার থেকে প্রাপ্ত">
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
                    <div class="modal-footer"><button type="submit" class="btn btn-success">সেভ করুন</button></div>
                </div>
            </form>
        </div>
    </div>
@endsection