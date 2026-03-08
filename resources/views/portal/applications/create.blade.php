@extends('portal.layout')

@section('title', 'নতুন আবেদন')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">আবেদন ফরম</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('portal.applications.store') }}" method="POST">
                        @csrf
                        <!-- Guardian Info Section -->
                        <h6 class="fw-bold text-primary mb-3 border-bottom pb-2">অভিভাবকের তথ্য</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label required">অভিভাবকের নাম <span class="text-danger">*</span></label>
                                <input type="text" name="guardian_name" class="form-control"
                                    value="{{ Auth::guard('student')->user()->guardian->name ?? '' }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required">অভিভাবকের ফোন নম্বর <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="guardian_phone" class="form-control"
                                    value="{{ Auth::guard('student')->user()->guardian->phone ?? '' }}" required
                                    placeholder="017xxxxxxxx">
                                <div class="form-text text-muted">এই নম্বরে যোগাযোগ করা হবে।</div>
                            </div>
                        </div>

                        <h6 class="fw-bold text-primary mb-3 border-bottom pb-2">আবেদনের তথ্য</h6>
                        <div class="mb-3">
                            <label class="form-label">আবেদনের ধরন</label>
                            <select name="type" class="form-select" required>
                                <option value="leave">ছুটির আবেদন (Leave)</option>
                                <option value="tc">ট্রান্সফার সার্টিফিকেট (TC)</option>
                                <option value="certificate">প্রশংসাপত্র/অন্যান্য সার্টিফিকেট</option>
                            </select>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">শুরুর তারিখ (ছুটির জন্য)</label>
                                <input type="date" name="start_date" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">শেষ তারিখ (ছুটির জন্য)</label>
                                <input type="date" name="end_date" class="form-control">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">বিষয়</label>
                            <input type="text" name="subject" class="form-control"
                                placeholder="যেমন: অসুস্থতার জন্য ছুটি..." required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">বিস্তারিত বিবরণ</label>
                            <textarea name="description" class="form-control" rows="5"
                                placeholder="আপনার আবেদনের বিস্তারিত লিখুন..." required></textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('portal.applications.index') }}" class="btn btn-secondary">ফিরে যান</a>
                            <button type="submit" class="btn btn-primary">আবেদন জমা দিন</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection