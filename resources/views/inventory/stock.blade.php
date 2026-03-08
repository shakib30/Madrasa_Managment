@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="bi bi-arrow-left-right"></i> স্টক ইন/আউট</h3>
        <a href="{{ route('admin.inventory.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> ফিরে যান
        </a>
    </div>

    <div class="row">
        {{-- Stock In --}}
        <div class="col-md-6">
            <div class="card border-success">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-plus-circle"></i> স্টক ইন (যোগ করুন)</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.inventory.stock.in') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">আইটেম নির্বাচন করুন *</label>
                            <select name="item_id" class="form-select select2" required>
                                <option value="">নির্বাচন করুন</option>
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}">
                                        {{ $item->name }} ({{ $item->category->name }}) - বর্তমান: {{ $item->quantity }} {{ $item->unit }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">পরিমাণ *</label>
                            <input type="number" name="quantity" class="form-control" min="1" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">তারিখ *</label>
                            <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">মন্তব্য</label>
                            <textarea name="remarks" class="form-control" rows="2"></textarea>
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-plus-circle"></i> স্টক যোগ করুন
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Stock Out --}}
        <div class="col-md-6">
            <div class="card border-danger">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="bi bi-dash-circle"></i> স্টক আউট (বাদ দিন)</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.inventory.stock.out') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">আইটেম নির্বাচন করুন *</label>
                            <select name="item_id" class="form-select select2" required>
                                <option value="">নির্বাচন করুন</option>
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}">
                                        {{ $item->name }} ({{ $item->category->name }}) - বর্তমান: {{ $item->quantity }} {{ $item->unit }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">পরিমাণ *</label>
                            <input type="number" name="quantity" class="form-control" min="1" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">তারিখ *</label>
                            <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">মন্তব্য</label>
                            <textarea name="remarks" class="form-control" rows="2"></textarea>
                        </div>

                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-dash-circle"></i> স্টক বাদ দিন
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('.select2').select2({
            theme: 'bootstrap-5',
            width: '100%'
        });
    });
</script>
@endpush
@endsection
