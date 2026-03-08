<!-- Top Bar -->
<div class="top-bar d-none d-lg-block">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex gap-4">
                <span><i class="bi bi-telephone-fill me-1"></i> {{ $settings['phone'] ?? '০১৭XX-XXXXXX' }}</span>
                <span><i class="bi bi-envelope-fill me-1"></i> {{ $settings['email'] ?? 'info@madrasa.com' }}</span>
                <span><i class="bi bi-geo-alt-fill me-1"></i> {{ Str::limit($settings['address'] ?? '', 40) }}</span>
            </div>
            <div class="social-icons">
                <a href="{{ $settings['social_facebook'] ?? '#' }}" target="_blank"><i class="bi bi-facebook"></i></a>
                <a href="{{ $settings['social_youtube'] ?? '#' }}" target="_blank"><i class="bi bi-youtube"></i></a>
                <a href="{{ $settings['social_whatsapp'] ?? '#' }}" target="_blank"><i class="bi bi-whatsapp"></i></a>
            </div>
        </div>
    </div>
</div>

<!-- Navbar -->
<nav class="main-nav" id="mainNav">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center py-2">
            <a href="/" class="d-flex align-items-center text-decoration-none">
                @if($settings['site_logo'] ?? '')
                    <img src="{{ asset('storage/' . $settings['site_logo']) }}" height="50" class="me-3">
                @else
                    <div style="width:50px;height:50px;background:linear-gradient(135deg,var(--primary),var(--primary-light));border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:24px;"
                        class="me-3">🕌</div>
                @endif
                <div>
                    <h5 class="mb-0 fw-bold" style="color:var(--primary);line-height:1.2;">
                        {{ $settings['site_name'] ?? 'মাদ্রাসা' }}
                    </h5>
                    <small class="text-muted" style="font-size:11px;">ইসলামিক শিক্ষা প্রতিষ্ঠান</small>
                </div>
            </a>
            <button class="btn d-lg-none border-0" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#mobileMenu">
                <i class="bi bi-list fs-2"></i>
            </button>
            <div class="d-none d-lg-flex align-items-center gap-1">
                <a href="/" class="nav-link-custom {{ request()->is('/') ? 'active' : '' }}">হোম</a>
                <a href="{{ route('public.about') }}"
                    class="nav-link-custom {{ request()->routeIs('public.about') ? 'active' : '' }}">আমাদের সম্পর্কে</a>
                <a href="{{ route('public.notices') }}"
                    class="nav-link-custom {{ request()->routeIs('public.notices') ? 'active' : '' }}">নোটিশ বোর্ড</a>
                <a href="{{ route('public.gallery') }}"
                    class="nav-link-custom {{ request()->routeIs('public.gallery') ? 'active' : '' }}">গ্যালারি</a>
                <a href="{{ route('results.search') }}"
                    class="nav-link-custom {{ request()->routeIs('results.search') ? 'active' : '' }}">ফলাফল</a>
                <a href="{{ route('public.donation') }}"
                    class="nav-link-custom {{ request()->routeIs('public.donation') ? 'active' : '' }}">দান করুন</a>
                <a href="{{ route('public.contact') }}"
                    class="nav-link-custom {{ request()->routeIs('public.contact') ? 'active' : '' }}">যোগাযোগ</a>
                <a href="{{ route('public.admission') }}" class="btn-admission ms-2"><i
                        class="bi bi-pencil-square me-1"></i>ভর্তি হতে চান?</a>



                @if(auth()->guard('web')->check())
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 ms-2"
                        title="ড্যাশবোর্ড"><i class="bi bi-speedometer2 me-1"></i>ড্যাশবোর্ড</a>
                @elseif(auth()->guard('guardian')->check())
                    <a href="{{ route('guardian.dashboard') }}"
                        class="btn btn-outline-primary btn-sm rounded-pill px-3 ms-2" title="ড্যাশবোর্ড"><i
                            class="bi bi-speedometer2 me-1"></i>ড্যাশবোর্ড</a>
                @elseif(auth()->guard('student')->check())
                    <a href="{{ route('portal.dashboard') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 ms-2"
                        title="ড্যাশবোর্ড"><i class="bi bi-speedometer2 me-1"></i>ড্যাশবোর্ড</a>
                @else
                    <a href="{{ url('/login') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 ms-2"
                        title="লগইন"><i class="bi bi-box-arrow-in-right me-1"></i>লগইন</a>
                @endif
            </div>
        </div>
    </div>
</nav>

<!-- Mobile Menu -->
<div class="offcanvas offcanvas-end" id="mobileMenu">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title">মেনু</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <div class="d-grid gap-3">
            <a href="/" class="btn btn-light text-start"><i class="bi bi-house me-2"></i>হোম</a>
            <a href="{{ route('public.about') }}" class="btn btn-light text-start"><i
                    class="bi bi-info-circle me-2"></i>আমাদের সম্পর্কে</a>
            <a href="{{ route('public.notices') }}" class="btn btn-light text-start"><i
                    class="bi bi-megaphone me-2"></i>নোটিশ বোর্ড</a>
            <a href="{{ route('public.gallery') }}" class="btn btn-light text-start"><i
                    class="bi bi-images me-2"></i>গ্যালারি</a>
            <a href="{{ route('public.donation') }}" class="btn btn-light text-start"><i
                    class="bi bi-heart me-2"></i>দান করুন</a>
            <a href="{{ route('results.search') }}" class="btn btn-light text-start"><i
                    class="bi bi-file-text me-2"></i>ফলাফল</a>
            <a href="{{ route('public.contact') }}" class="btn btn-light text-start"><i
                    class="bi bi-envelope me-2"></i>যোগাযোগ</a>
            <a href="{{ route('public.admission') }}" class="btn btn-primary text-start text-white"><i
                    class="bi bi-pencil-square me-2"></i>ভর্তি আবেদন</a>

            <div class="border-top my-2"></div>
            <p class="text-muted small mb-1 ms-1">চাকরি / নিয়োগ</p>
            <a href="{{ route('public.staff_recruitment.form') }}" class="btn btn-outline-dark text-start"><i
                    class="bi bi-person-plus me-2"></i>চাকরি আবেদন করুন</a>
            <a href="{{ route('public.staff_recruitment.track') }}" class="btn btn-outline-dark text-start"><i
                    class="bi bi-search me-2"></i>আবেদন ট্র্যাক করুন</a>
            <div class="border-top my-2"></div>

            @if(auth()->guard('web')->check())
                <a href="{{ route('dashboard') }}" class="btn btn-outline-primary text-start"><i
                        class="bi bi-speedometer2 me-2"></i>ড্যাশবোর্ড</a>
            @elseif(auth()->guard('guardian')->check())
                <a href="{{ route('guardian.dashboard') }}" class="btn btn-outline-primary text-start"><i
                        class="bi bi-speedometer2 me-2"></i>ড্যাশবোর্ড</a>
            @elseif(auth()->guard('student')->check())
                <a href="{{ route('portal.dashboard') }}" class="btn btn-outline-primary text-start"><i
                        class="bi bi-speedometer2 me-2"></i>ড্যাশবোর্ড</a>
            @else
                <a href="{{ url('/login') }}" class="btn btn-outline-secondary text-start"><i
                        class="bi bi-shield-lock me-2"></i>অ্যাডমিন/টিচার লগইন</a>
                <a href="{{ route('guardian.login') }}" class="btn btn-outline-success text-start"><i
                        class="bi bi-people me-2"></i>গার্ডিয়ান লগইন</a>
                <a href="{{ route('portal.login') }}" class="btn btn-outline-info text-start"><i
                        class="bi bi-mortarboard me-2"></i>শিক্ষার্থী লগইন</a>
            @endif
        </div>
    </div>
</div>