@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="bi bi-plus-circle"></i> নতুন আইটেম যোগ করুন</h3>
        <a href="{{ route('admin.inventory.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> ফিরে যান
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.inventory.store') }}" method="POST">
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">ক্যাটাগরি *</label>
                                <select name="category_id" class="form-select" required>
                                    <option value="">নির্বাচন করুন</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">আইটেমের নাম *</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label">বিবরণ</label>
                                <textarea name="description" class="form-control" rows="3"></textarea>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">পরিমাণ *</label>
                                <input type="number" name="quantity" class="form-control" min="0" value="0" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">ইউনিট *</label>
                                <select name="unit" class="form-select" required>
                                    <option value="pcs">পিস (pcs)</option>
                                    <option value="kg">কেজি (kg)</option>
                                    <option value="liter">লিটার (liter)</option>
                                    <option value="box">বক্স (box)</option>
                                    <option value="set">সেট (set)</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">অবস্থা *</label>
                                <select name="condition" class="form-select" required>
                                    <option value="new">নতুন</option>
                                    <option value="good" selected>ভালো</option>
                                    <option value="fair">মোটামুটি</option>
                                    <option value="poor">খারাপ</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">ক্রয়ের তারিখ</label>
                                <input type="date" name="purchase_date" class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">ক্রয় মূল্য (৳)</label>
                                <input type="number" name="purchase_price" class="form-control" min="0" step="0.01">
                            </div>

                            <div class="col-12">
                                <label class="form-label">লোকেশন</label>
                                <input type="text" name="location" class="form-control" placeholder="যেমন: স্টোর রুম, অফিস">
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-save"></i> সেভ করুন
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
