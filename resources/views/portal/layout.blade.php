<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Portal | Madrasa Management</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --primary-color: #0d9488;
            /* Teal 600 */
            --primary-dark: #0f766e;
            /* Teal 700 */
            --sidebar-bg: #ffffff;
            --body-bg: #f3f4f6;
            --text-color: #374151;
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Hind Siliguri', sans-serif;
            background-color: var(--body-bg);
            color: var(--text-color);
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            border-right: 1px solid #e5e7eb;
            z-index: 1000;
            transition: transform 0.3s ease;
        }

        .sidebar-header {
            height: 64px;
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .sidebar-logo {
            font-weight: 700;
            font-size: 1.25rem;
            color: var(--primary-color);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            color: #6b7280;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }

        .nav-link:hover {
            background-color: #f9fafb;
            color: var(--primary-color);
        }

        .nav-link.active {
            background-color: #f0fdfa;
            color: var(--primary-color);
            border-left-color: var(--primary-color);
        }

        .nav-link i {
            width: 24px;
            font-size: 1.1rem;
            margin-right: 0.5rem;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        /* Topbar */
        .topbar {
            height: 64px;
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #6b7280;
            cursor: pointer;
        }

        /* Responsive */
        @media (max-width: 991px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .menu-toggle {
                display: block;
            }

            .overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 999;
            }

            .sidebar.show~.overlay {
                display: block;
            }
        }
    </style>
</head>

<body>

    <!-- Mobile Overlay -->
    <div class="overlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="#" class="sidebar-logo">
                <i class="bi bi-mortarboard-fill"></i>
                <span>Student Portal</span>
            </a>
        </div>
        <nav class="mt-3">
            <a href="{{ route('portal.dashboard') }}"
                class="nav-link {{ request()->routeIs('portal.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i> ড্যাশবোর্ড
            </a>
            <a href="{{ route('portal.messages') }}"
                class="nav-link {{ request()->routeIs('portal.messages') ? 'active' : '' }}">
                <i class="bi bi-chat-dots"></i> বার্তা (Messages)
            </a>
            <a href="{{ route('portal.routine') }}"
                class="nav-link {{ request()->routeIs('portal.routine') ? 'active' : '' }}">
                <i class="bi bi-calendar-week"></i> ক্লাস রুটিন
            </a>
            <a href="{{ route('portal.results') }}"
                class="nav-link {{ request()->routeIs('portal.results') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text"></i> ফলাফল
            </a>
            <a href="{{ route('portal.invoices') }}"
                class="nav-link {{ request()->routeIs('portal.invoices') ? 'active' : '' }}">
                <i class="bi bi-credit-card"></i> পেমেন্ট
            </a>
            <a href="{{ route('portal.scholarships') }}"
                class="nav-link {{ request()->routeIs('portal.scholarships') ? 'active' : '' }}">
                <i class="bi bi-mortarboard"></i> বৃত্তির আবেদন
            </a>
            <a href="{{ route('portal.library') }}"
                class="nav-link {{ request()->routeIs('portal.library') ? 'active' : '' }}">
                <i class="bi bi-book"></i> লাইব্রেরি
            </a>
            <a href="{{ route('portal.homework') }}"
                class="nav-link {{ request()->routeIs('portal.homework') ? 'active' : '' }}">
                <i class="bi bi-journal-check"></i> হোমওয়ার্ক
            </a>
            <a href="{{ route('portal.exam-routine') }}"
                class="nav-link {{ request()->routeIs('portal.exam-routine') ? 'active' : '' }}">
                <i class="bi bi-calendar-event"></i> পরীক্ষা রুটিন
            </a>
            <a href="{{ route('portal.seat-plan') }}"
                class="nav-link {{ request()->routeIs('portal.seat-plan') ? 'active' : '' }}">
                <i class="bi bi-diagram-3"></i> সিট প্ল্যান
            </a>
            <a href="{{ route('portal.hostel') }}"
                class="nav-link {{ request()->routeIs('portal.hostel') ? 'active' : '' }}">
                <i class="bi bi-building"></i> হোস্টেল
            </a>
            <a href="{{ route('portal.transport') }}"
                class="nav-link {{ request()->routeIs('portal.transport') ? 'active' : '' }}">
                <i class="bi bi-bus-front"></i> পরিবহন সুবিধা
            </a>
            <a href="{{ route('portal.discipline') }}"
                class="nav-link {{ request()->routeIs('portal.discipline') ? 'active' : '' }}">
                <i class="bi bi-exclamation-triangle"></i> আচরণ ও শৃঙ্খলা
            </a>
            <a href="{{ route('portal.applications.index') }}"
                class="nav-link {{ request()->routeIs('portal.applications.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text"></i> আবেদনপত্র
            </a>
            <a href="{{ route('portal.id-card') }}"
                class="nav-link {{ request()->routeIs('portal.id-card') ? 'active' : '' }}">
                <i class="bi bi-person-badge"></i> আইডি কার্ড
            </a>
            <div class="border-top my-2 mx-3"></div>
            <form action="{{ route('portal.logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-link w-100 border-0 bg-transparent text-danger">
                    <i class="bi bi-box-arrow-right"></i> লগআউট
                </button>
            </form>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Topbar -->
        <header class="topbar">
            <button class="menu-toggle" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>

            <div class="d-flex align-items-center ms-auto">
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none text-dark dropdown-toggle"
                        data-bs-toggle="dropdown">
                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2"
                            style="width: 35px; height: 35px;">
                            <i class="bi bi-person-fill text-secondary"></i>
                        </div>
                        <span
                            class="d-none d-sm-block fw-medium">{{ Auth::guard('student')->user()->name ?? 'Student' }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm mt-2">
                        <li><a class="dropdown-item" href="{{ route('portal.profile') }}"><i
                                    class="bi bi-person me-2"></i>প্রোফাইল</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form action="{{ route('portal.logout') }}" method="POST">
                                @csrf
                                <button class="dropdown-item text-danger"><i
                                        class="bi bi-box-arrow-right me-2"></i>লগআউট</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <div class="p-4">
            @yield('content')
        </div>

        <footer class="footer mt-auto py-3 bg-white border-top text-center">
            <div class="container-fluid">
                <span class="text-muted small">
                    &copy; 2026 মাদ্রাসা ম্যানেজমেন্ট সিস্টেম | সর্বস্বত্ব সংরক্ষিত | ডিজাইন ও ডেভেলপমেন্ট ❤️
                    <a href="https://t.me/xShadowNull" target="_blank"
                        class="text-primary fw-bold text-decoration-none">xShadowNull</a>
                </span>
            </div>
        </footer>
    </main>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }
    </script>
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