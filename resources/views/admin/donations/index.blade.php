@extends('layouts.admin')
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4><i class="bi bi-heart-fill text-danger"></i> Donation / Zakat Management</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDonationModal">
                <i class="bi bi-plus-circle"></i> New Donation
            </button>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('info'))
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                {{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->has('receipt_settings'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ $errors->first('receipt_settings') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <form action="{{ route('admin.donations.receipt-settings') }}" method="POST"
                    class="d-flex flex-wrap align-items-center gap-4">
                    @csrf
                    <div class="fw-semibold">Receipt Delivery Control</div>
                    <div class="form-check form-switch m-0">
                        <input class="form-check-input" type="checkbox" name="donation_receipt_whatsapp_enabled" value="1"
                            id="receiptWa" @checked($receiptWhatsappEnabled)>
                        <label class="form-check-label" for="receiptWa">WhatsApp</label>
                    </div>
                    <div class="form-check form-switch m-0">
                        <input class="form-check-input" type="checkbox" name="donation_receipt_email_enabled" value="1"
                            id="receiptEmail" @checked($receiptEmailEnabled)>
                        <label class="form-check-label" for="receiptEmail">Email</label>
                    </div>
                    <div class="form-check form-switch m-0">
                        <input class="form-check-input" type="checkbox" name="donation_receipt_sms_enabled" value="1"
                            id="receiptSms" @checked($receiptSmsEnabled)>
                        <label class="form-check-label" for="receiptSms">SMS</label>
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary">Save Settings</button>
                </form>
            </div>
        </div>

        <!-- Advanced Filter -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body bg-light rounded">
                <form action="{{ route('admin.donations.index') }}" method="GET">
                    <div class="row g-3">
                        <div class="col-md-2">
                            <label class="form-label text-muted small fw-bold mb-1">Search Donor/Receipt</label>
                            <input type="text" name="search" class="form-control" placeholder="Search..."
                                value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label text-muted small fw-bold mb-1">Per Page</label>
                            <select name="per_page" class="form-select" onchange="this.form.submit()">
                                <option value="10" @selected(request('per_page', 10) == 10)>10 Rows</option>
                                <option value="20" @selected(request('per_page') == 20)>20 Rows</option>
                                <option value="50" @selected(request('per_page') == 50)>50 Rows</option>
                                <option value="100" @selected(request('per_page') == 100)>100 Rows</option>
                                <option value="1000" @selected(request('per_page') == 1000)>1000 Rows</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label text-muted small fw-bold mb-1">Category</label>
                            <select name="category" class="form-select">
                                <option value="">All Categories</option>
                                @foreach($fundSources as $source)
                                    <option value="{{ $source->name }}" @selected(request('category') == $source->name)>
                                        {{ $source->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label text-muted small fw-bold mb-1">Status</label>
                            <select name="status" class="form-select">
                                <option value="">All Statuses</option>
                                <option value="approved" @selected(request('status') === 'approved')>Approved</option>
                                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                                <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-muted small fw-bold mb-1">Date Range</label>
                            <div class="input-group">
                                <input type="date" name="start_date" class="form-control"
                                    value="{{ request('start_date') }}">
                                <span class="input-group-text bg-white border-start-0 border-end-0 text-muted">to</span>
                                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                            </div>
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100 me-2"><i class="bi bi-funnel"></i></button>
                            <a href="{{ route('admin.donations.index') }}" class="btn btn-outline-secondary w-100"
                                title="Clear Filters"><i class="bi bi-x-circle"></i></a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-12">
                <div class="card bg-primary text-white border-0 shadow-sm mb-3">
                    <div class="card-body text-center p-4">
                        <h1 class="display-4 fw-bold">{{ number_format($grandTotal) }}</h1>
                        <p class="lead mb-0">Total Approved Donations</p>
                    </div>
                </div>
            </div>

            @foreach($fundStats as $stat)
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title text-primary fw-bold mb-3">{{ $stat->name }}</h5>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted small">Collected:</span>
                                <span class="fw-bold">{{ number_format($stat->collected) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted small">Allocated:</span>
                                <span class="text-danger fw-bold">- {{ number_format($stat->allocated) }}</span>
                            </div>
                            <hr class="my-2">
                            <div class="d-flex justify-content-between">
                                <span class="text-muted small">Balance:</span>
                                <span class="fw-bold {{ $stat->balance >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ number_format($stat->balance) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Donation List</h6>
                <div id="bulkActions" style="display: none;">
                    <button type="button" class="btn btn-sm btn-success me-2"
                        onclick="submitBulkAction('{{ route('admin.donations.bulkApprove') }}')">
                        <i class="bi bi-check-circle"></i> Approve Selected
                    </button>
                    <button type="button" class="btn btn-sm btn-danger" onclick="openBulkRejectModal()">
                        <i class="bi bi-x-circle"></i> Reject Selected
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <form id="bulkActionForm" method="POST">
                    @csrf
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 40px;">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="selectAllCheckbox"
                                            onchange="toggleAllCheckboxes(this)">
                                    </div>
                                </th>
                                <th>Receipt</th>
                                <th>Donor</th>
                                <th>Payment & Txn</th>
                                <th>Category</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($donations as $d)
                                <tr>
                                    <td>
                                        @if($d->status === 'pending')
                                            <div class="form-check">
                                                <input class="form-check-input donation-checkbox" type="checkbox"
                                                    name="donation_ids[]" value="{{ $d->id }}" onchange="toggleBulkActions()">
                                            </div>
                                        @endif
                                    </td>
                                    <td><span class="badge bg-secondary">{{ $d->receipt_no }}</span><br><small
                                            class="text-muted">{{ optional($d->date)->format('d M, Y') }}</small></td>
                                    <td>{{ $d->donor_name }}<br><small class="text-muted">{{ $d->donor_phone }}</small></td>
                                    <td>
                                        <span class="badge bg-light text-dark border">{{ $d->payment_method ?? 'Cash' }}</span>
                                        @if($d->payment_number)
                                            <br><small class="text-secondary">A/C: {{ $d->payment_number }}</small>
                                        @endif
                                        @if($d->transaction_id)
                                            <br><small class="text-primary fw-bold">Txn: {{ $d->transaction_id }}</small>
                                        @endif
                                    </td>
                                    <td><span class="badge bg-info">{{ $d->category }}</span></td>
                                    <td class="fw-bold text-success">{{ number_format($d->amount) }}</td>
                                    <td>
                                        @if($d->status === 'approved')
                                            <span class="badge bg-success">Approved</span>
                                        @elseif($d->status === 'rejected')
                                            <span class="badge bg-danger">Rejected</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group shadow-sm">
                                            @if($d->status === 'pending')
                                                <form action="{{ route('admin.donations.approve', $d->id) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success"
                                                        title="Approve Verification"
                                                        onclick="return confirm('Verify and approve this transaction?')">
                                                        <i class="bi bi-check-circle"></i>
                                                    </button>
                                                </form>
                                                <button type="button" class="btn btn-sm btn-warning ms-1" title="Reject Transaction"
                                                    onclick="openSingleRejectModal({{ $d->id }}, '{{ route('admin.donations.reject', $d->id) }}')">
                                                    <i class="bi bi-x-circle"></i>
                                                </button>
                                            @endif

                                            @if($d->status === 'approved')
                                                <a href="{{ route('admin.donations.receipt', $d->id) }}"
                                                    class="btn btn-sm btn-outline-primary" target="_blank" title="Print Receipt">
                                                    <i class="bi bi-printer"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">No donations found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </form>
            </div>

            @if($donations->hasPages())
                <div class="card-footer">{{ $donations->appends(request()->except('page'))->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>

    <div class="modal fade" id="addDonationModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admin.donations.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">New Donation</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Donor Name *</label>
                            <input type="text" name="donor_name" class="form-control" required>
                        </div>

                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" name="donor_phone" class="form-control">
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label">Category *</label>
                                <select name="category" class="form-select" required>
                                    @foreach($fundSources as $source)
                                        <option value="{{ $source->name }}">
                                            {{ $source->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label">Amount *</label>
                                <input type="number" name="amount" class="form-control" min="1" required>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label">Date *</label>
                                <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-4 mb-3">
                                <label class="form-label">Payment Method</label>
                                <select name="payment_method" id="adminPaymentMethod" class="form-select">
                                    <option value="">Cash</option>
                                    @foreach($paymentMethods as $pm)
                                        <option value="{{ $pm->method_name }}">{{ $pm->method_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-4 mb-3">
                                <label class="form-label" id="adminPaymentNumberLabel">Sender Number</label>
                                <input type="text" name="payment_number" class="form-control" placeholder="">
                            </div>
                            <div class="col-4 mb-3">
                                <label class="form-label">Transaction ID</label>
                                <input type="text" name="transaction_id" class="form-control">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <input type="text" name="donor_address" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Note</label>
                            <textarea name="note" class="form-control" rows="2"></textarea>
                        </div>

                        <div class="row mb-3">
                            <div class="col-12">
                                <label class="form-label fw-bold">Receipt Send Options</label>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="send_whatsapp" value="1"
                                        id="checkWhatsapp" @checked($receiptWhatsappEnabled)
                                        @disabled(!$receiptWhatsappEnabled)>
                                    <label class="form-check-label" for="checkWhatsapp"><i
                                            class="bi bi-whatsapp text-success"></i> WhatsApp</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="send_sms" value="1" id="checkSms"
                                        @checked($receiptSmsEnabled) @disabled(!$receiptSmsEnabled)>
                                    <label class="form-check-label" for="checkSms"><i class="bi bi-chat-text text-info"></i>
                                        SMS</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="send_email" value="1"
                                        id="checkEmail" @checked($receiptEmailEnabled) @disabled(!$receiptEmailEnabled)>
                                    <label class="form-check-label" for="checkEmail"><i
                                            class="bi bi-envelope text-primary"></i> Email</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3" id="emailField">
                            <label class="form-label">Email</label>
                            <input type="email" name="donor_email" class="form-control" placeholder="example@mail.com">
                        </div>

                        <script>
                            const checkEmail = document.getElementById('checkEmail');
                            const emailField = document.getElementById('emailField');
                            const toggleEmailField = () => {
                                emailField.style.display = (checkEmail.checked && !checkEmail.disabled) ? 'block' : 'none';
                            };
                            checkEmail.addEventListener('change', toggleEmailField);
                            toggleEmailField();

                            const adminPaymentMethod = document.getElementById('adminPaymentMethod');
                            const adminPaymentNumberLabel = document.getElementById('adminPaymentNumberLabel');
                            adminPaymentMethod.addEventListener('change', function () {
                                const method = this.value.toLowerCase();
                                if (method.includes('bkash')) {
                                    adminPaymentNumberLabel.innerText = 'bKash Sender Number';
                                } else if (method.includes('nagad')) {
                                    adminPaymentNumberLabel.innerText = 'Nagad Sender Number';
                                } else if (method.includes('rocket')) {
                                    adminPaymentNumberLabel.innerText = 'Rocket Sender Number';
                                } else if (method.includes('bank')) {
                                    adminPaymentNumberLabel.innerText = 'Bank Account Number';
                                } else {
                                    adminPaymentNumberLabel.innerText = 'Sender Number';
                                }
                            });
                        </script>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success"><i class="bi bi-check2"></i> Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Rejection Modal -->
    <div class="modal fade" id="rejectDonationModal" tabindex="-1">
        <div class="modal-dialog">
            <form id="rejectDonationForm" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">Reject Donation</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted mb-3">Please provide a reason for rejecting this donation. This note will be
                            sent to the donor.</p>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Rejection Note (Optional)</label>
                            <textarea name="rejection_note" class="form-control" rows="3"
                                placeholder="e.g. Transaction could not be verified..."></textarea>
                        </div>
                        <div id="bulkRejectInputs"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger"><i class="bi bi-x-circle"></i> Confirm
                            Rejection</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleAllCheckboxes(source) {
            const checkboxes = document.querySelectorAll('.donation-checkbox');
            checkboxes.forEach(cb => cb.checked = source.checked);
            toggleBulkActions();
        }

        function toggleBulkActions() {
            const checkedBoxes = document.querySelectorAll('.donation-checkbox:checked');
            const bulkActions = document.getElementById('bulkActions');
            bulkActions.style.display = checkedBoxes.length > 0 ? 'block' : 'none';
        }

        function submitBulkAction(actionUrl) {
            if (confirm('Are you sure you want to approve the selected donations?')) {
                const form = document.getElementById('bulkActionForm');
                form.action = actionUrl;
                form.submit();
            }
        }

        function openBulkRejectModal() {
            const form = document.getElementById('rejectDonationForm');
            form.action = '{{ route('admin.donations.bulkReject') }}';

            const bulkRejectInputs = document.getElementById('bulkRejectInputs');
            bulkRejectInputs.innerHTML = ''; // Clear previous

            const checkedBoxes = document.querySelectorAll('.donation-checkbox:checked');
            checkedBoxes.forEach(cb => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'donation_ids[]';
                input.value = cb.value;
                bulkRejectInputs.appendChild(input);
            });

            new bootstrap.Modal(document.getElementById('rejectDonationModal')).show();
        }

        function openSingleRejectModal(id, actionUrl) {
            const form = document.getElementById('rejectDonationForm');
            form.action = actionUrl;
            document.getElementById('bulkRejectInputs').innerHTML = ''; // Clear bulk inputs
            new bootstrap.Modal(document.getElementById('rejectDonationModal')).show();
        }
    </script>
@endsection