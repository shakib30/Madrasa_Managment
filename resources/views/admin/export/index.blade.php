@extends('layouts.admin')
@section('content')
    <div class="container-fluid">
        <h4 class="mb-4"><i class="bi bi-download text-primary"></i> ডেটা এক্সপোর্ট</h4>

        <div class="row g-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body">
                        <i class="bi bi-people-fill text-primary fs-1"></i>
                        <h5 class="mt-3">ছাত্র তালিকা</h5>
                        <p class="text-muted small">সকল ছাত্রের তথ্য CSV</p>
                        <a href="{{ route('admin.export.students') }}" class="btn btn-primary w-100"><i
                                class="bi bi-download"></i> ডাউনলোড</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body">
                        <i class="bi bi-person-badge text-success fs-1"></i>
                        <h5 class="mt-3">স্টাফ তালিকা</h5>
                        <p class="text-muted small">সকল কর্মচারীর তথ্য CSV</p>
                        <a href="{{ route('admin.export.staff') }}" class="btn btn-success w-100"><i
                                class="bi bi-download"></i> ডাউনলোড</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body">
                        <i class="bi bi-cash-coin text-warning fs-1"></i>
                        <h5 class="mt-3">ফি কালেকশন</h5>
                        <p class="text-muted small">ইনভয়েস রিপোর্ট CSV</p>
                        <form action="{{ route('admin.export.fee-collection') }}" method="GET">
                            <div class="row g-1 mb-2">
                                <div class="col-6"><input type="date" name="from" class="form-control form-control-sm"
                                        placeholder="From"></div>
                                <div class="col-6"><input type="date" name="to" class="form-control form-control-sm"
                                        placeholder="To"></div>
                            </div>
                            <button class="btn btn-warning w-100"><i class="bi bi-download"></i> ডাউনলোড</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body">
                        <i class="bi bi-calendar-check text-info fs-1"></i>
                        <h5 class="mt-3">হাজিরা রিপোর্ট</h5>
                        <p class="text-muted small">দিনভিত্তিক হাজিরা CSV</p>
                        <form action="{{ route('admin.export.attendance') }}" method="GET">
                            <div class="mb-2"><input type="date" name="date" class="form-control form-control-sm"
                                    value="{{ date('Y-m-d') }}"></div>
                            <button class="btn btn-info w-100 text-white"><i class="bi bi-download"></i> ডাউনলোড</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection