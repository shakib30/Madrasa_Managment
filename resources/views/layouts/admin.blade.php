<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>

    {{-- CSS Files --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 260px;
            --header-height: 60px;
            --primary-color: #4361ee;
            --sidebar-bg: #1e293b;
            --sidebar-dark: #0f172a;
            --text-color: #cbd5e1;
            --text-active: #ffffff;
            --body-bg: #f8fafc;
        }

        /* Dark Mode */
        body.dark-mode {
            --body-bg: #0f172a;
            --sidebar-bg: #020617;
            --sidebar-dark: #000;
        }

        body.dark-mode .main-content {
            background: #0f172a;
            color: #e2e8f0;
        }

        body.dark-mode .top-navbar {
            background: #1e293b !important;
            border-color: #334155 !important;
        }

        body.dark-mode .card {
            background: #1e293b !important;
            border-color: #334155 !important;
            color: #e2e8f0;
        }

        body.dark-mode .card-header {
            background: #1e293b !important;
            border-color: #334155 !important;
        }

        body.dark-mode .table {
            color: #e2e8f0;
            --bs-table-bg: #1e293b;
            --bs-table-striped-bg: #1a2435;
        }

        body.dark-mode .table-light {
            --bs-table-bg: #1e293b !important;
            color: #e2e8f0 !important;
        }

        body.dark-mode .form-control,
        body.dark-mode .form-select {
            background: #334155;
            border-color: #475569;
            color: #e2e8f0;
        }

        body.dark-mode .form-control:focus,
        body.dark-mode .form-select:focus {
            background: #3b4f66;
            color: #fff;
        }

        body.dark-mode .btn-light {
            background: #334155;
            border-color: #475569;
            color: #e2e8f0;
        }

        body.dark-mode .btn-light:hover {
            background: #475569;
        }

        body.dark-mode .alert {
            background: #1e293b;
            border-color: #334155;
        }

        body.dark-mode .dropdown-menu {
            background: #1e293b;
            border-color: #334155;
        }

        body.dark-mode .dropdown-item {
            color: #e2e8f0;
        }

        body.dark-mode .dropdown-item:hover {
            background: #334155;
        }

        body.dark-mode .modal-content {
            background: #1e293b;
            color: #e2e8f0;
        }

        body.dark-mode .modal-header {
            border-color: #334155;
        }

        body.dark-mode .modal-footer {
            border-color: #334155;
        }

        body.dark-mode .text-dark {
            color: #e2e8f0 !important;
        }

        body.dark-mode .text-muted {
            color: #94a3b8 !important;
        }

        body.dark-mode .bg-white {
            background: #1e293b !important;
        }

        body.dark-mode .bg-light {
            background: #1e293b !important;
        }

        body.dark-mode .border-bottom {
            border-color: #334155 !important;
        }

        body {
            font-family: 'Hind Siliguri', sans-serif;
            background-color: var(--body-bg);
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background-color: var(--sidebar-bg);
            z-index: 1000;
            transition: 0.3s;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.1) transparent;
        }

        .sidebar-brand {
            height: var(--header-height);
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            background-color: var(--sidebar-dark);
            color: #fff;
            font-weight: 700;
            font-size: 1.2rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .sidebar-brand i {
            color: var(--primary-color);
            margin-right: 10px;
            font-size: 1.5rem;
        }

        .sidebar-menu {
            padding: 1rem 0.75rem;
        }

        .menu-header {
            font-size: 0.75rem;
            text-transform: uppercase;
            color: #64748b;
            font-weight: 700;
            margin: 1.5rem 0 0.5rem 1rem;
            letter-spacing: 0.5px;
        }

        .nav-item {
            margin-bottom: 4px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.7rem 1rem;
            color: var(--text-color);
            text-decoration: none;
            border-radius: 6px;
            transition: 0.2s;
            font-weight: 500;
            cursor: pointer;
            position: relative;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.05);
            color: var(--text-active);
        }

        .nav-link.active {
            background-color: var(--primary-color);
            color: #fff;
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
        }

        .nav-link i {
            font-size: 1.1rem;
            width: 25px;
            margin-right: 10px;
            text-align: center;
        }

        /* Arrow for Submenu */
        .nav-link.has-submenu::after {
            content: '\F282';
            /* Bootstrap icon chevron-down */
            font-family: 'bootstrap-icons';
            margin-left: auto;
            font-size: 0.8rem;
            transition: transform 0.3s;
        }

        .nav-link.has-submenu.open::after {
            transform: rotate(180deg);
        }

        /* Submenu Styling */
        .submenu {
            display: none;
            /* Hidden by default */
            background-color: rgba(0, 0, 0, 0.2);
            border-radius: 6px;
            margin-top: 2px;
            padding: 5px 0;
        }

        .submenu-link {
            display: block;
            padding: 8px 15px 8px 48px;
            /* Indented */
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.9rem;
            transition: 0.2s;
            position: relative;
        }

        .submenu-link::before {
            content: '';
            position: absolute;
            left: 28px;
            top: 16px;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: #64748b;
            transition: 0.2s;
        }

        .submenu-link:hover,
        .submenu-link.active {
            color: #fff;
        }

        .submenu-link:hover::before,
        .submenu-link.active::before {
            background-color: var(--primary-color);
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            transition: 0.3s;
            min-height: 100vh;
        }

        .top-navbar {
            height: var(--header-height);
            background: #fff;
            padding: 0 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .content-wrapper {
            padding: 1.5rem;
        }

        /* Responsive */
        @media (max-width: 991px) {
            .sidebar {
                margin-left: calc(var(--sidebar-width) * -1);
            }

            .sidebar.show {
                margin-left: 0;
            }

            .main-content {
                margin-left: 0;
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

<body class="{{ session('dark_mode') ? 'dark-mode' : '' }}">

    <!-- Mobile Overlay -->
    <div class="overlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-mortarboard-fill"></i>
            <span>মাদ্রাসা প্যানেল</span>
        </div>

        <div class="sidebar-menu">

            <!-- Dashboard -->
            <div class="nav-item">
                <a href="{{ route('dashboard') }}"
                    class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-fill"></i> <span>ড্যাশবোর্ড</span>
                </a>
            </div>

            @auth
                {{-- SECTION: ACADEMIC --}}
                @if(Auth::user()->hasRole('Admin') || Auth::user()->canany(['academic-setup', 'routine-manage', 'syllabus-manage']))
                    <div class="menu-header">একাডেমিক</div>

                    @can('academic-setup')
                        <div class="nav-item">
                            <a href="javascript:void(0)" class="nav-link has-submenu">
                                <i class="bi bi-bank2"></i> <span>একাডেমিক সেটআপ</span>
                            </a>
                            <div class="submenu">
                                <a href="{{ route('admin.classes.index') }}" class="submenu-link">ক্লাস তালিকা</a>
                                <a href="{{ route('admin.sections.index') }}" class="submenu-link">সেকশন</a>
                                <a href="{{ route('admin.subjects.index') }}" class="submenu-link">বিষয়</a>
                                @can('syllabus-manage')
                                    <a href="{{ route('admin.syllabus.index') }}" class="submenu-link">সিলেবাস</a>
                                @endcan
                            </div>
                        </div>
                    @endcan

                    @can('routine-manage')
                        <div class="nav-item">
                            <a href="javascript:void(0)" class="nav-link has-submenu">
                                <i class="bi bi-calendar-week"></i> <span>ক্লাস রুটিন</span>
                            </a>
                            <div class="submenu">
                                <a href="{{ route('admin.routine.index') }}" class="submenu-link">রুটিন দেখুন</a>
                                @if(Auth::user()->hasRole('Admin') || Auth::user()->can('routine-manage'))
                                    <a href="{{ route('admin.routine.create') }}" class="submenu-link">নতুন রুটিন</a>
                                @endif
                            </div>
                        </div>
                    @endcan
                @endif

                @if(Auth::user()->hasRole('Admin') || Auth::user()->canany(['student-list', 'student-create', 'attendance-take']))
                    <div class="menu-header">শিক্ষার্থী</div>

                    <div class="nav-item">
                        <a href="javascript:void(0)" class="nav-link has-submenu">
                            <i class="bi bi-people-fill"></i> <span>ছাত্র ব্যবস্থাপনা</span>
                        </a>
                        <div class="submenu">
                            @can('student-list')
                                <a href="{{ route('admin.students.index') }}" class="submenu-link">সকল ছাত্র</a>
                            @endcan
                            @can('student-create')
                                <a href="{{ route('admin.students.create') }}" class="submenu-link">ভর্তি ফরম</a>
                            @endcan
                            @can('student-edit')
                                <a href="{{ route('admin.student-categories.index') }}" class="submenu-link">ক্যাটাগরি</a>
                                <a href="{{ route('admin.promotion.index') }}" class="submenu-link">ক্লাস প্রমোশন</a>
                            @endcan
                        </div>
                    </div>

                    <div class="nav-item">
                        <a href="javascript:void(0)" class="nav-link has-submenu">
                            <i class="bi bi-check2-circle"></i> <span>হাজিরা ব্যবস্থাপনা</span>
                        </a>
                        <div class="submenu">
                            <a href="{{ route('admin.attendance.create') }}" class="submenu-link">হাজিরা গ্রহণ</a>
                            <a href="{{ route('admin.attendance.report') }}" class="submenu-link">হাজিরা রিপোর্ট</a>
                        </div>
                    </div>
                @endif
                {{-- SECTION: EXAM --}}
                @if(Auth::user()->hasRole('Admin') || Auth::user()->canany(['exam-setup', 'marks-entry', 'result-view', 'admit-card-generate', 'seat-plan-manage', 'report-card-generate']))
                    <div class="menu-header">পরীক্ষা ও ফলাফল</div>

                    <div class="nav-item">
                        <a href="javascript:void(0)" class="nav-link has-submenu">
                            <i class="bi bi-clipboard-data-fill"></i> <span>পরীক্ষা পরিচালনা</span>
                        </a>
                        <div class="submenu">
                            @can('exam-setup')
                                <a href="{{ route('admin.exam.routine.index') }}" class="submenu-link">পরীক্ষার রুটিন</a>
                                <a href="{{ route('admin.exams.index') }}" class="submenu-link">পরীক্ষা ব্যবস্থাপনা</a>
                                <a href="{{ route('admin.grades.index') }}" class="submenu-link">গ্রেডিং সিস্টেম</a>
                            @endcan
                            @can('admit-card-generate')
                                <a href="{{ route('admin.exam.admit.index') }}" class="submenu-link">এডমিট কার্ড</a>
                            @endcan
                            @can('seat-plan-manage')
                                <a href="{{ route('admin.seat-plan.index') }}" class="submenu-link">পরীক্ষার রুম</a>
                            @endcan
                        </div>
                    </div>

                    <div class="nav-item">
                        <a href="javascript:void(0)" class="nav-link has-submenu">
                            <i class="bi bi-trophy-fill"></i> <span>ফলাফল (Marks)</span>
                        </a>
                        <div class="submenu">
                            @can('marks-entry')
                                <a href="{{ route('admin.marks.create') }}" class="submenu-link">নম্বর এন্ট্রি</a>
                            @endcan
                            @can('result-view')
                                <a href="{{ route('admin.results.search') }}" class="submenu-link">রেজাল্ট দেখুন</a>
                            @endcan
                        </div>
                    </div>
                @endif

                @can('homework-manage')
                    <div class="nav-item">
                        <a href="{{ route('admin.homework.index') }}" class="nav-link">
                            <i class="bi bi-journal-check"></i> <span>হোমওয়ার্ক</span>
                        </a>
                    </div>
                @endcan

                @if(Auth::user()->hasRole('Teacher'))
                    <div class="menu-header">আমার পোর্টাল</div>

                    <div class="nav-item">
                        <a href="{{ route('admin.teacher.attendance') }}"
                            class="nav-link {{ request()->routeIs('admin.teacher.attendance') ? 'active' : '' }}">
                            <i class="bi bi-calendar-check"></i> <span>আমার হাজিরা</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="{{ route('admin.teacher.salary') }}"
                            class="nav-link {{ request()->routeIs('admin.teacher.salary') ? 'active' : '' }}">
                            <i class="bi bi-cash-stack"></i> <span>বেতন ইতিহাস</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="{{ route('admin.teacher.notices') }}"
                            class="nav-link {{ request()->routeIs('admin.teacher.notices') ? 'active' : '' }}">
                            <i class="bi bi-bell-fill"></i> <span>নোটিশ বোর্ড</span>
                            @if(($newNoticeCount ?? 0) > 0)
                                <span class="badge bg-warning text-dark rounded-pill ms-auto">{{ $newNoticeCount }}</span>
                            @endif
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="{{ route('admin.teacher.profile') }}"
                            class="nav-link {{ request()->routeIs('admin.teacher.profile') ? 'active' : '' }}">
                            <i class="bi bi-person-circle"></i> <span>আমার প্রোফাইল</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="{{ route('admin.teacher.messages') }}"
                            class="nav-link {{ request()->routeIs('admin.teacher.messages') ? 'active' : '' }}">
                            <i class="bi bi-chat-dots-fill"></i> <span>মেসেজ</span>
                            @if(($unreadMessageCount ?? 0) > 0)
                                <span class="badge bg-danger rounded-pill ms-auto">{{ $unreadMessageCount }}</span>
                            @endif
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="{{ route('admin.teacher.discipline') }}"
                            class="nav-link {{ request()->routeIs('admin.teacher.discipline') ? 'active' : '' }}">
                            <i class="bi bi-person-fill-exclamation"></i> <span>আচরণ রেকর্ড (Discipline)</span>
                        </a>
                    </div>
                @endif

                {{-- SECTION: ACCOUNTS --}}
                @if(Auth::user()->hasRole('Admin') || Auth::user()->hasRole('Accountant') || Auth::user()->canany(['fee-collect', 'fee-setup', 'income-entry', 'expense-entry', 'payroll-manage', 'payment-method-manage']))
                    <div class="menu-header">হিসাবরক্ষণ (Accounts)</div>

                    <div class="nav-item">
                        <a href="javascript:void(0)" class="nav-link has-submenu">
                            <i class="bi bi-cash-coin"></i> <span>ফি কালেকশন</span>
                        </a>
                        <div class="submenu">
                            @can('fee-setup')
                                <a href="{{ route('admin.fee-categories.index') }}" class="submenu-link">ফির ধরন</a>
                                <a href="{{ route('admin.fee-setup.index') }}" class="submenu-link">ফি নির্ধারণ</a>
                            @endcan
                            @can('fee-collect')
                                <a href="{{ route('admin.fee-collection.create') }}" class="submenu-link">ফি সংগ্রহ</a>
                                <a href="{{ route('admin.invoices.index') }}" class="submenu-link">ইনভয়েস</a>
                                <a href="{{ route('admin.payments.index') }}" class="submenu-link">পেমেন্ট রিকোয়েস্ট</a>
                            @endcan
                        </div>
                    </div>

                    <div class="nav-item">
                        <a href="javascript:void(0)" class="nav-link has-submenu">
                            <i class="bi bi-wallet2"></i> <span>আয় ও ব্যয়</span>
                        </a>
                        <div class="submenu">
                            @can('income-entry')
                                <a href="{{ route('admin.finance.income.index') }}" class="submenu-link">অন্যান্য আয়</a>
                            @endcan
                            @can('expense-entry')
                                <a href="{{ route('admin.expenses.index') }}" class="submenu-link">খরচ/ব্যয়</a>
                            @endcan
                            @can('payroll-manage')
                                <a href="{{ route('admin.finance.salary.index') }}" class="submenu-link">কর্মচারী বেতন</a>
                            @endcan
                            @canany(['income-entry', 'expense-entry'])
                                <a href="{{ route('admin.finance.report') }}" class="submenu-link">ফাইিন্যান্স রিপোর্ট</a>
                            @endcanany
                        </div>
                    </div>

                    @can('payment-method-manage')
                        <div class="nav-item">
                            <a href="{{ route('admin.payment-methods.index') }}" class="nav-link">
                                <i class="bi bi-credit-card-2-front"></i> <span>পেমেন্ট মেথড</span>
                            </a>
                        </div>
                    @endcan
                @endif

                {{-- SECTION: MANAGEMENT --}}
                @if(Auth::user()->hasRole('Admin') || Auth::user()->canany(['staff-management', 'attendance-take', 'hifz-manage', 'hostel-management', 'inventory-manage', 'book-list', 'application-view', 'notice-manage', 'message-manage']))
                    <div class="menu-header">ম্যানেজমেন্ট</div>

                    @if(Auth::user()->canany(['staff-management', 'attendance-take']))
                        <div class="nav-item">
                            <a href="javascript:void(0)" class="nav-link has-submenu">
                                <i class="bi bi-person-badge-fill"></i> <span>স্টাফ/শিক্ষক</span>
                            </a>
                            <div class="submenu">
                                @can('staff-management')
                                    <a href="{{ route('admin.staff.index') }}" class="submenu-link">স্টাফ তালিকা</a>
                                    <a href="{{ route('admin.staff.create') }}" class="submenu-link">নতুন স্টাফ যোগ</a>
                                @endcan
                                @can('attendance-take')
                                    <a href="{{ route('admin.staff-attendance.index') }}" class="submenu-link">স্টাফ হাজিরা</a>
                                @endcan
                                @can('staff-management')
                                    <a href="{{ route('admin.teacher-assignments.index') }}" class="submenu-link">শিক্ষক দায়িত্ব
                                        (Assign)</a>
                                    <a href="{{ route('admin.recruitment.index') }}" class="submenu-link">নিয়োগ (Recruitment)</a>
                                @endcan
                            </div>
                        </div>
                    @endif

                    @can('hifz-manage')
                        <div class="nav-item">
                            <a href="{{ route('admin.hifz.index') }}" class="nav-link">
                                <i class="bi bi-book-half"></i> <span>হিফজ ট্র্যাকিং</span>
                            </a>
                        </div>
                    @endcan

                    @can('hostel-management')
                        <div class="nav-item">
                            <a href="{{ route('admin.hostel.index') }}" class="nav-link">
                                <i class="bi bi-buildings-fill"></i> <span>হোস্টেল</span>
                            </a>
                        </div>
                    @endcan

                    @canany(['inventory-manage', 'book-list'])
                        <div class="nav-item">
                            <a href="javascript:void(0)" class="nav-link has-submenu">
                                <i class="bi bi-boxes"></i> <span>রিসোর্স</span>
                            </a>
                            <div class="submenu">
                                @can('inventory-manage')
                                    <a href="{{ route('admin.inventory.index') }}" class="submenu-link">ইনভেন্টরি</a>
                                @endcan
                                @can('book-list')
                                    <a href="{{ route('admin.library.index') }}" class="submenu-link">লাইব্রেরি</a>
                                    <a href="{{ route('admin.library.history') }}" class="submenu-link">লাইব্রেরি হিস্ট্রি</a>
                                @endcan
                            </div>
                        </div>
                    @endcanany

                    @can('application-view')
                        <div class="nav-item">
                            <a href="{{ route('admin.applications.index') }}" class="nav-link">
                                <i class="bi bi-file-earmark-text"></i> <span>আবেদনপত্র</span>
                            </a>
                        </div>
                    @endcan

                    @can('notice-manage')
                        <div class="nav-item">
                            <a href="{{ route('admin.notices.index') }}" class="nav-link">
                                <i class="bi bi-megaphone-fill"></i> <span>নোটিশ বোর্ড</span>
                            </a>
                        </div>
                    @endcan

                    @can('message-manage')
                        <div class="nav-item">
                            <a href="{{ route('admin.messages.index') }}" class="nav-link">
                                <i class="bi bi-chat-dots-fill"></i> <span>মেসেজিং</span>
                                @if(($unreadMessageCount ?? 0) > 0)
                                    <span class="badge bg-danger rounded-pill ms-auto">{{ $unreadMessageCount }}</span>
                                @endif
                            </a>
                        </div>
                    @endcan
                @endif

                {{-- SECTION: SETTINGS --}}
                @if(Auth::user()->hasRole('Admin') || Auth::user()->canany(['role-permission-management', 'password-reset-manage']))
                    <div class="menu-header">সেটিংস</div>

                    @can('role-permission-management')
                        <div class="nav-item">
                            <a href="{{ route('admin.roles.index') }}" class="nav-link">
                                <i class="bi bi-shield-lock-fill"></i> <span>রোল ও পারমিশন</span>
                            </a>
                        </div>
                    @endcan

                    @can('password-reset-manage')
                        <div class="nav-item">
                            <a href="{{ route('admin.password.management.index') }}" class="nav-link">
                                <i class="bi bi-key-fill"></i> <span>পাসওয়ার্ড রিসেট</span>
                            </a>
                        </div>
                    @endcan

                    @if(Auth::user()->hasRole('Admin'))
                        <div class="nav-item">
                            <a href="{{ route('admin.settings.index') }}" class="nav-link">
                                <i class="bi bi-gear-fill"></i> <span>সিস্টেম সেটিংস</span>
                            </a>
                        </div>
                    @endif
                @endif

                {{-- SECTION: EXTRA ACADEMIC --}}
                @if(Auth::user()->hasRole('Admin') || Auth::user()->canany(['calendar-manage', 'daily-activity-view', 'scholarship-application-view', 'certificate-manage']))
                    <div class="menu-header">অতিরিক্ত একাডেমিক</div>

                    @can('calendar-manage')
                        <div class="nav-item">
                            <a href="{{ route('admin.calendar.index') }}" class="nav-link">
                                <i class="bi bi-calendar3"></i> <span>একাডেমিক ক্যালেন্ডার</span>
                            </a>
                        </div>
                    @endcan

                    @can('daily-activity-view')
                        <div class="nav-item">
                            <a href="{{ route('admin.daily-activities.index') }}" class="nav-link">
                                <i class="bi bi-journal-text"></i> <span>দৈনিক কার্যক্রম</span>
                            </a>
                        </div>
                    @endcan

                    @can('scholarship-application-view')
                        <div class="nav-item">
                            <a href="{{ route('admin.scholarships.index') }}" class="nav-link">
                                <i class="bi bi-award"></i> <span>বৃত্তি ব্যবস্থাপনা</span>
                            </a>
                        </div>
                    @endcan

                    @can('certificate-manage')
                        <div class="nav-item">
                            <a href="{{ route('admin.certificates.index') }}" class="nav-link">
                                <i class="bi bi-file-earmark-text"></i> <span>সার্টিফিকেট</span>
                            </a>
                        </div>
                    @endcan
                @endif

                {{-- SECTION: OPERATIONS --}}
                @if(Auth::user()->hasRole('Admin') || Auth::user()->canany(['transport-manage', 'donation-manage', 'guardian-manage', 'bulk-sms-manage']))
                    <div class="menu-header">পরিচালনা</div>

                    @can('transport-manage')
                        <div class="nav-item">
                            <a href="javascript:void(0)" class="nav-link has-submenu">
                                <i class="bi bi-bus-front"></i> <span>পরিবহন</span>
                            </a>
                            <div class="submenu">
                                <a href="{{ route('admin.transport-vehicles.index') }}" class="submenu-link">যানবাহন</a>
                                <a href="{{ route('admin.transport-routes.index') }}" class="submenu-link">রুট ও স্টপেজ</a>
                                <a href="{{ route('admin.transport-applications.index') }}" class="submenu-link">আবেদনসমূহ</a>
                            </div>
                        </div>
                    @endcan

                    @can('donation-manage')
                        <div class="nav-item">
                            <a href="javascript:void(0)" class="nav-link has-submenu">
                                <i class="bi bi-heart-fill"></i> <span>ডোনেশন/যাকাত</span>
                            </a>
                            <div class="submenu">
                                <a href="{{ route('admin.donations.index') }}" class="submenu-link">ম্যানেজমেন্ট</a>
                                <a href="{{ route('admin.donations.history') }}" class="submenu-link">পেমেন্ট হিস্টোরি</a>
                            </div>
                        </div>
                    @endcan

                    @can('guardian-manage')
                        <div class="nav-item">
                            <a href="{{ route('admin.guardians.index') }}" class="nav-link">
                                <i class="bi bi-people"></i> <span>গার্ডিয়ান</span>
                            </a>
                        </div>
                    @endcan

                    @can('bulk-sms-manage')
                        <div class="nav-item">
                            <a href="{{ route('admin.bulk-sender.index') }}" class="nav-link">
                                <i class="bi bi-send-check"></i> <span>Bulk Sender</span>
                            </a>
                        </div>
                    @endcan
                @endif

                {{-- SECTION: REPORTS --}}
                @if(Auth::user()->hasRole('Admin') || Auth::user()->canany(['data-export', 'audit-log-view', 'report-card-generate']))
                    <div class="menu-header">রিপোর্ট</div>

                    @can('data-export')
                        <div class="nav-item">
                            <a href="{{ route('admin.export.index') }}" class="nav-link">
                                <i class="bi bi-download"></i> <span>ডেটা এক্সপোর্ট</span>
                            </a>
                        </div>
                    @endcan

                    @can('audit-log-view')
                        <div class="nav-item">
                            <a href="{{ route('admin.audit-logs.index') }}" class="nav-link">
                                <i class="bi bi-clock-history"></i> <span>অডিট লগ</span>
                            </a>
                        </div>
                    @endcan

                    @can('report-card-generate')
                        <div class="nav-item">
                            <a href="{{ route('admin.report-card.index') }}" class="nav-link">
                                <i class="bi bi-card-text"></i> <span>রিপোর্ট কার্ড</span>
                            </a>
                        </div>
                    @endcan
                @endif

                {{-- SECTION: OTHER --}}
                @if(Auth::user()->hasRole('Admin') || Auth::user()->canany(['online-admission-manage', 'gallery-manage', 'discipline-manage']))
                    <div class="menu-header">অতিরিক্ত</div>

                    @can('online-admission-manage')
                        <div class="nav-item">
                            <a href="{{ route('admin.online-admissions.index') }}" class="nav-link">
                                <i class="bi bi-mortarboard"></i> <span>অনলাইন ভর্তি</span>
                            </a>
                        </div>
                    @endcan

                    @can('gallery-manage')
                        <div class="nav-item">
                            <a href="{{ route('admin.gallery.index') }}" class="nav-link">
                                <i class="bi bi-images"></i> <span>গ্যালারি</span>
                            </a>
                        </div>
                    @endcan

                    @can('discipline-manage')
                        <div class="nav-item">
                            <a href="{{ route('admin.discipline.index') }}" class="nav-link">
                                <i class="bi bi-clipboard-check"></i> <span>ছাত্র শৃঙ্খলা</span>
                            </a>
                        </div>
                    @endcan
                @endif
                <div class="nav-item">
                    <a href="{{ route('admin.notifications.index') }}" class="nav-link">
                        <i class="bi bi-bell"></i> <span>নোটিফিকেশন</span>
                    </a>
                </div>

            @endauth
            <div style="height: 50px;"></div> <!-- Extra Space at bottom -->
        </div>
    </div>

    <!-- Main Wrapper -->
    <div class="main-content">
        <!-- Topbar -->
        <div class="top-navbar">
            <button class="btn btn-light shadow-sm d-lg-none" onclick="toggleSidebar()">
                <i class="bi bi-list h4 m-0"></i>
            </button>

            <h5 class="m-0 d-none d-md-block text-secondary">@yield('title', 'ড্যাশবোর্ড')</h5>

            <div class="d-flex align-items-center ms-auto gap-2">
                {{-- Notification: Messages --}}
                @auth
                    <a href="{{ Auth::user()->hasRole('Admin') ? route('admin.messages.index') : route('admin.teacher.messages') }}"
                        class="btn btn-light position-relative rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 40px; height: 40px;" title="মেসেজ">
                        <i class="bi bi-chat-dots fs-5 text-secondary"></i>
                        @if(($unreadMessageCount ?? 0) > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                style="font-size: 0.65rem;">
                                {{ $unreadMessageCount > 99 ? '99+' : $unreadMessageCount }}
                            </span>
                        @endif
                    </a>

                    {{-- Notification: Bell Dropdown --}}
                    <div class="dropdown">
                        <button
                            class="btn btn-light position-relative rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 40px; height: 40px;" data-bs-toggle="dropdown" title="নোটিফিকেশন"
                            id="notifBellBtn">
                            <i class="bi bi-bell fs-5 text-secondary"></i>
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none"
                                id="notifCount" style="font-size:0.65rem;"></span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end border-0 shadow p-0"
                            style="width:340px;max-height:400px;overflow-y:auto;">
                            <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                                <h6 class="mb-0 fw-bold">নোটিফিকেশন</h6>
                                <a href="{{ route('admin.notifications.index') }}" class="small text-decoration-none">সব
                                    দেখুন</a>
                            </div>
                            <div id="notifList">
                                <div class="text-center text-muted py-4"><i class="bi bi-bell-slash"></i> লোড হচ্ছে...</div>
                            </div>
                        </div>
                    </div>

                    {{-- Dark Mode Toggle --}}
                    <form action="{{ route('admin.toggle-dark-mode') }}" method="POST" class="d-inline">@csrf
                        <button type="submit"
                            class="btn btn-light rounded-circle d-flex align-items-center justify-content-center"
                            style="width:40px;height:40px;" title="ডার্ক মোড টগল">
                            <i
                                class="bi {{ session('dark_mode') ? 'bi-sun-fill text-warning' : 'bi-moon-fill text-secondary' }} fs-5"></i>
                        </button>
                    </form>

                    {{-- Language Switcher --}}
                    <div class="dropdown">
                        <button class="btn btn-light rounded-circle d-flex align-items-center justify-content-center"
                            style="width:40px;height:40px;" data-bs-toggle="dropdown" title="ভাষা পরিবর্তন">
                            <i class="bi bi-translate fs-5 text-secondary"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                            <li><a class="dropdown-item {{ session('locale', 'bn') == 'bn' ? 'active' : '' }}"
                                    href="{{ route('lang.switch', 'bn') }}">🇧🇩 বাংলা</a></li>
                            <li><a class="dropdown-item {{ session('locale', 'bn') == 'en' ? 'active' : '' }}"
                                    href="{{ route('lang.switch', 'en') }}">🇬🇧 English</a></li>
                            <li><a class="dropdown-item {{ session('locale', 'bn') == 'ar' ? 'active' : '' }}"
                                    href="{{ route('lang.switch', 'ar') }}">🇸🇦 العربية</a></li>
                        </ul>
                    </div>
                @endauth

                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark"
                        data-bs-toggle="dropdown">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2"
                            style="width: 35px; height: 35px;">
                            {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                        </div>
                        <span class="d-none d-md-block">{{ Auth::user()->name ?? 'User' }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow mt-2">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i
                                    class="bi bi-person me-2"></i>প্রোফাইল</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="dropdown-item text-danger"><i
                                        class="bi bi-box-arrow-right me-2"></i>লগআউট</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="content-wrapper">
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
    </div>

    {{-- Scripts --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function () {
            // One Click Toggle Logic (Accordion Style)
            $('.has-submenu').click(function (e) {
                e.preventDefault();

                // অন্য সব সাবমেনু বন্ধ করুন (যদি চান একটা খুললে অন্যগুলো বন্ধ হোক)
                /*
                $('.submenu').not($(this).next('.submenu')).slideUp(300);
                $('.has-submenu').not($(this)).removeClass('open');
                */

                // বর্তমান সাবমেনু টগল করুন
                $(this).next('.submenu').slideToggle(300);
                $(this).toggleClass('open');
            });

            // Active Menu Open রাখা
            // বর্তমান URL অনুযায়ী সাবমেনু খোলা রাখা
            let currentUrl = window.location.href;
            $('.submenu-link').each(function () {
                if (this.href === currentUrl) {
                    $(this).addClass('active');
                    $(this).closest('.submenu').show();
                    $(this).closest('.nav-item').find('.has-submenu').addClass('open active');
                }
            });
        });

        // Mobile Toggle
        function toggleSidebar() {
            $('#sidebar').toggleClass('show');
        }
    </script>

    {{-- Notification Bell AJAX --}}
    <script>
        function updateNotificationBadge() {
            fetch('{{ route("api.notifications.unread") }}')
                .then(r => r.json())
                .then(data => {
                    let html = '';
                    if (data.length === 0) {
                        html = '<div class="text-center text-muted py-4"><i class="bi bi-bell-slash"></i> কোনো নতুন নোটিফিকেশন নেই</div>';
                        document.getElementById('notifCount').classList.add('d-none');
                    } else {
                        data.forEach(n => {
                            let colors = { info: 'primary', success: 'success', warning: 'warning', danger: 'danger', note: 'info' }; // Added note
                            let color = colors[n.type] || 'primary';
                            html += `<div class="d-flex align-items-start p-2 border-bottom">
                                <i class="bi ${n.icon} text-${color} me-2 mt-1"></i>
                                <div><div class="small fw-bold">${n.title}</div>
                                ${n.message ? '<div class="small text-muted">' + n.message + '</div>' : ''}</div></div>`;
                        });
                        document.getElementById('notifCount').textContent = data.length;
                        document.getElementById('notifCount').classList.remove('d-none');
                    }
                    document.getElementById('notifList').innerHTML = html;
                });
        }

        document.getElementById('notifBellBtn')?.addEventListener('click', updateNotificationBadge);

        // Load on start
        document.addEventListener('DOMContentLoaded', updateNotificationBadge);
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