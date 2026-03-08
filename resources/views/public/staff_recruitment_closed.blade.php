@extends('layouts.public_site')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0 text-center p-5">
                    <div class="mb-4">
                        <i class="bi bi-exclamation-circle text-warning display-1"></i>
                    </div>
                    <h4 class="fw-bold mb-3">নিয়োগ কার্যক্রম বন্ধ আছে</h4>
                    <p class="text-muted">বর্তমানে আমাদের প্রতিষ্ঠানে কোনো নিয়োগ বিজ্ঞপ্তি নেই বা অনলাইন আবেদন বন্ধ আছে।
                    </p>

                    <div class="mt-4">
                        <a href="{{ route('public.home') }}" class="btn btn-primary"><i class="bi bi-house"></i> হোমপেজ</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection