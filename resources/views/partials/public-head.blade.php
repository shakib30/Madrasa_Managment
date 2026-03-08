@php if (!isset($settings))
$settings = \App\Models\Setting::getAll(); @endphp
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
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
        text-decoration: none;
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
        text-decoration: none;
        display: inline-block;
    }

    .btn-admission:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(220, 38, 38, .4);
        color: #fff !important;
    }

    /* Page Header */
    .page-header {
        background: linear-gradient(135deg, var(--dark) 0%, #1e3a5f 50%, var(--primary) 100%);
        color: #fff;
        padding: 80px 0 60px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -30%;
        width: 80%;
        height: 200%;
        background: radial-gradient(circle, rgba(245, 158, 11, .08) 0%, transparent 60%);
        pointer-events: none;
    }

    .page-header h1 {
        font-size: clamp(28px, 4vw, 42px);
        font-weight: 700;
        text-shadow: 0 2px 10px rgba(0, 0, 0, .2);
        position: relative;
        z-index: 1;
    }

    .page-header p {
        color: #cbd5e1;
        font-size: 16px;
        margin-top: 10px;
        position: relative;
        z-index: 1;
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

    /* Responsive */
    @media(max-width:991px) {
        .page-header {
            padding: 60px 0 40px;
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