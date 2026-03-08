@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1"><i class="bi bi-person-circle text-primary"></i> প্রোফাইল সেটিংস</h4>
                <small class="text-muted">আপনার ব্যক্তিগত এবং ব্যাংকিং তথ্য আপডেট করুন</small>
            </div>
            <div>
                <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> ড্যাশবোর্ড
                </a>
            </div>
        </div>

        <div class="row g-4">
            {{-- Left Column: Profile & Password --}}
            <div class="col-lg-6">
                {{-- Profile Information --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 pt-4 pb-0">
                        <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-person-vcard"></i> ব্যক্তিগত তথ্য</h5>
                    </div>
                    <div class="card-body">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                {{-- Password Update --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-4 pb-0">
                        <h5 class="mb-0 fw-bold text-danger"><i class="bi bi-shield-lock"></i> পাসওয়ার্ড পরিবর্তন</h5>
                    </div>
                    <div class="card-body">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </div>

            {{-- Right Column: Banking & Delete Account --}}
            <div class="col-lg-6">
                {{-- Banking Information --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 pt-4 pb-0">
                        <h5 class="mb-0 fw-bold text-success"><i class="bi bi-bank"></i> ব্যাংকিং তথ্য</h5>
                    </div>
                    <div class="card-body">
                        @include('profile.partials.update-banking-information-form')
                    </div>
                </div>

                {{-- Delete Account --}}
                <div class="card border-0 shadow-sm bg-danger bg-opacity-10">
                    <div class="card-header bg-transparent border-0 pt-4 pb-0">
                        <h5 class="mb-0 fw-bold text-danger"><i class="bi bi-exclamation-triangle"></i> অ্যাকাউন্ট ডিলিট
                        </h5>
                    </div>
                    <div class="card-body">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection