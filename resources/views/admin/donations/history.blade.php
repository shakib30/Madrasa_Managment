@extends('layouts.admin')
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4><i class="bi bi-clock-history text-secondary"></i> Payment History (Donation / Zakat)</h4>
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



        <!-- Advanced Filter -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body bg-light rounded">
                <form action="{{ route('admin.donations.history') }}" method="GET">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label text-muted small fw-bold mb-1">Search Donor/Receipt</label>
                            <input type="text" name="search" class="form-control" placeholder="Search..."
                                value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label text-muted small fw-bold mb-1">Category</label>
                            <select name="category" class="form-select">
                                <option value="">All Categories</option>
                                @foreach($fundSources as $source)
                                    <option value="{{ $source->name }}" @selected(request('category') == $source->name)>
                                        {{ $source->name }}</option>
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
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100 me-2"><i class="bi bi-funnel"></i></button>
                            <a href="{{ route('admin.donations.history') }}" class="btn btn-outline-secondary w-100"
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
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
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
                                <td><span class="badge bg-secondary">{{ $d->receipt_no }}</span><br><small
                                        class="text-muted">{{ optional($d->date)->format('d M, Y') }}</small></td>
                                <td>{{ $d->donor_name }}<br><small class="text-muted">{{ $d->donor_phone }}</small></td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $d->payment_method ?? 'Cash' }}</span>
                                    @if($d->transaction_id)
                                        <br><small class="text-primary fw-bold">{{ $d->transaction_id }}</small>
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
                                        @if($d->status === 'approved')
                                            <a href="{{ route('admin.donations.receipt', $d->id) }}"
                                                class="btn btn-sm btn-outline-primary" target="_blank" title="Print Receipt">
                                                <i class="bi bi-printer"></i>
                                            </a>
                                        @endif
                                        <form action="{{ route('admin.donations.reverse', $d->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-secondary"
                                                title="Reverse Payment / Mark as Pending"
                                                onclick="return confirm('Are you sure you want to reverse this payment and mark it as pending?')">
                                                <i class="bi bi-arrow-counterclockwise"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No donations found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($donations->hasPages())
                <div class="card-footer">{{ $donations->appends(request()->except('page'))->links() }}</div>
            @endif
        </div>
    </div>


@endsection