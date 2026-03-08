<!DOCTYPE html>
<html lang="bn">

<head>
    @include('partials.public-head')
    <title>ভর্তি বন্ধ আছে - {{ $settings['site_name'] ?? 'মাদ্রাসা' }}</title>
</head>

<body class="bg-light">
    @include('partials.public-navbar')

    <div class="container d-flex flex-column justify-content-center align-items-center" style="min-height: 60vh;">
        <div class="card border-0 shadow-lg p-5 text-center mt-5 rounded-4" style="max-width: 600px;">
            <div class="mb-4">
                <i class="bi bi-exclamation-circle text-warning display-1"></i>
            </div>
            <h2 class="fw-bold text-dark mb-3">ভর্তি কার্যক্রম বন্ধ আছে</h2>
            <p class="lead text-muted mb-4">
                {{ $settings['online_admission_message'] ?? 'বর্তমানে অনলাইন ভর্তি কার্যক্রম বন্ধ আছে। পরবর্তী নির্দেশনার জন্য অপেক্ষা করুন।' }}
            </p>
            <div class="d-flex justify-content-center gap-3">
                <a href="/" class="btn btn-primary px-4 rounded-pill"><i class="bi bi-house me-2"></i>হোমপেজে ফিরে
                    যান</a>
                <a href="{{ route('public.contact') }}" class="btn btn-outline-secondary px-4 rounded-pill"><i
                        class="bi bi-envelope me-2"></i>যোগাযোগ করুন</a>
            </div>
        </div>
    </div>

    @include('partials.public-footer')
</body>

</html>