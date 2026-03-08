@extends('layouts.guardian')
@section('title', 'প্রোফাইল সেটিংস - গার্ডিয়ান পোর্টাল')

@section('content')
    <div class="row justify-content-center">
        <!-- Profile Card -->
        <div class="col-md-5">
            <div class="card border-0 shadow-sm mb-4 text-center pb-4">
                <div class="card-body pt-5">
                    <div class="mb-3 position-relative d-inline-block">
                        @if($guardian->photo)
                            <img src="{{ asset($guardian->photo) }}"
                                class="rounded-circle border border-3 border-white shadow-sm" width="120" height="120"
                                style="object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto shadow-sm text-secondary"
                                style="width: 120px; height: 120px; font-size: 3rem;">
                                {{ strtoupper(substr($guardian->name, 0, 1)) }}
                            </div>
                        @endif
                        <span
                            class="position-absolute bottom-0 end-0 p-2 bg-success border border-white rounded-circle"></span>
                    </div>

                    <h4 class="fw-bold mb-1">{{ $guardian->name }}</h4>
                    <p class="text-muted mb-2">{{ $guardian->phone }}</p>
                    <div class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3">
                        অভিভাবক
                    </div>

                    <div class="d-flex justify-content-center gap-4 border-top pt-4 mx-4">
                        <div class="text-center">
                            <h5 class="fw-bold mb-0">{{ $studentCount }}</h5>
                            <small class="text-muted">রেজিস্টার্ড শিক্ষার্থী</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Security Settings -->
        <div class="col-md-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 fw-bold"><i class="bi bi-shield-lock text-primary me-2"></i>নিরাপত্তা
                    সেটিংস</div>
                <div class="card-body">
                    <form action="{{ route('guardian.profile.update') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small text-muted">নতুন পাসওয়ার্ড</label>
                            <input type="password" name="password" class="form-control" required minlength="6">
                        </div>
                        <div class="mb-4">
                            <label class="form-label small text-muted">পাসওয়ার্ড নিশ্চিত করুন</label>
                            <input type="password" name="password_confirmation" class="form-control" required minlength="6">
                        </div>
                        <button type="submit" class="btn btn-warning text-dark w-100 fw-bold">পাসওয়ার্ড পরিবর্তন
                            করুন</button>
                    </form>
                </div>
            </div>

            <div class="mt-4 text-center">
                <p class="text-muted small">অন্যান্য তথ্য পরিবর্তনের জন্য অনুগ্রহ করে মাদ্রাসা অফিসে যোগাযোগ করুন।</p>
            </div>
        </div>
    </div>
@endsection