@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0 text-primary fw-bold"><i class="bi bi-piggy-bank me-2"></i> বৃত্তি তহবিল ব্যবস্থাপনা</h4>
                <p class="text-muted small mb-0">তহবিল তৈরি এবং ব্যালেন্স পরিচালনা করুন</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.scholarships.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> ফিরে যান
                </a>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createFundModal">
                    <i class="bi bi-plus-circle me-1"></i> নতুন তহবিল
                </button>
            </div>
        </div>

        <!-- Statistics Dashboard -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card bg-primary text-white border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title">মোট তহবিল</h6>
                        <h2 class="mb-0">{{ $totalFunds }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title">মোট ব্যালেন্স</h6>
                        <h2 class="mb-0">৳{{ number_format($totalBalance) }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-info text-dark border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title">সক্রিয় তহবিল</h6>
                        <h2 class="mb-0">{{ $activeFunds }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Options -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-3">
                <form action="{{ route('admin.scholarship-funds.index') }}" method="GET" class="row g-2 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label small text-muted">খুঁজুন (নাম)</label>
                        <input type="text" name="search" class="form-control" placeholder="তহবিলের নাম..."
                            value="{{ request('search') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-muted">স্ট্যাটাস</label>
                        <select name="status" class="form-select">
                            <option value="">সকল</option>
                            <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>সক্রিয়</option>
                            <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>নিষ্ক্রিয়</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel"></i> ফিল্টার</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="row g-4">
            @foreach($funds as $fund)
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100 border-0 shadow-sm hover-shadow transition">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="fw-bold mb-1">{{ $fund->name }}</h5>
                                    <span class="badge {{ $fund->status ? 'bg-success' : 'bg-danger' }}">
                                        {{ $fund->status ? 'সক্রিয়' : 'নিষ্ক্রিয়' }}
                                    </span>
                                </div>
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm rounded-circle" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                                        <li>
                                            <button class="dropdown-item" onclick="editFund({{ json_encode($fund) }})">
                                                <i class="bi bi-pencil me-2 text-warning"></i> সম্পাদনা
                                            </button>
                                        </li>
                                        <li>
                                            <button class="dropdown-item"
                                                onclick="openAddMoneyModal({{ $fund->id }}, '{{ $fund->name }}')">
                                                <i class="bi bi-plus-circle me-2 text-success"></i> টাকা জমা দিন
                                            </button>
                                        </li>
                                        <li>
                                            <form action="{{ route('admin.scholarship-funds.destroy', $fund->id) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger"
                                                    onclick="return confirm('আপনি কি নিশ্চিত?')">
                                                    <i class="bi bi-trash me-2"></i> মুছে ফেলুন
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <p class="text-muted small mb-3">{{ Str::limit($fund->description, 80) }}</p>

                            <div class="p-3 bg-light rounded-3 mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted small">বর্তমান ব্যালেন্স:</span>
                                    <span class="fw-bold text-success">৳{{ number_format($fund->current_balance, 2) }}</span>
                                </div>
                                @if($fund->target_amount)
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted small">লক্ষ্যমাত্রা:</span>
                                        <span class="fw-bold text-primary">৳{{ number_format($fund->target_amount, 2) }}</span>
                                    </div>
                                    <div class="progress" style="height: 6px;">
                                        @php
                                            $percent = ($fund->current_balance / $fund->target_amount) * 100;
                                        @endphp
                                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $percent }}%">
                                        </div>
                                    </div>
                                    <small class="text-muted mt-1 d-block text-end">{{ round($percent) }}% অর্জিত</small>
                                @endif
                            </div>
                        </div>
                        <div class="card-footer bg-white border-0 pt-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <button class="btn btn-sm btn-success rounded-pill px-3"
                                    onclick="openAddMoneyModal({{ $fund->id }}, '{{ $fund->name }}')">
                                    <i class="bi bi-plus-lg me-1"></i> জমা দিন
                                </button>
                                <a href="{{ route('admin.scholarship-funds.show', $fund->id) }}"
                                    class="btn btn-outline-primary btn-sm rounded-pill px-3">বিস্তারিত</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Create Modal -->
    <div class="modal fade" id="createFundModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admin.scholarship-funds.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-bold">নতুন তহবিল তৈরি</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">তহবিলের নাম <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required placeholder="যেমন: যাকাত ফান্ড">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">বিবরণ</label>
                            <textarea name="description" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">বর্তমান ব্যালেন্স <span class="text-danger">*</span></label>
                            <input type="number" name="current_balance" class="form-control" step="0.01" required value="0">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">লক্ষ্যমাত্রা (যদি থাকে)</label>
                            <input type="number" name="target_amount" class="form-control" step="0.01">
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="status" value="1" checked>
                            <label class="form-check-label">সক্রিয়</label>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">বন্ধ করুন</button>
                        <button type="submit" class="btn btn-primary">তৈরি করুন</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editFundModal" tabindex="-1">
        <div class="modal-dialog">
            <form id="editFundForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-bold">তহবিল সম্পাদনা</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">তহবিলের নাম <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="edit_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">বিবরণ</label>
                            <textarea name="description" id="edit_description" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">বর্তমান ব্যালেন্স <span class="text-danger">*</span></label>
                            <input type="number" name="current_balance" id="edit_balance" class="form-control" step="0.01"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">লক্ষ্যমাত্রা</label>
                            <input type="number" name="target_amount" id="edit_target" class="form-control" step="0.01">
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="status" id="edit_status" value="1">
                            <label class="form-check-label">সক্রিয়</label>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">বন্ধ করুন</button>
                        <button type="submit" class="btn btn-primary">আপডেট করুন</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function editFund(fund) {
            document.getElementById('editFundForm').action = `/admin/scholarship-funds/${fund.id}`;
            document.getElementById('edit_name').value = fund.name;
            document.getElementById('edit_description').value = fund.description;
            document.getElementById('edit_balance').value = fund.current_balance;
            document.getElementById('edit_target').value = fund.target_amount;
            document.getElementById('edit_status').checked = fund.status;

            new bootstrap.Modal(document.getElementById('editFundModal')).show();
        }

        function openAddMoneyModal(id, name) {
            document.getElementById('addMoneyForm').action = `/admin/scholarship-funds/${id}/add-money`;
            document.getElementById('fundNameDisplay').innerText = name;
            // Reset fields
            document.getElementById('sourceSelect').value = '';
            document.getElementById('balanceDisplay').innerText = 'ব্যালেন্স চেক করতে উৎস নির্বাচন করুন';
            document.getElementById('balanceDisplay').className = 'text-muted small';

            new bootstrap.Modal(document.getElementById('addMoneyModal')).show();
        }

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

    <!-- Add Money Modal -->
    <div class="modal fade" id="addMoneyModal" tabindex="-1">
        <div class="modal-dialog">
            <form id="addMoneyForm" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-bold">তহবিলে অর্থ জমা দিন: <span id="fundNameDisplay"
                                class="text-primary"></span></h5>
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
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">বন্ধ করুন</button>
                        <button type="submit" class="btn btn-success">জমা দিন</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <style>
        .hover-shadow:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08) !important;
        }

        .transition {
            transition: all 0.3s ease;
        }
    </style>
@endsection