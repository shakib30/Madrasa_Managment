@extends('layouts.admin')

@section('title', 'My Profile')

@section('content')
    <div class="container-fluid p-0">
        <div class="row">
            {{-- Profile Card --}}
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm text-center p-4">
                    <div class="mb-3">
                        @if($staff->photo)
                            <img src="{{ asset('storage/' . $staff->photo) }}" class="rounded-circle img-thumbnail"
                                style="width: 150px; height: 150px; object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center text-primary"
                                style="width: 150px; height: 150px; font-size: 3rem;">
                                {{ substr($staff->user->name, 0, 1) }}
                            </div>
                        @endif
                    </div>
                    <h4 class="fw-bold mb-1">{{ $staff->user->name }}</h4>
                    <p class="text-muted mb-2">{{ $staff->designation }}</p>
                    <div class="badge bg-primary bg-opacity-10 text-primary mb-3">{{ $staff->department ?? 'General' }}
                    </div>

                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-primary"><i class="bi bi-pencil me-2"></i>এডিট প্রোফাইল</button>
                        <button class="btn btn-outline-secondary"><i class="bi bi-key me-2"></i>পাসওয়ার্ড পরিবর্তন</button>
                    </div>
                </div>
            </div>

            {{-- Details --}}
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">ব্যক্তিগত তথ্য</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="text-muted small">ফোন নম্বর</label>
                                <p class="fw-medium text-dark">{{ $staff->phone ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small">ইমেইল</label>
                                <p class="fw-medium text-dark">{{ $staff->user->email }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small">জন্ম তারিখ</label>
                                <p class="fw-medium text-dark">{{ $staff->date_of_birth ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small">রক্তের গ্রুপ</label>
                                <p class="fw-medium text-dark">{{ $staff->blood_group ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small">যোগদানের তারিখ</label>
                                <p class="fw-medium text-dark">{{ $staff->join_date ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small">জাতীয় পরিচয়পত্র (NID)</label>
                                <p class="fw-medium text-dark">{{ $staff->nid ?? 'N/A' }}</p>
                            </div>
                            <div class="col-12">
                                <label class="text-muted small">ঠিকানা</label>
                                <p class="fw-medium text-dark">{{ $staff->address ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">ব্যাংক তথ্য</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="text-muted small">ব্যাংকের নাম</label>
                                <p class="fw-medium text-dark">{{ $staff->bank_name ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-4">
                                <label class="text-muted small">অ্যাকাউন্ট নাম</label>
                                <p class="fw-medium text-dark">{{ $staff->bank_account_name ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-4">
                                <label class="text-muted small">অ্যাকাউন্ট নম্বর</label>
                                <p class="fw-medium text-dark">{{ $staff->bank_account_no ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection