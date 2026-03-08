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

            .badge {
                border: 1px solid #000;
                color: #000;
            }

            .bg-success,
            .bg-danger {
                background-color: transparent !important;
                color: #000 !important;
                font-weight: bold;
            }
        }
    </style>

    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <h3><i class="bi bi-calculator-fill"></i> অ্যাডভান্সড ফিন্যান্সিয়াল রিপোর্ট</h3>
            <button onclick="window.print()" class="btn btn-dark"><i class="bi bi-printer"></i> প্রিন্ট রিপোর্ট</button>
        </div>

        {{-- Advanced Filter --}}
        <div class="card mb-4 shadow-sm bg-light no-print">
            <div class="card-body">
                <form action="{{ route('admin.finance.report') }}" method="GET">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-2">
                            <label class="fw-bold">রিপোর্টের ধরন</label>
                            <select name="type" class="form-select">
                                <option value="all" {{ request('type') == 'all' ? 'selected' : '' }}>সব (আয় ও ব্যয়)</option>
                                <option value="income" {{ request('type') == 'income' ? 'selected' : '' }}>শুধুমাত্র আয়
                                    (Income)</option>
                                <option value="expense" {{ request('type') == 'expense' ? 'selected' : '' }}>শুধুমাত্র ব্যয়
                                    (Expense)</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="fw-bold">নির্দিষ্ট খাত (Category)</label>
                            <select name="category_id" class="form-select select2">
                                <option value="all">সকল খাত</option>

                                <optgroup label="--- আয়ের খাত (Student Fees) ---">
                                    @foreach($feeHeads as $fh)
                                        <option value="fee_{{ $fh->id }}" {{ request('category_id') == 'fee_' . $fh->id ? 'selected' : '' }}>{{ $fh->name }}</option>
                                    @endforeach
                                </optgroup>

                                <optgroup label="--- অন্যান্য আয় (Donation/Others) ---">
                                    @foreach($incomeHeads as $ih)
                                        <option value="inc_{{ urlencode($ih) }}" {{ request('category_id') == 'inc_' . urlencode($ih) ? 'selected' : '' }}>{{ $ih }}
                                        </option>
                                    @endforeach
                                </optgroup>

                                <optgroup label="--- ব্যয়ের খাত (Expenses) ---">
                                    <option value="salary_head" {{ request('category_id') == 'salary_head' ? 'selected' : '' }}>শিক্ষক/স্টাফ বেতন</option>
                                    @foreach($expenseHeads as $eh)
                                        <option value="exp_{{ $eh->id }}" {{ request('category_id') == 'exp_' . $eh->id ? 'selected' : '' }}>{{ $eh->name }}</option>
                                    @endforeach
                                </optgroup>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="fw-bold">শুরু</label>
                            <input type="date" name="start_date" class="form-control"
                                value="{{ request('start_date', $startDate) }}">
                        </div>
                        <div class="col-md-2">
                            <label class="fw-bold">শেষ</label>
                            <input type="date" name="end_date" class="form-control"
                                value="{{ request('end_date', $endDate) }}">
                        </div>
                        <div class="col-md-1">
                            <label class="fw-bold">পেইজ</label>
                            <select name="per_page" class="form-select">
                                @foreach([10, 20, 30, 50, 100, 500, 1000] as $limit)
                                    <option value="{{ $limit }}" {{ request('per_page', 20) == $limit ? 'selected' : '' }}>
                                        {{ $limit }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex gap-1">
                                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i></button>
                                <a href="{{ route('admin.finance.report') }}" class="btn btn-outline-secondary"
                                    title="রিসেট"><i class="bi bi-arrow-clockwise"></i></a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @php
            $siteLogo = \App\Models\Setting::get('site_logo');
            $siteName = \App\Models\Setting::get('site_name_bn') ?: \App\Models\Setting::get('site_name', 'Madrasa Management System');
            $siteAddress = \App\Models\Setting::get('address', '');
            $sitePhone = \App\Models\Setting::get('phone', '');
        @endphp

        {{-- Report Print Header --}}
        <div class="text-center d-none d-print-block mb-4 border-bottom pb-3">
            @if($siteLogo)
                <img src="{{ Storage::url($siteLogo) }}" style="max-height: 80px;" class="mb-2" alt="Logo">
            @endif
            <h2 class="mb-1 fw-bold">{{ $siteName }}</h2>
            @if($siteAddress)
            <div class="mb-1">{{ $siteAddress }}</div> @endif
            @if($sitePhone)
            <div class="mb-1">Phone: {{ $sitePhone }}</div> @endif
            <h4 class="mt-3 text-dark fw-bold">ফিন্যান্সিয়াল রিপোর্ট (বিস্তারিত)</h4>
            <small>সময়কাল: {{ \Carbon\Carbon::parse($startDate)->format('d M, Y') }} থেকে
                {{ \Carbon\Carbon::parse($endDate)->format('d M, Y') }}</small>
        </div>

        {{-- Summary Cards --}}
        <div class="row mb-4 text-center">
            <div class="col-md-3">
                <div class="card border-success shadow-sm h-100">
                    <div class="card-body">
                        <h6 class="text-muted small">মোট আয় (Total Income)</h6>
                        <h3 class="text-success fw-bold">{{ number_format($totalIncome, 2) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-danger shadow-sm h-100">
                    <div class="card-body">
                        <h6 class="text-muted small">মোট ব্যয় (Total Expense)</h6>
                        <h3 class="text-danger fw-bold">{{ number_format($totalExpense, 2) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-warning shadow-sm h-100">
                    <div class="card-body">
                        <h6 class="text-muted small">ফান্ড ট্রান্সফার (Scholarship)</h6>
                        <h3 class="text-warning fw-bold">{{ number_format($totalFundTransfer, 2) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card {{ $netBalance >= 0 ? 'border-primary' : 'border-dark' }} shadow-sm h-100">
                    <div class="card-body">
                        <h6 class="text-muted small">নিট স্থিতি (Income - Expense)</h6>
                        <h3 class="{{ $netBalance >= 0 ? 'text-primary' : 'text-dark' }} fw-bold">
                            {{ number_format($netBalance, 2) }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- Detailed Ledger Table --}}
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">লেনদেনের বিস্তারিত বিবরণ</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped mb-0 table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>তারিখ</th>
                            <th>খাত / বিবরণ (Head)</th>
                            <th>বিস্তারিত</th>
                            <th>ধরন</th>
                            <th class="text-end">টাকার পরিমাণ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ledger as $item)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($item['date'])->format('d M, Y') }}</td>
                                <td>{{ $item['head'] }}</td>
                                <td><small class="text-muted">{{ $item['description'] }}</small></td>
                                <td>
                                    @if($item['type'] == 'income')
                                        <span class="badge bg-success">আয়</span>
                                    @elseif($item['type'] == 'expense')
                                        <span class="badge bg-danger">ব্যয়</span>
                                    @elseif($item['type'] == 'fund_transfer')
                                        <span class="badge bg-warning text-dark">ফান্ড ট্রান্সফার</span>
                                    @endif
                                </td>
                                <td class="text-end fw-bold">
                                    @if($item['type'] == 'income')
                                        <span class="text-success">+ {{ number_format($item['amount'], 2) }}</span>
                                    @elseif($item['type'] == 'expense')
                                        <span class="text-danger">- {{ number_format($item['amount'], 2) }}</span>
                                    @elseif($item['type'] == 'fund_transfer')
                                        <span class="text-warning">({{ number_format($item['amount'], 2) }})</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">নির্বাচিত ফিল্টারে কোনো লেনদেন পাওয়া যায়নি।
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if($ledger->count() > 0)
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td colspan="4" class="text-end">সর্বমোট আয়:</td>
                                <td class="text-end text-success">{{ number_format($totalIncome, 2) }}</td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-end">সর্বমোট ব্যয়:</td>
                                <td class="text-end text-danger">- {{ number_format($totalExpense, 2) }}</td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-end">নিট ব্যালেন্স:</td>
                                <td class="text-end {{ $netBalance >= 0 ? 'text-primary' : 'text-danger' }}">
                                    {{ number_format($netBalance, 2) }}
                                </td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
            <div class="card-footer bg-white py-3 no-print">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
                    <div class="text-muted small">
                        দেখানো হচ্ছে <strong>{{ $ledger->firstItem() ?? 0 }}</strong> থেকে
                        <strong>{{ $ledger->lastItem() ?? 0 }}</strong> সর্বমোট <strong>{{ $ledger->total() }}</strong> টি
                        রেকর্ডের মধ্যে।
                    </div>
                    <div>
                        {{ $ledger->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection