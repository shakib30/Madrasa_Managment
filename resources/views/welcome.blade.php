<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings['seo_title'] ?? $settings['site_name'] ?? 'মাদ্রাসা ম্যানেজমেন্ট' }}</title>
    <meta name="description"
        content="{{ $settings['seo_description'] ?? 'ইসলামিক শিক্ষা ও আধুনিক প্রযুক্তির সমন্বয়ে গড়ে তোলা সর্বাধুনিক মাদ্রাসা' }}">
    <meta name="keywords" content="{{ $settings['seo_keywords'] ?? 'মাদ্রাসা, ইসলামিক শিক্ষা, হিফয, কুরআন' }}">
    @if(!empty($settings['site_favicon']))
        <link rel="icon" href="{{ asset('storage/' . $settings['site_favicon']) }}" type="image/x-icon">
    @endif
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --primary: #0c4a6e;
            --primary-light: #0369a1;
            --accent: #dc2626;
            --gold: #f59e0b;
            --dark: #0f172a;
            --gray: #64748b;
            --light: #f8fafc;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Hind Siliguri', 'Segoe UI', sans-serif;
            color: #1e293b;
            overflow-x: hidden;
        }

        /* Top Bar */
        .top-bar {
            background: var(--dark);
            color: #94a3b8;
            font-size: 13px;
            padding: 8px 0;
        }

        .top-bar a {
            color: #94a3b8;
            text-decoration: none;
            transition: .3s;
        }

        .top-bar a:hover {
            color: #fff;
        }

        .top-bar .social-icons a {
            width: 28px;
            height: 28px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(255, 255, 255, .1);
            margin-left: 5px;
            font-size: 12px;
        }

        .top-bar .social-icons a:hover {
            background: var(--accent);
            color: #fff;
        }

        /* Navbar */
        .main-nav {
            background: #fff;
            box-shadow: 0 2px 20px rgba(0, 0, 0, .08);
            position: sticky;
            top: 0;
            z-index: 1050;
            transition: all .3s;
        }

        .main-nav.scrolled {
            box-shadow: 0 4px 30px rgba(0, 0, 0, .12);
        }

        .nav-link-custom {
            color: #334155 !important;
            font-weight: 500;
            padding: 8px 16px !important;
            border-radius: 8px;
            transition: .3s;
            position: relative;
        }

        .nav-link-custom:hover,
        .nav-link-custom.active {
            color: var(--primary) !important;
            background: rgba(12, 74, 110, .05);
        }

        .nav-link-custom::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: .3s;
            transform: translateX(-50%);
        }

        .nav-link-custom:hover::after,
        .nav-link-custom.active::after {
            width: 60%;
        }

        .btn-admission {
            background: linear-gradient(135deg, var(--accent), #b91c1c);
            color: #fff !important;
            border: none;
            padding: 10px 24px;
            border-radius: 50px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(220, 38, 38, .3);
            transition: .3s;
        }

        .btn-admission:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(220, 38, 38, .4);
            color: #fff !important;
        }

        /* Hero */
        .hero-section {
            background: linear-gradient(135deg, var(--dark) 0%, #1e3a5f 50%, var(--primary) 100%);
            min-height: 85vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -30%;
            width: 80%;
            height: 200%;
            background: radial-gradient(circle, rgba(245, 158, 11, .08) 0%, transparent 60%);
            pointer-events: none;
        }

        .hero-section::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 120px;
            background: linear-gradient(to top, #fff, transparent);
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, .1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, .15);
            border-radius: 50px;
            padding: 8px 20px;
            font-size: 14px;
            color: #e2e8f0;
            margin-bottom: 20px;
        }

        .hero-title {
            font-size: clamp(32px, 5vw, 56px);
            font-weight: 700;
            color: #fff;
            line-height: 1.2;
            margin-bottom: 20px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, .2);
        }

        .hero-title span {
            color: var(--gold);
        }

        .hero-desc {
            font-size: 18px;
            color: #cbd5e1;
            max-width: 600px;
            margin-bottom: 35px;
            line-height: 1.8;
        }

        .hero-btn {
            padding: 14px 36px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 16px;
            transition: .3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .hero-btn-primary {
            background: linear-gradient(135deg, var(--accent), #b91c1c);
            color: #fff;
            box-shadow: 0 4px 20px rgba(220, 38, 38, .4);
        }

        .hero-btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(220, 38, 38, .5);
            color: #fff;
        }

        .hero-btn-outline {
            border: 2px solid rgba(255, 255, 255, .3);
            color: #fff;
            backdrop-filter: blur(5px);
        }

        .hero-btn-outline:hover {
            background: rgba(255, 255, 255, .1);
            color: #fff;
            border-color: rgba(255, 255, 255, .5);
        }

        /* Stats Bar */
        .stats-bar {
            background: #fff;
            border-radius: 20px;
            padding: 30px 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, .1);
            position: relative;
            z-index: 10;
            margin-top: -60px;
        }

        .stat-item {
            text-align: center;
            position: relative;
        }

        .stat-item:not(:last-child)::after {
            content: '';
            position: absolute;
            right: 0;
            top: 15%;
            height: 70%;
            width: 1px;
            background: #e2e8f0;
        }

        .stat-number {
            font-size: 36px;
            font-weight: 700;
            color: var(--primary);
            display: block;
            line-height: 1;
        }

        .stat-label {
            font-size: 14px;
            color: var(--gray);
            margin-top: 5px;
        }

        .stat-icon {
            font-size: 24px;
            color: var(--gold);
            margin-bottom: 8px;
        }

        /* Section Styles */
        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title .badge-label {
            display: inline-block;
            background: linear-gradient(135deg, rgba(12, 74, 110, .1), rgba(3, 105, 161, .1));
            color: var(--primary);
            padding: 6px 20px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .section-title h2 {
            font-size: 32px;
            font-weight: 700;
            color: var(--dark);
        }

        .section-title p {
            color: var(--gray);
            max-width: 600px;
            margin: 10px auto 0;
            font-size: 16px;
        }

        /* Feature Cards */
        .feature-card {
            background: #fff;
            border-radius: 16px;
            padding: 35px 25px;
            text-align: center;
            border: 1px solid #f1f5f9;
            transition: .4s;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--gold));
            transform: scaleX(0);
            transition: .4s;
            transform-origin: left;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, .1);
            border-color: transparent;
        }

        .feature-card:hover::before {
            transform: scaleX(1);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 28px;
            background: linear-gradient(135deg, rgba(12, 74, 110, .08), rgba(3, 105, 161, .15));
            color: var(--primary);
            transition: .3s;
        }

        .feature-card:hover .feature-icon {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: #fff;
        }

        /* About/Message Section */
        .message-section {
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
        }

        .message-card {
            background: #fff;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .06);
            border: 1px solid #e2e8f0;
        }

        .message-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--gold);
            box-shadow: 0 5px 15px rgba(0, 0, 0, .1);
        }

        /* Programs */
        .program-card {
            border-radius: 16px;
            overflow: hidden;
            position: relative;
            transition: .4s;
            border: none;
            height: 100%;
        }

        .program-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, .1);
        }

        .program-icon-wrap {
            width: 60px;
            height: 60px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 15px;
        }

        /* Counter */
        .counter-section {
            background: linear-gradient(135deg, var(--dark), #1e3a5f);
            padding: 80px 0;
            position: relative;
        }

        .counter-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle cx='50' cy='50' r='1' fill='rgba(255,255,255,0.03)'/%3E%3C/svg%3E") repeat;
            background-size: 20px;
        }

        .counter-item {
            text-align: center;
            color: #fff;
        }

        .counter-icon {
            font-size: 36px;
            color: var(--gold);
            margin-bottom: 10px;
        }

        .counter-value {
            font-size: 48px;
            font-weight: 700;
            line-height: 1;
        }

        .counter-label {
            font-size: 15px;
            color: #94a3b8;
            margin-top: 5px;
        }

        /* Teachers */
        .teacher-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            transition: .4s;
            border: 1px solid #f1f5f9;
            text-align: center;
        }

        .teacher-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, .1);
        }

        .teacher-photo {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--gold);
            margin: 25px auto 15px;
        }

        /* Events */
        .event-item {
            display: flex;
            gap: 20px;
            padding: 20px;
            background: #fff;
            border-radius: 12px;
            border: 1px solid #f1f5f9;
            transition: .3s;
            margin-bottom: 12px;
        }

        .event-item:hover {
            box-shadow: 0 5px 15px rgba(0, 0, 0, .06);
            border-color: var(--primary);
        }

        .event-date-box {
            min-width: 60px;
            text-align: center;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: #fff;
            border-radius: 12px;
            padding: 10px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .event-date-box .day {
            font-size: 24px;
            font-weight: 700;
            line-height: 1;
        }

        .event-date-box .month {
            font-size: 11px;
            text-transform: uppercase;
        }

        /* Gallery */
        .gallery-item {
            border-radius: 12px;
            overflow: hidden;
            position: relative;
            cursor: pointer;
        }

        .gallery-item img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            transition: .5s;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .gallery-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, .6), transparent);
            opacity: 0;
            transition: .3s;
            display: flex;
            align-items: flex-end;
            padding: 20px;
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }

        /* Notices */
        .notice-card {
            border-left: 4px solid var(--accent);
            padding: 20px;
            margin-bottom: 12px;
            background: #fff;
            border-radius: 0 12px 12px 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .04);
            transition: .3s;
        }

        .notice-card:hover {
            box-shadow: 0 5px 15px rgba(0, 0, 0, .08);
            transform: translateX(5px);
        }

        /* Result Search */
        .result-search-section {
            background: linear-gradient(135deg, #f0fdf4, #ecfdf5);
        }

        /* FAQ */
        .faq-card .accordion-button {
            font-weight: 600;
            color: var(--dark);
            background: #fff;
            box-shadow: none;
            border-radius: 12px !important;
            padding: 18px 24px;
        }

        .faq-card .accordion-button:not(.collapsed) {
            color: var(--primary);
            background: rgba(12, 74, 110, .05);
        }

        .faq-card .accordion-item {
            border: 1px solid #f1f5f9;
            border-radius: 12px !important;
            margin-bottom: 10px;
            overflow: hidden;
        }

        /* Donation */
        .donation-section {
            background: linear-gradient(135deg, #0f172a, #1e293b);
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: #94a3b8;
            padding: 60px 0 0;
        }

        footer h5 {
            color: #fff;
            font-weight: 600;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        footer h5::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background: var(--gold);
        }

        footer a {
            color: #94a3b8;
            text-decoration: none;
            transition: .3s;
        }

        footer a:hover {
            color: var(--gold);
            padding-left: 5px;
        }

        footer .footer-bottom {
            border-top: 1px solid #1e293b;
            padding: 20px 0;
            margin-top: 40px;
        }

        /* Lightbox */
        .lightbox-modal .modal-content {
            background: transparent;
            border: none;
        }

        .lightbox-modal .modal-body {
            padding: 0;
        }

        .lightbox-modal img {
            width: 100%;
            border-radius: 12px;
        }

        /* Animations */
        .fade-up {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity .8s, transform .8s;
        }

        .fade-up.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Mobile */
        @media(max-width:768px) {
            .hero-section {
                min-height: 70vh;
                padding: 40px 0 80px;
            }

            .hero-title {
                font-size: 28px;
            }

            .stats-bar {
                padding: 20px;
                margin-top: -40px;
            }

            .stat-number {
                font-size: 24px;
            }

            .stat-item:not(:last-child)::after {
                display: none;
            }

            .counter-value {
                font-size: 32px;
            }

            .section-title h2 {
                font-size: 24px;
            }
        }

        @media(max-width:576px) {
            .top-bar .d-flex {
                flex-direction: column;
                text-align: center;
                gap: 5px;
            }
        }
    </style>
</head>

<body>

    <!-- 1. Top Bar -->
    <div class="top-bar d-none d-lg-block">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex gap-4">
                    <span><i class="bi bi-telephone-fill me-1"></i> {{ $settings['phone'] ?? '০১৭XX-XXXXXX' }}</span>
                    <span><i class="bi bi-envelope-fill me-1"></i> {{ $settings['email'] ?? 'info@madrasa.com' }}</span>
                    <span><i class="bi bi-geo-alt-fill me-1"></i>
                        {{ Str::limit($settings['address'] ?? '', 40) }}</span>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="dropdown d-inline-block me-3">
                        @php $currentLocale = session('locale', 'bn'); @endphp
                        <button class="btn btn-sm btn-outline-light dropdown-toggle" type="button"
                            data-bs-toggle="dropdown" aria-expanded="false"
                            style="font-size: 13px; padding: 4px 12px; border-radius: 4px; box-shadow: 0 0 10px rgba(255,255,255,0.1);">
                            <i class="bi bi-globe me-1"></i>
                            <span
                                class="fw-bold">{{ $currentLocale == 'bn' ? 'বাংলা' : ($currentLocale == 'en' ? 'English' : 'العربية') }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0"
                            style="font-size: 14px; min-width: 120px; z-index: 1055;">
                            <li><a class="dropdown-item py-2 {{ $currentLocale == 'bn' ? 'bg-primary text-white' : '' }}"
                                    href="{{ route('lang.switch', 'bn') }}">🇧🇩 বাংলা</a></li>
                            <li><a class="dropdown-item py-2 {{ $currentLocale == 'en' ? 'bg-primary text-white' : '' }}"
                                    href="{{ route('lang.switch', 'en') }}">🇬🇧 English</a></li>
                            <li><a class="dropdown-item py-2 {{ $currentLocale == 'ar' ? 'bg-primary text-white' : '' }}"
                                    href="{{ route('lang.switch', 'ar') }}">🇸🇦 العربية</a></li>
                        </ul>
                    </div>
                    <div class="social-icons d-flex align-items-center">
                        <a href="{{ $settings['social_facebook'] ?? '#' }}" target="_blank"><i
                                class="bi bi-facebook"></i></a>
                        <a href="{{ $settings['social_youtube'] ?? '#' }}" target="_blank"><i
                                class="bi bi-youtube"></i></a>
                        <a href="{{ $settings['social_whatsapp'] ?? '#' }}" target="_blank"><i
                                class="bi bi-whatsapp"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Navbar -->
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
                    <a href="/" class="nav-link-custom active">হোম</a>
                    <a href="{{ route('public.about') }}" class="nav-link-custom">আমাদের সম্পর্কে</a>
                    <a href="{{ route('public.notices') }}" class="nav-link-custom">নোটিশ বোর্ড</a>
                    <a href="{{ route('public.gallery') }}" class="nav-link-custom">গ্যালারি</a>
                    <a href="{{ route('results.search') }}" class="nav-link-custom">ফলাফল</a>
                    <a href="{{ route('public.donation') }}" class="nav-link-custom">দান করুন</a>
                    <a href="{{ route('public.contact') }}" class="nav-link-custom">যোগাযোগ</a>
                    <a href="{{ route('public.admission') }}" class="btn-admission ms-2"><i
                            class="bi bi-pencil-square me-1"></i>ভর্তি আবেদন</a>

                    @if(auth()->guard('web')->check())
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 ms-2"
                            title="ড্যাশবোর্ড"><i class="bi bi-speedometer2 me-1"></i>ড্যাশবোর্ড</a>
                    @elseif(auth()->guard('guardian')->check())
                        <a href="{{ route('guardian.dashboard') }}"
                            class="btn btn-outline-primary btn-sm rounded-pill px-3 ms-2" title="ড্যাশবোর্ড"><i
                                class="bi bi-speedometer2 me-1"></i>ড্যাশবোর্ড</a>
                    @elseif(auth()->guard('student')->check())
                        <a href="{{ route('portal.dashboard') }}"
                            class="btn btn-outline-primary btn-sm rounded-pill px-3 ms-2" title="ড্যাশবোর্ড"><i
                                class="bi bi-speedometer2 me-1"></i>ড্যাশবোর্ড</a>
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

    <!-- 3. Hero Section -->
    <section class="hero-section">
        <div class="container position-relative" style="z-index:5;">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="hero-badge"><i class="bi bi-star-fill text-warning"></i> বাংলাদেশের অন্যতম সেরা শিক্ষা
                        প্রতিষ্ঠান</div>
                    <h1 class="hero-title">{{ $settings['site_name'] ?? 'মাদ্রাসা ম্যানেজমেন্ট' }} <span>সিস্টেম</span>
                    </h1>
                    <p class="hero-desc">
                        {{ $settings['address'] ?? 'ইসলামিক শিক্ষা ও আধুনিক প্রযুক্তির সমন্বয়ে গড়ে তোলা সর্বাধুনিক মাদ্রাসা — কুরআন, হাদীস ও আধুনিক বিষয়ে দক্ষ মানবসম্পদ তৈরির লক্ষ্যে।' }}
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('public.admission') }}" class="hero-btn hero-btn-primary"><i
                                class="bi bi-pencil-square"></i> অনলাইন ভর্তি</a>
                        <a href="#about" class="hero-btn hero-btn-outline"><i class="bi bi-play-circle"></i> বিস্তারিত
                            জানুন</a>
                        <a href="#donation" class="hero-btn hero-btn-outline"
                            style="border-color:var(--gold);color:var(--gold);"><i class="bi bi-heart-fill"></i>
                            Donation</a>
                        <a href="#resultSearch" class="hero-btn hero-btn-outline"
                            style="border-color:#34d399;color:#34d399;"><i class="bi bi-search"></i>Result</a>
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-block text-end" style="position:relative;">
                    <div
                        style="width:300px;height:300px;border-radius:50%;background:radial-gradient(circle,rgba(245,158,11,.15),transparent);position:absolute;top:50%;right:0;transform:translateY(-50%);">
                    </div>
                    <div style="font-size:180px;opacity:.15;position:relative;">🕌</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Bar -->
    <div class="container">
        <div class="stats-bar fade-up">
            <div class="row g-3">
                <div class="col-4 col-md stat-item">
                    <i class="bi bi-mortarboard-fill stat-icon d-block"></i>
                    <span class="stat-number counter" data-target="{{ $studentCount ?? 0 }}">0</span>
                    <div class="stat-label">মোট শিক্ষার্থী</div>
                </div>
                <div class="col-4 col-md stat-item">
                    <i class="bi bi-people-fill stat-icon d-block"></i>
                    <span class="stat-number counter" data-target="{{ $teacherCount ?? 0 }}">0</span>
                    <div class="stat-label">শিক্ষকমণ্ডলী</div>
                </div>
                <div class="col-4 col-md stat-item">
                    <i class="bi bi-door-open-fill stat-icon d-block"></i>
                    <span class="stat-number counter" data-target="{{ $classCount ?? 0 }}">0</span>
                    <div class="stat-label">ক্লাস / বিভাগ</div>
                </div>
                <div class="col-6 col-md stat-item">
                    <i class="bi bi-award-fill stat-icon d-block"></i>
                    <span class="stat-number">১০০%</span>
                    <div class="stat-label">পাশের হার</div>
                </div>
                <div class="col-6 col-md stat-item">
                    <i class="bi bi-calendar-check-fill stat-icon d-block"></i>
                    <span class="stat-number">{{ date('Y') - 2010 }}+</span>
                    <div class="stat-label">বছরের অভিজ্ঞতা</div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. About / Message Section -->
    <section class="message-section py-5 mt-5" id="about">
        <div class="container py-4">
            <div class="section-title fade-up">
                <span class="badge-label">আমাদের সম্পর্কে</span>
                <h2>মোহতামিম / অধ্যক্ষের বাণী</h2>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="message-card fade-up">
                        <div class="row align-items-center g-4">
                            <div class="col-md-3 text-center">
                                @if(!empty($settings['principal_photo']))
                                    <img src="{{ asset('storage/' . $settings['principal_photo']) }}" alt="মোহতামিম"
                                        class="message-avatar">
                                @else
                                    <div class="message-avatar bg-light d-inline-flex align-items-center justify-content-center"
                                        style="width:120px;height:120px;font-size:48px;border-radius:50%;border:4px solid var(--gold);">
                                        👤</div>
                                @endif
                                <h6 class="mt-3 fw-bold mb-0">{{ $settings['principal_name'] ?? 'মোহতামিম সাহেব' }}</h6>
                                <small
                                    class="text-muted">{{ $settings['principal_title'] ?? 'অধ্যক্ষ / প্রতিষ্ঠাতা' }}</small>
                            </div>
                            <div class="col-md-9">
                                <i class="bi bi-quote fs-1 text-primary opacity-25"></i>
                                <p class="mb-3" style="font-size:16px;line-height:1.9;color:#475569;">
                                    {{ $settings['principal_message'] ?? 'আলহামদুলিল্লাহ, আমাদের মাদ্রাসা ইসলামিক শিক্ষা ও আধুনিক জ্ঞান-বিজ্ঞানের সমন্বয়ে এক অনন্য শিক্ষা প্রতিষ্ঠান হিসেবে গড়ে উঠেছে। আমরা বিশ্বাস করি, কুরআন ও সুন্নাহর আলোকে শিক্ষিত প্রজন্ম গড়ে তোলার মাধ্যমে একটি সুন্দর সমাজ গঠন সম্ভব। আমাদের দক্ষ শিক্ষকমণ্ডলী, আধুনিক পাঠদান পদ্ধতি এবং নিরাপদ শিক্ষা পরিবেশ আপনার সন্তানের সর্বোত্তম বিকাশ নিশ্চিত করবে, ইনশাআল্লাহ।' }}
                                </p>
                                <div class="d-flex align-items-center gap-3">
                                    <a href="{{ route('public.about') }}"
                                        class="btn btn-sm btn-outline-primary rounded-pill px-4">আরও জানুন <i
                                            class="bi bi-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Features Section -->
    <section class="py-5">
        <div class="container py-4">
            <div class="section-title fade-up">
                <span class="badge-label">আমাদের বৈশিষ্ট্য</span>
                <h2>কেন আমাদের মাদ্রাসা সেরা?</h2>
                <p>ইসলামিক ও আধুনিক শিক্ষার সমন্বয়ে আমরা গড়ে তুলছি আদর্শ মানবসম্পদ</p>
            </div>
            @php
                $defaultFeatures = [
                    ['book-half', 'কুরআন শিক্ষা', 'হিফয, নাযেরা ও তাজভীদ সহ সম্পূর্ণ কুরআন শিক্ষা কার্যক্রম', '#dbeafe'],
                    ['mortarboard-fill', 'আধুনিক শিক্ষা', 'দেশের সিলেবাস অনুযায়ী গণিত, ইংরেজি, বিজ্ঞান ও তথ্যপ্রযুক্তি', '#fef3c7'],
                    ['people-fill', 'অভিজ্ঞ শিক্ষক', 'দক্ষ ও অভিজ্ঞ শিক্ষকমণ্ডলী দ্বারা মানসম্মত পাঠদান', '#dcfce7'],
                    ['shield-check', 'নিরাপদ পরিবেশ', 'নিরাপদ, মনোরম ও পরিচ্ছন্ন শিক্ষা পরিবেশ নিশ্চিতকরণ', '#fce7f3'],
                    ['laptop', 'ডিজিটাল ব্যবস্থাপনা', 'সম্পূর্ণ ডিজিটাল মাদ্রাসা ম্যানেজমেন্ট সিস্টেম', '#e0e7ff'],
                    ['heart-fill', 'চরিত্র গঠন', 'ইসলামিক মূল্যবোধে চরিত্র ও নৈতিকতা গঠনের বিশেষ কার্যক্রম', '#fef9c3']
                ];
                $features = !empty($settings['homepage_features']) ? json_decode($settings['homepage_features'], true) : null;
                if (!$features || !is_array($features))
                    $features = $defaultFeatures;
            @endphp
            <div class="row g-4">
                @foreach($features as $i => $f)
                    <div class="col-md-4 col-sm-6">
                        <div class="feature-card fade-up" style="transition-delay:{{ $i * 0.1 }}s;">
                            <div class="feature-icon" style="background:{{ $f[3] ?? '#dbeafe' }};"><i
                                    class="bi bi-{{ $f[0] ?? 'star' }}"></i></div>
                            <h5 class="fw-bold mb-2">{{ $f[1] ?? '' }}</h5>
                            <p class="text-muted mb-0 small">{{ $f[2] ?? '' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 6. Academic Programs -->
    <section class="py-5" style="background:var(--light);">
        <div class="container py-4">
            <div class="section-title fade-up">
                <span class="badge-label">শিক্ষা কার্যক্রম</span>
                <h2>আমাদের বিভাগসমূহ</h2>
            </div>
            @php
                $defaultDepts = [
                    ['book', 'হিফযুল কুরআন', 'সম্পূর্ণ কুরআন মুখস্থ করার বিশেষ বিভাগ। তাজভীদ ও মাখরাজ সহ নির্ভুল তিলাওয়াত শিক্ষা।', 'linear-gradient(135deg,#065f46,#047857)', '#ecfdf5'],
                    ['journal-richtext', 'নাযেরা ও কায়দা', 'কুরআন পড়া শেখানো, আরবি ভাষা ও প্রাথমিক ইসলামি জ্ঞান অর্জনের বিভাগ।', 'linear-gradient(135deg,#1e40af,#3b82f6)', '#dbeafe'],
                    ['calculator', 'জেনারেল শিক্ষা', 'জাতীয় শিক্ষাক্রম অনুযায়ী বাংলা, ইংরেজি, গণিত, বিজ্ঞান ও ICT পাঠদান।', 'linear-gradient(135deg,#9333ea,#a855f7)', '#f3e8ff']
                ];
                $departments = !empty($settings['homepage_departments']) ? json_decode($settings['homepage_departments'], true) : null;
                if (!$departments || !is_array($departments))
                    $departments = $defaultDepts;
            @endphp
            <div class="row g-4">
                @foreach($departments as $p)
                    <div class="col-md-4">
                        <div class="card program-card fade-up border-0 h-100">
                            <div class="card-body p-4">
                                <div class="program-icon-wrap"
                                    style="background:{{ $p[4] ?? '#ecfdf5' }};color:{{ str_replace(['linear-gradient(135deg,', ')', ',#047857', ',#3b82f6', ',#a855f7'], '', ($p[3] ?? '')) }};">
                                    <i class="bi bi-{{ $p[0] ?? 'book' }}"></i>
                                </div>
                                <h5 class="fw-bold">{{ $p[1] ?? '' }}</h5>
                                <p class="text-muted small mb-0">{{ $p[2] ?? '' }}</p>
                            </div>
                            <div class="card-footer bg-transparent border-0 p-4 pt-0">
                                <a href="{{ route('public.about') }}"
                                    class="text-primary text-decoration-none small fw-bold">বিস্তারিত জানুন <i
                                        class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 7. Teachers Showcase -->
    @if(isset($teachers) && $teachers->count() > 0)
        <section class="py-5">
            <div class="container py-4">
                <div class="section-title fade-up">
                    <span class="badge-label">শিক্ষকমণ্ডলী</span>
                    <h2>আমাদের দক্ষ শিক্ষকবৃন্দ</h2>
                </div>
                <div class="row g-4 justify-content-center">
                    @foreach($teachers as $teacher)
                        <div class="col-md-3 col-6">
                            <div class="teacher-card fade-up">
                                @if($teacher->photo)
                                    <img src="{{ asset('storage/' . $teacher->photo) }}" class="teacher-photo"
                                        alt="{{ $teacher->name }}">
                                @else
                                    <div class="teacher-photo bg-light d-inline-flex align-items-center justify-content-center mx-auto mt-4"
                                        style="font-size:36px;">👤</div>
                                @endif
                                <h6 class="fw-bold mb-1 px-3">{{ $teacher->name }}</h6>
                                <p class="text-muted small mb-3">{{ $teacher->designation }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- 8. Upcoming Events -->
    @if(isset($events) && $events->count() > 0)
        <section class="py-5" style="background:var(--light);">
            <div class="container py-4">
                <div class="section-title fade-up">
                    <span class="badge-label">আসন্ন ইভেন্ট</span>
                    <h2>একাডেমিক ক্যালেন্ডার</h2>
                </div>
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        @foreach($events as $event)
                            <div class="event-item fade-up">
                                <div class="event-date-box">
                                    <span class="day">{{ $event->start_date->format('d') }}</span>
                                    <span class="month">{{ $event->start_date->translatedFormat('M') }}</span>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">{{ $event->title }}</h6>
                                    <p class="text-muted small mb-0">{{ $event->description ?? '' }}</p>
                                    @if($event->is_holiday)<span class="badge bg-danger">ছুটি</span>@endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- 9. Donation Section -->
    <section class="donation-section py-5 text-white" id="donation">
        <div class="container py-4">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <span class="badge bg-warning text-dark rounded-pill px-3 py-2 mb-3">❤️ সদকায়ে জারিয়া</span>
                    <h2 class="fw-bold mb-3 display-6">সদকা ও যাকাত ফান্ড</h2>
                    <p class="lead opacity-75 mb-4">আপনার দান মাদ্রাসার উন্নয়ন ও এতিম ছাত্রদের পড়াশোনার খরচ বহনে
                        সাহায্য করবে। আল্লাহ আপনার দান কবুল করুন। আমিন।</p>
                    <div class="d-flex gap-4">
                        <div class="d-flex align-items-center"><i
                                class="bi bi-check-circle-fill text-success fs-4 me-2"></i><span>শতভাগ স্বচ্ছতা</span>
                        </div>
                        <div class="d-flex align-items-center"><i
                                class="bi bi-check-circle-fill text-success fs-4 me-2"></i><span>দ্রুত রসিদ
                                প্রদান</span></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card bg-white text-dark shadow-lg border-0 rounded-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold text-center mb-4">দান করুন (Donate Now)</h5>
                            @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>@endif
                            @if($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @php
                                $waEnabled = (($settings['donation_receipt_whatsapp_enabled'] ?? '1') !== '0');
                                $emailEnabled = (($settings['donation_receipt_email_enabled'] ?? '1') !== '0');
                                $defaultReceipt = $waEnabled ? 'whatsapp' : 'email';
                            @endphp
                            <form action="{{ route('donations.public.store') }}#donation" method="POST">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-6"><input type="text" name="donor_name" class="form-control"
                                            required placeholder="আপনার নাম" value="{{ old('donor_name') }}"></div>
                                    <div class="col-md-6"><input type="text" name="donor_phone" class="form-control"
                                            required placeholder="মোবাইল নম্বর" value="{{ old('donor_phone') }}"></div>
                                    <div class="col-md-6"><input type="text" name="contact_info" class="form-control"
                                            required placeholder="ইমেইল / হোয়াটসঅ্যাপ"
                                            value="{{ old('contact_info') }}"></div>
                                    <div class="col-md-6">
                                        <select name="category" class="form-select" required>
                                            <option value="">ফান্ড নির্বাচন করুন</option>
                                            @foreach(($fundSources ?? collect()) as $source)
                                                <option value="{{ $source->name }}"
                                                    @selected(old('category') === $source->name)>{{ $source->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="input-group"><span class="input-group-text">৳</span><input
                                                type="number" name="amount" class="form-control" required min="10"
                                                placeholder="500" value="{{ old('amount') }}"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <select name="payment_method" class="form-select" required>
                                            <option value="">পেমেন্ট মেথড</option>
                                            @foreach(($paymentMethods ?? collect()) as $method)
                                                <option value="{{ strtolower($method->method_name) }}"
                                                    @selected(old('payment_method') === strtolower($method->method_name))>
                                                    {{ $method->method_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6"><input type="text" name="payment_number" class="form-control"
                                            required placeholder="সেন্ডার নম্বর" value="{{ old('payment_number') }}">
                                    </div>
                                    <div class="col-md-6"><input type="text" name="transaction_id" class="form-control"
                                            required placeholder="ট্রানজেকশন আইডি" value="{{ old('transaction_id') }}">
                                    </div>
                                    <div class="col-12">
                                        <label class="small fw-bold mb-1">রসিদ গ্রহণ পদ্ধতি</label>
                                        <div class="d-flex gap-3">
                                            @if($waEnabled)
                                                <div class="form-check"><input class="form-check-input" type="radio"
                                                        name="receipt_via" value="whatsapp" id="w1"
                                                        @checked(old('receipt_via', $defaultReceipt) === 'whatsapp')><label
                                                        class="form-check-label" for="w1">হোয়াটসঅ্যাপ</label></div>
                                            @endif
                                            @if($emailEnabled)
                                                <div class="form-check"><input class="form-check-input" type="radio"
                                                        name="receipt_via" value="email" id="e1" @checked(old('receipt_via', $defaultReceipt) === 'email')><label class="form-check-label"
                                                        for="e1">ইমেইল</label></div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-12"><button type="submit"
                                            class="btn btn-primary w-100 fw-bold py-3 rounded-3">দান সম্পন্ন
                                            করুন</button></div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 10. Gallery -->
    @if(isset($gallery) && $gallery->count() > 0)
        <section class="py-5">
            <div class="container py-4">
                <div class="section-title fade-up">
                    <span class="badge-label">ফটোগ্যালারি</span>
                    <h2>মাদ্রাসার স্থিরচিত্র</h2>
                </div>
                <div class="row g-3">
                    @foreach($gallery as $photo)
                        <div class="col-md-3 col-6">
                            <div class="gallery-item fade-up" data-bs-toggle="modal" data-bs-target="#lightbox"
                                onclick="document.getElementById('lightboxImg').src='{{ asset('storage/' . $photo->image) }}'">
                                <img src="{{ asset('storage/' . $photo->image) }}" alt="{{ $photo->title }}">
                                <div class="gallery-overlay"><span
                                        class="text-white small">{{ $photo->title ?? 'গ্যালারি ছবি' }}</span></div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="text-center mt-4"><a href="{{ route('public.gallery') }}"
                        class="btn btn-outline-primary rounded-pill px-4">আরও দেখুন <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </section>
    @endif

    <!-- Lightbox Modal -->
    <div class="modal fade lightbox-modal" id="lightbox" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body"><img id="lightboxImg" src="" class="w-100 rounded-3"></div>
            </div>
        </div>
    </div>

    <!-- 11. Notice Board -->
    @if(isset($notices) && $notices->count() > 0)
        <section class="py-5" style="background:var(--light);">
            <div class="container py-4">
                <div class="section-title fade-up">
                    <span class="badge-label">আপডেট</span>
                    <h2>নোটিশ বোর্ড</h2>
                </div>
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        @foreach($notices as $ni => $notice)
                            <div class="notice-card fade-up">
                                <div class="d-flex justify-content-between align-items-start" style="cursor:pointer;"
                                    onclick="toggleNotice({{ $ni }})">
                                    <div>
                                        <h6 class="fw-bold mb-1"><i
                                                class="bi bi-megaphone-fill text-warning me-2"></i>{{ $notice->title }}</h6>
                                        <p class="text-muted small mb-0 notice-preview-{{ $ni }}">
                                            {{ Str::limit($notice->content, 120) }}
                                        </p>
                                        <div class="notice-full-{{ $ni }} d-none">
                                            <p class="text-muted small mb-2" style="line-height:1.8;">{{ $notice->content }}</p>
                                            @if($notice->file)
                                                <a href="{{ asset('storage/' . $notice->file) }}" target="_blank"
                                                    class="btn btn-sm btn-outline-primary rounded-pill"><i
                                                        class="bi bi-download me-1"></i>ফাইল ডাউনলোড</a>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center gap-2 flex-shrink-0 ms-3">
                                        <span
                                            class="badge bg-primary rounded-pill">{{ $notice->created_at->format('d M') }}</span>
                                        <i class="bi bi-chevron-down notice-chevron-{{ $ni }} text-muted small"
                                            style="transition:transform .3s;"></i>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- 12. Quick Result Search -->
    <section class="result-search-section py-5" id="resultSearch">
        <div class="container py-4">
            <div class="section-title fade-up">
                <span class="badge-label">ফলাফল</span>
                <h2>পরীক্ষার ফলাফল দেখুন</h2>
                <p>আপনার রোল নম্বর দিয়ে দ্রুত ফলাফল অনুসন্ধান করুন</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4 fade-up">
                        <div class="card-body p-4">
                            <a href="{{ route('results.search') }}" class="btn btn-primary w-100 btn-lg rounded-3"><i
                                    class="bi bi-search me-2"></i>ফলাফল অনুসন্ধান করুন</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 13. FAQ -->
    <section class="py-5">
        <div class="container py-4">
            <div class="section-title fade-up">
                <span class="badge-label">সাধারণ প্রশ্ন</span>
                <h2>প্রায়শই জিজ্ঞাসিত প্রশ্নোত্তর</h2>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    @php
                        $defaultFaq = [
                            ['ভর্তির জন্য কি কি প্রয়োজন?', 'ভর্তির জন্য শিক্ষার্থীর জন্ম সনদ, পূর্ববর্তী শ্রেণীর প্রশংসাপত্র, পাসপোর্ট সাইজ ছবি (২ কপি) এবং অভিভাবকের জাতীয় পরিচয়পত্রের ফটোকপি প্রয়োজন।'],
                            ['মাসিক বেতন কত?', 'বিভাগ ও শ্রেণী ভেদে বেতন ভিন্ন হয়। বিস্তারিত জানতে অফিসে যোগাযোগ করুন অথবা অনলাইন ভর্তি ফর্ম পূরণ করুন।'],
                            ['হোস্টেল ব্যবস্থা আছে কি?', 'জ্বী, আমাদের মাদ্রাসায় ছাত্রদের জন্য নিরাপদ ও আধুনিক হোস্টেল ব্যবস্থা রয়েছে।'],
                            ['অনলাইনে ভর্তি আবেদন করা যায়?', 'জ্বী, আমাদের ওয়েবসাইটের মাধ্যমে অনলাইনে ভর্তি আবেদন করা সম্ভব। উপরের "ভর্তি আবেদন" বাটনে ক্লিক করুন।'],
                            ['ফলাফল কিভাবে দেখবো?', 'ওয়েবসাইটের ফলাফল সেকশনে গিয়ে পরীক্ষা, শ্রেণী ও রোল নম্বর দিয়ে সহজেই ফলাফল দেখা যায়।']
                        ];
                        $faqItems = !empty($settings['homepage_faq']) ? json_decode($settings['homepage_faq'], true) : null;
                        if (!$faqItems || !is_array($faqItems))
                            $faqItems = $defaultFaq;
                    @endphp
                    <div class="accordion faq-card" id="faqAccordion">
                        @foreach($faqItems as $i => $faq)
                            <div class="accordion-item fade-up">
                                <h2 class="accordion-header"><button
                                        class="accordion-button {{ $i > 0 ? 'collapsed' : '' }}" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}">{{ $faq[0] ?? '' }}</button>
                                </h2>
                                <div id="faq{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-muted">{{ $faq[1] ?? '' }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 14. Footer -->
    <footer>
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5>{{ $settings['site_name'] ?? 'মাদ্রাসা ম্যানেজমেন্ট' }}</h5>
                    <p class="small" style="line-height:1.8;">ইসলামিক শিক্ষা ও আধুনিক প্রযুক্তির সমন্বয়ে গড়ে তোলা
                        সর্বাধুনিক মাদ্রাসা শিক্ষা প্রতিষ্ঠান।</p>
                    <div class="d-flex gap-2 mt-3">
                        <a href="{{ $settings['social_facebook'] ?? '#' }}" target="_blank"
                            class="btn btn-sm btn-outline-light rounded-circle"
                            style="width:36px;height:36px;display:flex;align-items:center;justify-content:center;"><i
                                class="bi bi-facebook"></i></a>
                        <a href="{{ $settings['social_youtube'] ?? '#' }}" target="_blank"
                            class="btn btn-sm btn-outline-light rounded-circle"
                            style="width:36px;height:36px;display:flex;align-items:center;justify-content:center;"><i
                                class="bi bi-youtube"></i></a>
                        <a href="{{ $settings['social_whatsapp'] ?? '#' }}" target="_blank"
                            class="btn btn-sm btn-outline-light rounded-circle"
                            style="width:36px;height:36px;display:flex;align-items:center;justify-content:center;"><i
                                class="bi bi-whatsapp"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-6">
                    <h5>দ্রুত লিংক</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="/"><i class="bi bi-chevron-right small me-1"></i>হোম</a></li>
                        <li class="mb-2"><a href="{{ route('public.about') }}"><i
                                    class="bi bi-chevron-right small me-1"></i>আমাদের সম্পর্কে</a></li>
                        <li class="mb-2"><a href="{{ route('public.gallery') }}"><i
                                    class="bi bi-chevron-right small me-1"></i>গ্যালারি</a></li>
                        <li class="mb-2"><a href="{{ route('public.contact') }}"><i
                                    class="bi bi-chevron-right small me-1"></i>যোগাযোগ</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-6">
                    <h5>সেবাসমূহ</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('public.admission') }}"><i
                                    class="bi bi-chevron-right small me-1"></i>অনলাইন ভর্তি</a></li>
                        <li class="mb-2"><a href="{{ route('results.search') }}"><i
                                    class="bi bi-chevron-right small me-1"></i>ফলাফল</a></li>
                        <li class="mb-2"><a href="{{ url('/login') }}"><i
                                    class="bi bi-chevron-right small me-1"></i>লগইন</a></li>
                        <li class="mb-2"><a href="{{ route('portal.login') }}"><i
                                    class="bi bi-chevron-right small me-1"></i>শিক্ষার্থী পোর্টাল</a></li>
                        <li class="mb-2"><a href="{{ route('public.staff_recruitment.form') }}"><i
                                    class="bi bi-chevron-right small me-1"></i>নিয়োগ / ক্যারিয়ার</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h5>যোগাযোগ</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i
                                class="bi bi-geo-alt text-warning me-2"></i>{{ $settings['address'] ?? 'ঠিকানা' }}</li>
                        <li class="mb-2"><i
                                class="bi bi-telephone text-warning me-2"></i>{{ $settings['phone'] ?? 'ফোন নম্বর' }}
                        </li>
                        <li class="mb-2"><i
                                class="bi bi-envelope text-warning me-2"></i>{{ $settings['email'] ?? 'ইমেইল' }}</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom text-center">
                <small>&copy; 2026 মাদ্রাসা ম্যানেজমেন্ট সিস্টেম | সর্বস্বত্ব সংরক্ষিত | ডিজাইন ও ডেভেলপমেন্ট ❤️
                    <a href="https://t.me/xShadowNull" target="_blank"
                        class="text-primary fw-bold text-decoration-none">xShadowNull</a>
                </small>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sticky nav scroll effect
        window.addEventListener('scroll', () => { document.getElementById('mainNav').classList.toggle('scrolled', window.scrollY > 50); });

        // Scroll animation (Intersection Observer)
        const observer = new IntersectionObserver((entries) => { entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); observer.unobserve(e.target); } }); }, { threshold: 0.1 });
        document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));

        // Counter animation
        function animateCounters() {
            document.querySelectorAll('.counter').forEach(c => {
                const target = +c.getAttribute('data-target');
                if (target === 0) { c.textContent = '0'; return; }
                const duration = 2000, step = target / duration * 16;
                let current = 0;
                const timer = setInterval(() => { current += step; if (current >= target) { c.textContent = Math.round(target); clearInterval(timer); } else { c.textContent = Math.round(current); } }, 16);
            });
        }
        const statsBar = document.querySelector('.stats-bar');
        if (statsBar) { const so = new IntersectionObserver(e => { if (e[0].isIntersecting) { animateCounters(); so.unobserve(statsBar); } }, { threshold: 0.5 }); so.observe(statsBar); }

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(a => { a.addEventListener('click', function (e) { e.preventDefault(); const t = document.querySelector(this.getAttribute('href')); if (t) t.scrollIntoView({ behavior: 'smooth', block: 'start' }); }); });

        // Notice toggle
        function toggleNotice(i) {
            const preview = document.querySelector('.notice-preview-' + i);
            const full = document.querySelector('.notice-full-' + i);
            const chevron = document.querySelector('.notice-chevron-' + i);
            if (full.classList.contains('d-none')) {
                full.classList.remove('d-none');
                if (preview) preview.classList.add('d-none');
                if (chevron) chevron.style.transform = 'rotate(180deg)';
            } else {
                full.classList.add('d-none');
                if (preview) preview.classList.remove('d-none');
                if (chevron) chevron.style.transform = 'rotate(0deg)';
            }
        }
    </script>

    <!-- Google Translate Script (Hidden) -->
    <div id="google_translate_element" style="display:none;"></div>
    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'bn',
                includedLanguages: 'en,bn,ar',
                autoDisplay: false
            }, 'google_translate_element');
        }
    </script>
    <script type="text/javascript"
        src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

    <style>
        /* Hide google translate toolbars completely */
        .skiptranslate.goog-te-gadget {
            display: none !important;
        }

        .goog-te-banner-frame {
            display: none !important;
        }

        body {
            top: 0px !important;
        }

        #goog-gt-tt {
            display: none !important;
        }
    </style>
</body>

</html>