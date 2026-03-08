@extends('layouts.admin')
@section('title', 'গার্ডিয়ান তথ্য এডিট')
@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0"><i class="bi bi-pencil-square"></i> গার্ডিয়ান তথ্য হালনাগাদ</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.guardians.update', $guardian->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label">নাম *</label>
                                <input type="text" name="name" class="form-control"
                                    value="{{ old('name', $guardian->name) }}" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">ফোন *</label>
                                    <input type="text" name="phone" class="form-control"
                                        value="{{ old('phone', $guardian->phone) }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">সম্পর্ক</label>
                                    <select name="relation" class="form-select">
                                        <option value="father" {{ $guardian->relation == 'father' ? 'selected' : '' }}>পিতা
                                        </option>
                                        <option value="mother" {{ $guardian->relation == 'mother' ? 'selected' : '' }}>মাতা
                                        </option>
                                        <option value="guardian" {{ $guardian->relation == 'guardian' ? 'selected' : '' }}>
                                            অভিভাবক</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">ইমেইল</label>
                                <input type="email" name="email" class="form-control"
                                    value="{{ old('email', $guardian->email) }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">পেশা</label>
                                <input type="text" name="occupation" class="form-control"
                                    value="{{ old('occupation', $guardian->occupation) }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">ঠিকানা</label>
                                <textarea name="address" class="form-control"
                                    rows="2">{{ old('address', $guardian->address) }}</textarea>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('admin.guardians.index') }}" class="btn btn-secondary">ফিরে যান</a>
                                <button type="submit" class="btn btn-primary px-4">আপডেট করুন</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection