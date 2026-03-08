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
            background-color: #f8fafc;
        }

        /* Top Bar */
        .top-bar {
            background: var(--dark);
            color: #94a3b8;
            font-size: 13px;
            padding: 8px 0;
            position: relative;
            z-index: 1100;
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
            text-decoration: none;
        }

        .nav-link-custom:hover,
        .nav-link-custom.active {
            color: var(--primary) !important;
            background: rgba(12, 74, 110, .05);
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
            text-decoration: none;
        }

        .btn-admission:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(220, 38, 38, .4);
            color: #fff !important;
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
    </style>
    @stack('css')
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
                        {{ \Illuminate\Support\Str::limit($settings['address'] ?? '', 40) }}</span>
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
                    @if(!empty($settings['site_logo']))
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
                    <a href="/" class="nav-link-custom">হোম</a>
                    <a href="{{ route('public.about') }}" class="nav-link-custom">আমাদের সম্পর্কে</a>
                    <a href="{{ route('public.notices') }}" class="nav-link-custom">নোটিশ বোর্ড</a>
                    <a href="{{ route('public.gallery') }}" class="nav-link-custom">গ্যালারি</a>
                    <a href="{{ route('results.search') }}" class="nav-link-custom">ফলাফল</a>
                    <a href="{{ route('public.donation') }}" class="nav-link-custom">দান করুন</a>
                    <a href="{{ route('public.contact') }}" class="nav-link-custom">যোগাযোগ</a>
                    <a href="{{ route('public.admission') }}" class="btn-admission ms-2"><i
                            class="bi bi-pencil-square me-1"></i>ভর্তি আবেদন</a>

                    @if(auth()->guard('web')->check())
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 ms-2"><i
                                class="bi bi-speedometer2 me-1"></i>ড্যাশবোর্ড</a>
                    @elseif(auth()->guard('guardian')->check())
                        <a href="{{ route('guardian.dashboard') }}"
                            class="btn btn-outline-primary btn-sm rounded-pill px-3 ms-2"><i
                                class="bi bi-speedometer2 me-1"></i>ড্যাশবোর্ড</a>
                    @elseif(auth()->guard('student')->check())
                        <a href="{{ route('portal.dashboard') }}"
                            class="btn btn-outline-primary btn-sm rounded-pill px-3 ms-2"><i
                                class="bi bi-speedometer2 me-1"></i>ড্যাশবোর্ড</a>
                    @else
                        <a href="{{ url('/login') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 ms-2"><i
                                class="bi bi-box-arrow-in-right me-1"></i>লগইন</a>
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
                <a href="{{ route('public.admission') }}" class="btn btn-primary text-start"><i
                        class="bi bi-pencil-square me-2"></i>ভর্তি আবেদন</a>
            </div>
        </div>
    </div>

    @yield('content')

    <!-- Footer -->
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
                        class="text-primary fw-bold text-decoration-none">xShadowNull</a></small>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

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

    <script>
        // Sticky nav scroll effect
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('mainNav');
            if (nav) nav.classList.toggle('scrolled', window.scrollY > 50);
        });
    </script>
    @stack('js')
</body>

</html>