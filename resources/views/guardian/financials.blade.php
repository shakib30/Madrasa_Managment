@extends('layouts.guardian')
@section('title', 'আর্থিক তথ্য - গার্ডিয়ান পোর্টাল')

@section('content')
    <div class="container-fluid p-0">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
            <h4 class="fw-bold text-dark mb-0"><i class="bi bi-wallet2 text-primary me-2"></i>আর্থিক তথ্য</h4>
            <div class="d-flex gap-2">
                <form action="{{ route('guardian.financials') }}" method="GET" class="d-flex gap-2">
                    <select name="student_id" class="form-select border-primary fw-bold" onchange="this.form.submit()">
                        @foreach($students as $navStudent)
                            <option value="{{ $navStudent->id }}" {{ $selectedStudent->id == $navStudent->id ? 'selected' : '' }}>
                                {{ $navStudent->name }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>

        {{-- Summary Cards --}}
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card bg-danger text-white border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="fw-normal border-bottom border-white pb-2 mb-3">মোট বকেয়া</h5>
                        <h2 class="fw-bold mb-0">৳ {{ number_format($totalDue, 0) }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-warning text-dark border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="fw-normal border-bottom border-dark pb-2 mb-3">হোল্ডে আছে</h5>
                        @php $holdTotal = $paymentHistory->where('status', 'pending')->sum('amount'); @endphp
                        <h2 class="fw-bold mb-0">৳ {{ number_format($holdTotal, 0) }}</h2>
                        <small>অনুমোদনের অপেক্ষায়</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-primary text-white border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="fw-normal border-bottom border-white pb-2 mb-3">সর্বশেষ পেমেন্ট</h5>
                        @php $lastApproved = $paymentHistory->where('status', 'approved')->first(); @endphp
                        <h2 class="fw-bold mb-0">৳ {{ $lastApproved ? number_format($lastApproved->amount, 0) : '0' }}</h2>
                        <small
                            class="opacity-75">{{ $lastApproved ? $lastApproved->created_at->format('d M, Y') : '' }}</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Overdue Alert Banner --}}
        @if(isset($overdueInvoices) && $overdueInvoices->count() > 0)
            <div class="alert alert-danger border-danger border-2 shadow-sm mb-3" role="alert">
                <div class="d-flex align-items-start gap-3">
                    <i class="bi bi-exclamation-triangle-fill fs-3 text-danger mt-1 flex-shrink-0"></i>
                    <div>
                        <h5 class="fw-bold mb-1">⚠️ {{ $selectedStudent->name }}-এর বকেয়া বেতন!</h5>
                        <p class="mb-2">নিচের মাসের বেতন এখনো পরিশোধ হয়নি। দয়া করে পরিশোধ নিশ্চিত করুন:</p>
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
        <ul class="nav nav-tabs mb-3" id="financialTabs">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#inv-tab"><i
                        class="bi bi-receipt me-1"></i>ইনভয়েস</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#hist-tab">
                    <i class="bi bi-clock-history me-1"></i>পেমেন্ট হিস্টরি
                    @if($holdTotal > 0)
                        <span class="badge bg-warning text-dark ms-1">{{ $paymentHistory->where('status', 'pending')->count() }}
                            হোল্ড</span>
                    @endif
                </a>
            </li>
        </ul>

        <div class="tab-content">
            {{-- Invoice Tab --}}
            <div class="tab-pane fade show active" id="inv-tab">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle mb-0">
                                <thead class="bg-light text-uppercase small text-muted">
                                    <tr>
                                        <th class="ps-4 py-3">ইনভয়েস #</th>
                                        <th>মাস/বিবরণ</th>
                                        <th class="text-end">মোট</th>
                                        <th class="text-end">পরিশোধিত</th>
                                        <th class="text-end">বকেয়া</th>
                                        <th class="text-center">অবস্থা</th>
                                        <th class="text-end pe-4">অ্যাকশন</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($invoices as $invoice)
                                        @php
                                            $pendingPayments = $invoice->payments->where('status', 'pending');
                                            $pendingTotal = $pendingPayments->sum('amount');
                                            $approvedTotal = $invoice->paid_amount ?? 0;
                                            $totalAmt = $invoice->total_amount ?? $invoice->amount ?? 0;
                                            $effectiveDue = max(0, $totalAmt - $approvedTotal - $pendingTotal);
                                        @endphp
                                        <tr>
                                            <td class="ps-4 fw-medium">
                                                {{ $invoice->invoice_no ?? $invoice->invoice_number ?? $invoice->id }}
                                            </td>
                                            <td>
                                                <div>{{ $invoice->title ?? ($invoice->month . ' ' . $invoice->year) }}</div>
                                                <small class="text-muted">{{ $invoice->created_at->format('d M, Y') }}</small>
                                            </td>
                                            <td class="text-end fw-bold">৳ {{ number_format($totalAmt, 0) }}</td>
                                            <td class="text-end text-success">৳ {{ number_format($approvedTotal, 0) }}</td>
                                            <td class="text-end">
                                                <span class="text-danger fw-bold">৳
                                                    {{ number_format($totalAmt - $approvedTotal, 0) }}</span>
                                                @if($pendingTotal > 0)
                                                    <br><span class="badge bg-warning text-dark small">
                                                        <i class="bi bi-hourglass-split"></i> হোল্ড
                                                        ৳{{ number_format($pendingTotal, 0) }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if(strtolower($invoice->status) == 'paid')
                                                    <span class="badge bg-success">পরিশোধিত</span>
                                                @elseif(strtolower($invoice->status) == 'partial')
                                                    <span class="badge bg-info text-dark">আংশিক</span>
                                                @else
                                                    <span class="badge bg-danger">বকেয়া</span>
                                                @endif
                                            </td>
                                            <td class="text-end pe-4">
                                                @if(strtolower($invoice->status) != 'paid' && $effectiveDue > 0)
                                                    <button type="button" class="btn btn-sm btn-primary"
                                                        onclick="openPayModal({{ $invoice->id }}, {{ $effectiveDue }})">
                                                        <i class="bi bi-credit-card"></i>
                                                        {{ $pendingTotal > 0 ? 'বাকি পে করুন' : 'Pay Now' }}
                                                    </button>
                                                @elseif($pendingTotal > 0 && $effectiveDue <= 0)
                                                    <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split"></i>
                                                        অপেক্ষায়</span>
                                                @else
                                                    <span class="text-success"><i class="bi bi-check-circle-fill"></i></span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4 text-muted">কোনো ইনভয়েস পাওয়া যায়নি।</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- History Tab --}}
            <div class="tab-pane fade" id="hist-tab">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-0">
                        @if($paymentHistory->isEmpty())
                            <div class="text-center py-5 text-muted">
                                <i class="bi bi-inbox display-4 d-block mb-2"></i>
                                কোনো পেমেন্ট হিস্টরি নেই।
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-light text-uppercase small text-muted">
                                        <tr>
                                            <th class="ps-4 py-3">তারিখ ও সময়</th>
                                            <th>ইনভয়েস</th>
                                            <th>পদ্ধতি</th>
                                            <th>TrxID</th>
                                            <th class="text-end">পরিমাণ</th>
                                            <th class="text-center">স্ট্যাটাস</th>
                                            <th>অ্যাডমিন নোট</th>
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
                                                        <span class="badge bg-success"><i class="bi bi-check me-1"></i>অনুমোদিত</span>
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

    {{-- Payment Modal --}}
    <div class="modal fade" id="paymentModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form action="{{ route('guardian.payment.store') }}" method="POST" enctype="multipart/form-data">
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
                            <small class="text-muted">সম্পূর্ণ বা আংশিক বকেয়া পরিশোধ করতে পারবেন।</small>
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
    </script>
@endpush