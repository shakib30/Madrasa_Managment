@extends('layouts.admin')

@section('title', 'আর্থিক রিপোর্ট')

@section('content')
    <div class="container-fluid p-0">
        <div class="row mb-4">
            <div class="col-8">
                <h2 class="fw-bold text-dark">আর্থিক রিপোর্ট (Financial Report)</h2>
                <p class="text-muted">নির্দিষ্ট সময়ের মধ্যে আয় এবং ব্যয়ের হিসাব</p>
            </div>
            <div class="col-4 text-end">
                <form action="{{ route('admin.reports.finance') }}" method="GET" class="d-flex gap-2 justify-content-end">
                    <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
                    <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
                    <button type="submit" class="btn btn-primary">Filter</button>
                </form>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-success text-white shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title fw-normal">মোট আয় (Total Income)</h5>
                        <h2 class="fw-bold">{{ number_format($grandTotalIncome, 2) }} ৳</h2>
                        <small>ফি + ডোনেশন + অন্যান্য</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-danger text-white shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title fw-normal">মোট ব্যয় (Total Expense)</h5>
                        <h2 class="fw-bold">{{ number_format($totalExpense, 2) }} ৳</h2>
                        <small>বেতন + বিল + কেনাকাটা</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card {{ $netProfit >= 0 ? 'bg-primary' : 'bg-warning' }} text-white shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title fw-normal">নিট লাভ/ক্ষতি (Net Profit)</h5>
                        <h2 class="fw-bold">{{ number_format($netProfit, 2) }} ৳</h2>
                        <small>{{ $netProfit >= 0 ? 'লাভ (Profit)' : 'ক্ষতি (Loss)' }}</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title fw-normal">বৃত্তিতে ছাড় (Scholarship)</h5>
                        <h2 class="fw-bold">{{ number_format($scholarshipGiven, 2) }} ৳</h2>
                        <small>মওকুফ করা হয়েছে</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Income Breakdown -->
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-light fw-bold text-success">
                        <i class="bi bi-arrow-down-circle me-1"></i> আয়ের বিবরণ (Income Breakdown)
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            @foreach($incomeByCategory as $cat => $amount)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    {{ ucfirst($cat) }}
                                    <span class="badge bg-success rounded-pill">{{ number_format($amount, 2) }} ৳</span>
                                </li>
                            @endforeach
                        </ul>
                        @if(count($incomeByCategory) == 0)
                            <div class="text-center text-muted mt-3">কোনো আয়ের তথ্য পাওয়া যায়নি</div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Expense Breakdown -->
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-light fw-bold text-danger">
                        <i class="bi bi-arrow-up-circle me-1"></i> ব্যয়ের বিবরণ (Expense Breakdown)
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            @foreach($expenseByCategory as $cat => $amount)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    {{ $cat }}
                                    <span class="badge bg-danger rounded-pill">{{ number_format($amount, 2) }} ৳</span>
                                </li>
                            @endforeach
                        </ul>
                        @if(count($expenseByCategory) == 0)
                            <div class="text-center text-muted mt-3">কোনো ব্যয়ের তথ্য পাওয়া যায়নি</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 text-end">
                <button onclick="window.print()" class="btn btn-outline-dark"><i class="bi bi-printer"></i> প্রিন্ট
                    রিপোর্ট</button>
            </div>
        </div>
    </div>
@endsection