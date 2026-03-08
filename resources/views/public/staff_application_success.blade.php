@extends('layouts.public_site')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow border-0 text-center p-5">
                    <div class="mb-4">
                        <i class="bi bi-check-circle-fill text-success display-1"></i>
                    </div>
                    <h3 class="fw-bold text-success mb-3">আবেদন সফল হয়েছে!</h3>
                    <p class="text-muted">আপনার আবেদনটি আমাদের সিস্টেমে জমা হয়েছে।</p>

                    <div class="alert alert-light border d-inline-block px-4 py-3 mt-2">
                        <span class="text-muted d-block small">Tracking Number</span>
                        <span class="h4 fw-bold text-primary mb-0">{{ $application->tracking_no }}</span>
                    </div>

                    <p class="mt-4 text-muted small">ভবিষ্যতে রেফারেন্সের জন্য ট্র্যাকিং নম্বরটি সংরক্ষণ করুন।</p>

                    <div class="mt-4">
                        <a href="{{ route('public.home') }}" class="btn btn-outline-primary"><i class="bi bi-house"></i>
                            হোমপেজে ফিরে যান</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection