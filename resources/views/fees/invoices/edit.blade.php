@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">ইনভয়েস সংশোধন করুন (#{{ $invoice->invoice_number }})</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-secondary">
                        <strong>ছাত্র:</strong> {{ $invoice->student->name }} | 
                        <strong>মাস:</strong> {{ $invoice->month }} {{ $invoice->year }} |
                        <strong>মোট বিল:</strong> {{ $invoice->total_amount }} টাকা
                    </div>

                    <form action="{{ route('admin.invoices.update', $invoice->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">জমা দেওয়া টাকা (Paid Amount)</label>
                            <input type="number" name="paid_amount" class="form-control" value="{{ $invoice->paid_amount }}" step="0.01" required>
                            <small class="text-muted">আগের ভুল এন্ট্রি মুছে সঠিক টাকার পরিমাণ লিখুন।</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">স্ট্যাটাস</label>
                            <select name="status" class="form-select">
                                <option value="paid" {{ $invoice->status == 'paid' ? 'selected' : '' }}>পরিশোধিত (Paid)</option>
                                <option value="partially_paid" {{ $invoice->status == 'partially_paid' ? 'selected' : '' }}>আংশিক (Partial)</option>
                                <option value="unpaid" {{ $invoice->status == 'unpaid' ? 'selected' : '' }}>বকেয়া (Unpaid)</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ url()->previous() }}" class="btn btn-secondary">বাতিল</a>
                            <button type="submit" class="btn btn-primary">আপডেট করুন</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection