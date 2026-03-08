<!DOCTYPE html>
<html lang="bn">

<head>
    @include('partials.public-head')
    <title>পাসওয়ার্ড রিসেট - {{ $settings['site_name'] ?? 'মাদ্রাসা' }}</title>
</head>

<body style="background:var(--light); min-height:100vh;">
    @include('partials.public-navbar')

    <div class="page-header" style="padding:40px 0 30px;">
        <h1><i class="bi bi-key me-2"></i>পাসওয়ার্ড রিসেট</h1>
        <p>আপনার ইমেইল দিয়ে পাসওয়ার্ড রিসেট লিংক পান</p>
    </div>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <div
                                style="width:70px;height:70px;background:linear-gradient(135deg,var(--primary),var(--primary-light));border-radius:50%;display:inline-flex;align-items:center;justify-content:center;margin-bottom:12px;">
                                <i class="bi bi-envelope-at text-white" style="font-size:28px;"></i>
                            </div>
                            <h5 class="fw-bold" style="color:var(--primary);">পাসওয়ার্ড ভুলে গেছেন?</h5>
                            <p class="text-muted small mb-0">চিন্তার কিছু নেই। আপনার ইমেইল দিন, আমরা পাসওয়ার্ড রিসেট
                                লিংক পাঠাবো।</p>
                        </div>

                        @if (session('status'))
                            <div class="alert alert-success rounded-3 text-center">
                                <i class="bi bi-check-circle me-1"></i>{{ session('status') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('password.email') }}">
                            @csrf
                            <div class="mb-4">
                                <label for="email" class="form-label fw-bold"><i
                                        class="bi bi-envelope me-1"></i>ইমেইল</label>
                                <input id="email" type="email" name="email"
                                    class="form-control form-control-lg rounded-3 @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}" required autofocus placeholder="example@mail.com">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-3 fw-bold">
                                <i class="bi bi-send me-2"></i>রিসেট লিংক পাঠান
                            </button>
                        </form>

                        <div class="text-center mt-4">
                            <a href="{{ url('/login') }}" class="text-decoration-none" style="color:var(--primary);">
                                <i class="bi bi-arrow-left me-1"></i>লগইনে ফিরে যান
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.public-footer')
</body>

</html>