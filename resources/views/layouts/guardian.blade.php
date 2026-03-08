<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'অভিভাবক পোর্টাল')</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Hind Siliguri', sans-serif;
            background: #f8fafc;
            color: #1e293b;
        }

        .sidebar {
            background: #fff;
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            border-right: 1px solid #e2e8f0;
            z-index: 1000;
            overflow-y: auto;
            box-shadow: 4px 0 24px rgba(0, 0, 0, 0.02);
        }

        .main-content {
            margin-left: 260px;
            padding: 24px;
            transition: all 0.3s;
        }

        .nav-link {
            color: #64748b;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 4px 12px;
            font-weight: 500;
            transition: all 0.2s;
            display: flex;
            align-items: center;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #f1f5f9;
            color: #0f172a;
        }

        .nav-link.active {
            background: #eff6ff;
            color: #3b82f6;
        }

        .nav-link i {
            font-size: 1.1rem;
            margin-right: 12px;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            background: #fff;
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }

        .mobile-header {
            display: none;
        }

        @media (max-width: 991px) {
            .sidebar {
                left: -260px;
                transition: all 0.3s;
            }

            .sidebar.show {
                left: 0;
            }

            .main-content {
                margin-left: 0;
            }

            .mobile-header {
                display: flex;
            }
        }

        /* Utility */
        .text-primary {
            color: #3b82f6 !important;
        }

        .bg-primary {
            background-color: #3b82f6 !important;
        }

        .btn-primary {
            background-color: #3b82f6;
            border-color: #3b82f6;
        }

        .btn-primary:hover {
            background-color: #2563eb;
            border-color: #2563eb;
        }
    </style>
</head>

