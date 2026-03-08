<!DOCTYPE html>
<html lang="bn">

<head>
    @include('partials.public-head')
    <title>টিচার লগইন - {{ $settings['site_name'] ?? 'মাদ্রাসা' }}</title>
</head>

<body style="background:var(--light); min-height:100vh;">
    @include('partials.public-navbar')

    <div class="page-header" style="padding:50px 0 40px;">
        <h1><i class="bi bi-person-badge me-2"></i>টিচার লগইন</h1>
        <p>শিক্ষক প্যানেলে প্রবেশ করুন</p>
    </div>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-4 p-md-5">
                        @if(session('status'))
                            <div class="alert alert-success small">{{ session('status') }}</div>
                        @endif
                        @if($errors->any())
                            <div class="alert alert-danger small">{{ $errors->first() }}</div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="bi bi-envelope me-1"></i>ইমেইল</label>
                                <input type="email" name="email" class="form-control form-control-lg rounded-3"
                                    value="{{ old('email') }}" required autofocus placeholder="আপনার ইমেইল দিন">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="bi bi-lock me-1"></i>পাসওয়ার্ড</label>
                                <input type="password" name="password" class="form-control form-control-lg rounded-3"
                                    required placeholder="পাসওয়ার্ড দিন">
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                    <label class="form-check-label small" for="remember">মনে রাখুন</label>
                                </div>
                                @if(Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="small text-decoration-none">পাসওয়ার্ড
                                        ভুলে গেছেন?</a>
                                @endif
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-3 fw-bold">
                                <i class="bi bi-box-arrow-in-right me-2"></i>লগইন করুন
                            </button>
                        </form>

                        <hr class="my-4">
                        <div class="text-center">
                            <p class="text-muted small mb-3">অন্য পোর্টালে লগইন করুন</p>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('guardian.login') }}"
                                    class="btn btn-outline-success btn-sm rounded-pill px-3"><i
                                        class="bi bi-people me-1"></i>গার্ডিয়ান</a>
                                <a href="{{ route('portal.login') }}"
                                    class="btn btn-outline-info btn-sm rounded-pill px-3"><i
                                        class="bi bi-mortarboard me-1"></i>শিক্ষার্থী</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.public-footer')
</body>

</html>