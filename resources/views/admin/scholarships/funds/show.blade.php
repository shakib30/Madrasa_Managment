@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0 text-primary fw-bold"><i class="bi bi-piggy-bank me-2"></i> {{ $fund->name }}</h4>
                <p class="text-muted small mb-0">তহবিল বিস্তারিত ও লেনদেনের ইতিহাস</p>
            </div>
            <a href="{{ route('admin.scholarship-funds.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> ফিরে যান
            </a>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="avatar-lg bg-primary bg-opacity-10 text-primary rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center"
                            style="width: 80px; height: 80px;">
                            <i class="bi bi-wallet2 fs-1"></i>
                        </div>
                        <h6 class="text-uppercase text-muted ls-1">বর্তমান ব্যালেন্স</h6>
                        <h2 class="fw-bold text-dark mb-0">৳{{ number_format($fund->current_balance) }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold"><i class="bi bi-info-circle me-2"></i>তহবিল তথ্য</h6>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <td class="text-muted" width="30%">স্ট্যাটাস</td>
                                <td>
                                    @if($fund->status)
                                        <span class="badge bg-success">সক্রিয়</span>
                                    @else
                                        <span class="badge bg-danger">নিষ্ক্রিয়</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted">তৈরি হয়েছে</td>
                                <td class="fw-bold">{{ $fund->created_at->format('d M, Y') }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">সর্বশেষ আপডেট</td>
                                <td class="fw-bold">{{ $fund->updated_at->diffForHumans() }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2"></i>লেনেদেনের ইতিহাস (Transaction History)</h6>
                <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addMoneyModal">
                        <i class="bi bi-plus-lg me-1"></i> জমা দিন
                    </button>
                    <a href="{{ route('admin.scholarships.cash.create') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-cash-coin me-1"></i> নগদ প্রদান
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-secondary text-uppercase small">
                            <tr>
                                <th class="ps-4">তারিখ</th>
                                <th>বিবরণ & উৎস</th>
                                <th>রেফারেন্স</th>
                                <th>ধরণ</th>
                                <th class="text-end pe-4">পরিমাণ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $trx)
                                <tr>
                                    <td class="ps-4 text-muted small">{{ $trx->created_at->format('d M, Y h:i A') }}</td>
                                    <td>
                                        {{ $trx->description }}
                                        @if($trx->source)
                                            <br><small class="text-muted">উৎস: <span
                                                    class="badge bg-secondary bg-opacity-10 text-secondary">{{ $trx->source }}</span></small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($trx->reference_type == 'App\Models\Invoice')
                                            <span class="badge bg-light text-dark border">Invoice #{{ $trx->reference_id }}</span>
                                        @elseif($trx->reference_type == 'App\Models\Student')
                                            <span class="badge bg-info bg-opacity-10 text-info">Student ID:
                                                {{ $trx->reference_id }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($trx->type == 'credit')
                                            <span class="badge bg-success-subtle text-success">জমা (Credit)</span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger">খরচ (Debit)</span>
                                        @endif
                                    </td>
                                    <td
                                        class="text-end pe-4 fw-bold {{ $trx->type == 'credit' ? 'text-success' : 'text-danger' }}">
                                        {{ $trx->type == 'credit' ? '+' : '-' }} ৳{{ number_format($trx->amount) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="bi bi-list-check fs-1 d-block mb-2"></i>
                                        কোনো লেনদেন পাওয়া যায়নি
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white py-3">
                {{ $transactions->links() }}
            </div>
        </div>
    </div>

    <!-- Add Money Modal -->
    <div class="modal fade" id="addMoneyModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admin.scholarship-funds.add-money', $fund->id) }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">তহবিলে অর্থ জমা দিন</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">উৎস (Source) <span class="text-danger">*</span></label>
                            <select name="source" id="sourceSelect" class="form-select" required
                                onchange="checkSourceBalance()">
                                <option value="">নির্বাচন করুন...</option>
                                @foreach($fundSources as $source)
                                    <option value="{{ $source->name }}">{{ $source->name }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted" id="balanceDisplay">ব্যালেন্স চেক করতে উৎস নির্বাচন করুন</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">পরিমান <span class="text-danger">*</span></label>
                            <input type="number" name="amount" class="form-control" required min="1">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">বিবরণ (অপশনাল)</label>
                            <input type="text" name="description" class="form-control" placeholder="যেমন: দাতা এর নাম">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">জমা দিন</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    </div>

    <script>
        function checkSourceBalance() {
            const source = document.getElementById('sourceSelect').value;
            const display = document.getElementById('balanceDisplay');

            if (!source) {
                display.innerText = 'ব্যালেন্স চেক করতে উৎস নির্বাচন করুন';
                return;
            }

            display.innerText = 'যাচাই করা হচ্ছে...';

            fetch(`/admin/scholarship-funds/check-balance?source=${encodeURIComponent(source)}`)
                .then(response => response.json())
                .then(data => {
                    const balance = data.balance;
                    display.innerText = `বর্তমান ব্যালেন্স: ৳${Number(balance).toLocaleString()}`;
                    if (balance > 0) {
                        display.className = 'small text-success fw-bold';
                    } else {
                        display.className = 'small text-danger fw-bold';
                    }
                })
                .catch(error => {
                    display.innerText = 'ব্যালেন্স চেক করতে সমস্যা হয়েছে';
                    console.error('Error:', error);
                });
        }
    </script>
@endsection