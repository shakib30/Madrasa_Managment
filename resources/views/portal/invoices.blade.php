@extends('portal.layout')

@section('content')
    <div class="row g-4">
        <div class="col-12">
            {{-- Overdue Alert Banner --}}
            @if(isset($overdueInvoices) && $overdueInvoices->count() > 0)
                <div class="alert alert-danger border-danger border-2 shadow-sm mb-3" role="alert">
                    <div class="d-flex align-items-start gap-3">
                        <i class="bi bi-exclamation-triangle-fill fs-3 text-danger mt-1 flex-shrink-0"></i>
                        <div>
                            <h5 class="fw-bold mb-1">⚠️ বকেয়া বেতন রয়েছে!</h5>
                            <p class="mb-2">নিচের মাসের বেতন এখনো পরিশোধ হয়নি। দয়া করে অতি শীঘ্রই পরিশোধ করুন:</p>
                            <ul class="mb-0 ps-3">
                                @foreach($overdueInvoices as $ov)
                                    <li class="fw-bold">
                                        {{ $ov->month ?? '' }} {{ $ov->year ?? '' }}
                                        &mdash; বকেয়া: <span
                                            class="text-danger">৳{{ number_format($ov->due_amount ?? $ov->total_amount, 0) }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Tabs --}}
            <ul class="nav nav-tabs mb-3" id="invoiceTabs">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#invoices-tab">
                        <i class="bi bi-receipt me-1"></i>ইনভয়েস
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#history-tab">
                        <i class="bi bi-clock-history me-1"></i>পেমেন্ট হিস্টরি
                        @if($paymentHistory->where('status', 'pending')->count() > 0)
                            <span
                                class="badge bg-warning text-dark ms-1">{{ $paymentHistory->where('status', 'pending')->count() }}
                                হোল্ড</span>
                        @endif
                    </a>
                </li>
            </ul>

            <div class="tab-content">
                {{-- ===== INVOICES TAB ===== --}}
                <div class="tab-pane fade show active" id="invoices-tab">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold"><i class="bi bi-credit-card me-2 text-primary"></i>পেমেন্ট ও ইনভয়েস
                            </h5>
                        </div>
                        <div class="card-body">
                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show">
                                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            {{-- Filter --}}
                            <form action="{{ route('portal.invoices') }}" method="GET" class="mb-3">
                                <div class="row g-2">
                                    <div class="col-md-3">
                                        <select name="status" class="form-select" onchange="this.form.submit()">
                                            <option value="">সকল স্ট্যাটাস</option>
                                            <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>পরিশোধিত
                                            </option>
                                            <option value="partial" {{ request('status') == 'partial' ? 'selected' : '' }}>
                                                আংশিক
                                            </option>
                                            <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>
                                                বকেয়া
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-md-3"><input type="date" name="date_from" class="form-control"
                                            value="{{ request('date_from') }}"></div>
                                    <div class="col-md-3"><input type="date" name="date_to" class="form-control"
                                            value="{{ request('date_to') }}"></div>
                                    <div class="col-md-3"><button type="submit" class="btn btn-primary w-100"><i
                                                class="bi bi-search"></i> খুঁজুন</button></div>
                                </div>
                            </form>

                            @if($invoices->isEmpty())
                                <div class="text-center py-5 text-muted">
                                    <i class="bi bi-wallet2 display-1"></i>
                                    <p class="mt-3">কোনো ইনভয়েস পাওয়া যায়নি।</p>
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead class="bg-light">
                                            <tr>
                                                <th>ইনভয়েস</th>
                                                <th>তারিখ</th>
                                                <th class="text-end">মোট</th>
                                                <th class="text-end">পরিশোধিত</th>
                                                <th class="text-end text-danger">বকেয়া</th>
                                                <th>স্ট্যাটাস</th>
                                                <th>অ্যাকশন</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($invoices as $invoice)
                                                @php
                                                    $pendingPayments = $invoice->payments->where('status', 'pending');
                                                    $pendingTotal = $pendingPayments->sum('amount');
                                                    $approvedTotal = $invoice->paid_amount ?? 0;
                                                    $totalAmt = $invoice->total_amount ?? $invoice->amount ?? 0;
                                                    $effectiveDue = max(0, $totalAmt - $approvedTotal - $pendingTotal);
                                                @endphp
                                                <tr>
                                                    <td class="fw-bold">
                                                        #{{ $invoice->invoice_no ?? $invoice->invoice_number ?? $invoice->id }}
                                                        @if($invoice->title ?? $invoice->month ?? '')
                                                            <br><small
                                                                class="text-muted fw-normal">{{ $invoice->title ?? ($invoice->month . ' ' . $invoice->year) }}</small>
                                                        @endif
                                                    </td>
                                                    <td>{{ \Carbon\Carbon::parse($invoice->created_at)->format('d M, Y') }}</td>
                                                    <td class="text-end fw-bold">৳{{ number_format($totalAmt, 0) }}</td>
                                                    <td class="text-end text-success">৳{{ number_format($approvedTotal, 0) }}</td>
                                                    <td class="text-end text-danger fw-bold">
                                                        ৳{{ number_format($totalAmt - $approvedTotal, 0) }}
                                                        @if($pendingTotal > 0)
                                                            <br>
                                                            <span class="badge bg-warning text-dark"
                                                                title="অপেক্ষমান পেমেন্ট, অ্যাডমিন অনুমোদনের অপেক্ষায়">
                                                                <i class="bi bi-hourglass-split"></i> হোল্ড
                                                                ৳{{ number_format($pendingTotal, 0) }}
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if(strtolower($invoice->status) == 'paid')
                                                            <span class="badge bg-success">পরিশোধিত</span>
                                                        @elseif(strtolower($invoice->status) == 'partial')
                                                            <span class="badge bg-info text-dark">আংশিক</span>
                                                        @else
                                                            <span class="badge bg-danger">বকেয়া</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if(strtolower($invoice->status) != 'paid' && $effectiveDue > 0)
                                                            <button type="button" class="btn btn-sm btn-primary"
                                                                onclick="openPayModal({{ $invoice->id }}, {{ $effectiveDue }})">
                                                                <i class="bi bi-credit-card"></i>
                                                                {{ $pendingTotal > 0 ? 'বাকি পে করুন' : 'Pay Now' }}
                                                            </button>
                                                        @elseif($pendingTotal > 0 && $effectiveDue <= 0)
                                                            <span class="badge bg-warning text-dark"><i
                                                                    class="bi bi-hourglass-split"></i> অনুমোদনের অপেক্ষায়</span>
                                                        @else
                                                            <span class="text-success"><i class="bi bi-check-circle-fill"></i></span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="mt-3">{{ $invoices->links() }}</div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- ===== PAYMENT HISTORY TAB ===== --}}
                <div class="tab-pane fade" id="history-tab">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2 text-primary"></i>পেমেন্ট হিস্টরি
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            @if($paymentHistory->isEmpty())
                                <div class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox display-4 d-block mb-2"></i>
                                    কোনো পেমেন্ট হিস্টরি নেই।
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="ps-4">তারিখ ও সময়</th>
                                                <th>ইনভয়েস</th>
                                                <th>পদ্ধতি</th>
                                                <th>TrxID</th>
                                                <th class="text-end">পরিমাণ</th>
                                                <th class="text-center">স্ট্যাটাস</th>
                                                <th>নোট</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($paymentHistory as $pay)
                                                <tr>
                                                    <td class="ps-4 small">{{ $pay->created_at->format('d M Y, h:i A') }}</td>
                                                    <td>
                                                        @if($pay->invoice)
                                                            #{{ $pay->invoice->invoice_no ?? $pay->invoice->invoice_number ?? $pay->invoice->id }}
                                                        @else —
                                                        @endif
                                                    </td>
                                                    <td>{{ $pay->payment_method }}</td>
                                                    <td><code class="small">{{ $pay->transaction_id }}</code></td>
                                                    <td class="text-end fw-bold">৳{{ number_format($pay->amount, 0) }}</td>
                                                    <td class="text-center">
                                                        @if($pay->status == 'pending')
                                                            <span class="badge bg-warning text-dark"><i
                                                                    class="bi bi-hourglass-split me-1"></i>হোল্ড</span>
                                                        @elseif($pay->status == 'approved')
                                                            <span class="badge bg-success"><i
                                                                    class="bi bi-check me-1"></i>অনুমোদিত</span>
                                                        @else
                                                            <span class="badge bg-danger"><i class="bi bi-x me-1"></i>বাতিল</span>
                                                        @endif
                                                    </td>
                                                    <td class="small text-muted">{{ $pay->admin_note ?? '—' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Payment Modal --}}
    <div class="modal fade" id="paymentModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form action="{{ route('portal.payment.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="invoice_id" id="modal_invoice_id">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title"><i class="bi bi-credit-card me-2"></i>পেমেন্ট জমা দিন</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">পেমেন্ট পদ্ধতি <span class="text-danger">*</span></label>
                            <select name="payment_method" id="payment_method_select" class="form-select" required
                                onchange="showMethodInfo(this)">
                                <option value="">-- নির্বাচন করুন --</option>
                                @foreach($paymentMethods as $method)
                                    <option value="{{ $method->method_name }}" data-account="{{ $method->account_number }}"
                                        data-type="{{ $method->account_type }}" data-instruction="{{ $method->instruction }}">
                                        {{ $method->method_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div id="account_info_box" class="alert alert-info d-none mb-3">
                            <div class="d-flex align-items-center gap-3">
                                <i class="bi bi-phone-fill fs-3 text-info"></i>
                                <div>
                                    <div class="fw-bold" id="info_type"></div>
                                    <div class="fs-5 fw-bold" id="info_account"></div>
                                    <small class="text-muted" id="info_instruction"></small>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">পরিমাণ (৳)</label>
                            <input type="number" name="amount" id="modal_amount"
                                class="form-control fw-bold fs-5 text-danger" step="0.01" min="1" required>
                            <small class="text-muted">সম্পূর্ণ বা আংশিক পরিমাণ দিতে পারবেন।</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">ট্রানজেকশন আইডি <span class="text-danger">*</span></label>
                            <input type="text" name="transaction_id" class="form-control" placeholder="যেমন: 8N7X3A0K"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">স্ক্রিনশট (ঐচ্ছিক)</label>
                            <input type="file" name="proof_image" class="form-control" accept="image/*">
                        </div>
                        <div class="alert alert-warning py-2 small mb-0">
                            <i class="bi bi-clock-history me-1"></i>অনুমোদনের পর ইনভয়েস আপডেট হবে।
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">বাতিল</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-send-fill me-1"></i>জমা দিন</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function openPayModal(invoiceId, dueAmount) {
            document.getElementById('modal_invoice_id').value = invoiceId;
            document.getElementById('modal_amount').value = parseFloat(dueAmount).toFixed(2);
            document.getElementById('payment_method_select').value = '';
            document.getElementById('account_info_box').classList.add('d-none');
            new bootstrap.Modal(document.getElementById('paymentModal')).show();
        }
        function showMethodInfo(select) {
            const option = select.options[select.selectedIndex];
            const account = option.dataset.account;
            if (account) {
                document.getElementById('info_type').textContent = option.dataset.type || select.value;
                document.getElementById('info_account').textContent = account;
                document.getElementById('info_instruction').textContent = option.dataset.instruction || '';
                document.getElementById('account_info_box').classList.remove('d-none');
            } else {
                document.getElementById('account_info_box').classList.add('d-none');
            }
        }
        // Auto switch to history tab if URL has #history
        if (window.location.hash === '#history') {
            document.querySelector('[href="#history-tab"]').click();
        }
    </script>
@endpush