<body>
    <!-- Mobile Header -->
    <div class="mobile-header bg-white shadow-sm p-3 justify-content-between align-items-center fixed-top">
        <h5 class="m-0 fw-bold text-primary">মাদ্রাসা পোর্টাল</h5>
        <button class="btn btn-light" onclick="document.querySelector('.sidebar').classList.toggle('show')"><i
                class="bi bi-list fs-4"></i></button>
    </div>

    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column py-4">
        <div class="px-4 mb-4 d-flex align-items-center">
            <div class="bg-primary text-white rounded p-2 me-2">
                <i class="bi bi-shield-check fs-5"></i>
            </div>
            <h5 class="fw-bold text-dark mb-0">গার্ডিয়ান পোর্টাল</h5>
        </div>

        <nav class="nav flex-column flex-grow-1">
            <a href="{{ route('guardian.dashboard') }}"
                class="nav-link {{ request()->routeIs('guardian.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i> ড্যাশবোর্ড
            </a>
            <a href="{{ route('guardian.notices') }}"
                class="nav-link {{ request()->routeIs('guardian.notices') ? 'active' : '' }}">
                <i class="bi bi-bell"></i> নোটিশ বোর্ড
            </a>
            <div class="px-4 py-2 mt-3 text-uppercase small text-muted fw-bold" style="font-size: 0.75rem;">একাডেমিক
            </div>
            <a href="{{ route('guardian.routine') }}"
                class="nav-link {{ request()->routeIs('guardian.routine') ? 'active' : '' }}"><i class="bi bi-book"></i>
                ক্লাস রুটিন</a>
            <a href="{{ route('guardian.results') }}"
                class="nav-link {{ request()->routeIs('guardian.results') ? 'active' : '' }}"><i
                    class="bi bi-journal-check"></i> ফলাফল</a>
            <a href="{{ route('guardian.hifz') }}"
                class="nav-link {{ request()->routeIs('guardian.hifz') ? 'active' : '' }}"><i class="bi bi-flower1"></i>
                হিফজ অগ্রগতি</a>
            <a href="{{ route('guardian.discipline') }}"
                class="nav-link {{ request()->routeIs('guardian.discipline') ? 'active' : '' }}"><i
                    class="bi bi-exclamation-triangle"></i>
                আচরণ ও শৃঙ্খলা</a>

            <div class="px-4 py-2 mt-3 text-uppercase small text-muted fw-bold" style="font-size: 0.75rem;">ফিন্যান্স
            </div>
            <a href="{{ route('guardian.financials') }}"
                class="nav-link {{ request()->routeIs('guardian.financials') ? 'active' : '' }}"><i
                    class="bi bi-credit-card"></i> পেমেন্ট ও ইনভয়েস</a>
            <a href="{{ route('guardian.scholarship.create') }}"
                class="nav-link {{ request()->routeIs('guardian.scholarship.create') ? 'active' : '' }}"><i
                    class="bi bi-pencil-square"></i> বৃত্তির আবেদন</a>

            <div class="px-4 py-2 mt-3 text-uppercase small text-muted fw-bold" style="font-size: 0.75rem;">অন্যান্য
            </div>
            <a href="{{ route('guardian.transport') }}"
                class="nav-link {{ request()->routeIs('guardian.transport') ? 'active' : '' }}"><i
                    class="bi bi-bus-front"></i> পরিবহন সুবিধা</a>
            <a href="{{ route('guardian.attendance') }}"
                class="nav-link {{ request()->routeIs('guardian.attendance') ? 'active' : '' }}"><i
                    class="bi bi-calendar-check"></i> উপস্থিতি</a>
            <a href="{{ route('guardian.calendar') }}"
                class="nav-link {{ request()->routeIs('guardian.calendar') ? 'active' : '' }}"><i
                    class="bi bi-calendar-event"></i> ক্যালেন্ডার</a>
            <a href="{{ route('guardian.tarbiyah') }}"
                class="nav-link {{ request()->routeIs('guardian.tarbiyah') ? 'active' : '' }}"><i
                    class="bi bi-clock-history"></i> তারবিয়াহ</a>
            <a href="{{ route('guardian.communication') }}"
                class="nav-link {{ request()->routeIs('guardian.communication') ? 'active' : '' }}"><i
                    class="bi bi-chat-dots"></i> প্রশাসন যোগাযোগ</a>
            <a href="{{ route('guardian.teacher-messages') }}"
                class="nav-link {{ request()->routeIs('guardian.teacher-messages') ? 'active' : '' }}"><i
                    class="bi bi-chat-text"></i> শিক্ষক বার্তা</a>
            <a href="{{ route('guardian.profile') }}"
                class="nav-link {{ request()->routeIs('guardian.profile') ? 'active' : '' }}"><i
                    class="bi bi-person-gear"></i> প্রোফাইল</a>
        </nav>

        <div class="mt-auto px-4 pt-4 border-top">
            <div class="d-flex align-items-center mb-3">
                <div class="avatar bg-light text-primary rounded-circle d-flex align-items-center justify-content-center me-2"
                    style="width: 40px; height: 40px;">
                    <i class="bi bi-person fs-5"></i>
                </div>
                <div class="overflow-hidden">
                    <h6 class="mb-0 small fw-bold text-truncate">{{ Auth::guard('guardian')->user()->name }}</h6>
                    <small class="text-muted">অভিভাবক</small>
                </div>
            </div>
            <form action="{{ route('guardian.logout') }}" method="POST">
                @csrf
                <button class="btn btn-light text-danger btn-sm w-100 fw-medium"><i
                        class="bi bi-box-arrow-right me-1"></i> লগআউট</button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="mt-5 mt-lg-0">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @yield('content')
        </div>

        <footer class="footer mt-4 py-3 bg-white border-top text-center">
            <div class="container-fluid">
                <span class="text-muted small">
                    &copy; 2026 মাদ্রাসা ম্যানেজমেন্ট সিস্টেম | সর্বস্বত্ব সংরক্ষিত | ডিজাইন ও ডেভেলপমেন্ট ❤️
                    <a href="https://t.me/xShadowNull" target="_blank"
                        class="text-primary fw-bold text-decoration-none">xShadowNull</a>
                </span>
            </div>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')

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