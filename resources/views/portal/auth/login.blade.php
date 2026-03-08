<!DOCTYPE html>
<html lang="bn">

<head>
    @include('partials.public-head')
    <title>শিক্ষার্থী লগইন - {{ $settings['site_name'] ?? 'মাদ্রাসা' }}</title>
</head>

<body style="background:var(--light); min-height:100vh;">
    @include('partials.public-navbar')

    <div class="page-header" style="padding:50px 0 40px;">
        <h1><i class="bi bi-mortarboard-fill me-2"></i>শিক্ষার্থী পোর্টাল</h1>
        <p>শিক্ষার্থী লগইন</p>
    </div>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-4 p-md-5">
                        @if(session('error'))
                            <div class="alert alert-danger small">{{ session('error') }}</div>
                        @endif
                        @if($errors->any())
                            <div class="alert alert-danger small">{{ $errors->first() }}</div>
                        @endif

                        <form method="POST" action="{{ route('portal.login.submit') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="bi bi-hash me-1"></i>রেজিস্ট্রেশন
                                    আইডি</label>
                                <input type="text" name="registration_id" class="form-control form-control-lg rounded-3"
                                    required autofocus placeholder="আপনার রেজিস্ট্রেশন আইডি দিন">
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold"><i class="bi bi-lock me-1"></i>পাসওয়ার্ড</label>
                                <input type="password" name="password" class="form-control form-control-lg rounded-3"
                                    required placeholder="পাসওয়ার্ড দিন">
                            </div>
                            <button type="submit" class="btn btn-info btn-lg w-100 rounded-3 fw-bold text-white">
                                <i class="bi bi-box-arrow-in-right me-2"></i>লগইন করুন
                            </button>
                        </form>

                        <hr class="my-4">
                        <div class="text-center">
                            <p class="text-muted small mb-3">অন্য পোর্টালে লগইন করুন</p>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ url('/login') }}"
                                    class="btn btn-outline-primary btn-sm rounded-pill px-3"><i
                                        class="bi bi-shield-lock me-1"></i>অ্যাডমিন</a>
                                <a href="{{ route('guardian.login') }}"
                                    class="btn btn-outline-success btn-sm rounded-pill px-3"><i
                                        class="bi bi-people me-1"></i>গার্ডিয়ান</a>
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