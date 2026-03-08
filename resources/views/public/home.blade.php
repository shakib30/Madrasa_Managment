<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings['site_name'] ?? 'মাদ্রাসা' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #1a5276;
            --accent: #e74c3c;
            --gold: #f39c12;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
        }

        .hero {
            background: linear-gradient(135deg, var(--primary) 0%, #2c3e50 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
        }

        .hero h1 {
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .hero p {
            font-size: 18px;
            opacity: 0.9;
            max-width: 600px;
            margin: auto;
        }

        .top-nav {
            background: white;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
        }

        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        .feature-card i {
            font-size: 40px;
            color: var(--primary);
            margin-bottom: 15px;
        }

        .gallery-item img {
            border-radius: 10px;
            transition: transform 0.3s;
            cursor: pointer;
        }

        .gallery-item img:hover {
            transform: scale(1.05);
        }

        .notice-card {
            border-left: 4px solid var(--accent);
            padding: 15px;
            margin-bottom: 10px;
            background: #fafafa;
            border-radius: 0 8px 8px 0;
        }

        footer {
            background: var(--primary);
            color: white;
            padding: 40px 0;
        }
    </style>
</head>

<body>
    <div class="top-nav">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                @if($settings['site_logo'] ?? '')<img src="{{ asset('storage/' . $settings['site_logo']) }}" height="45"
                class="me-3">@endif
                <h4 class="mb-0 fw-bold" style="color:var(--primary);">{{ $settings['site_name'] ?? 'মাদ্রাসা' }}</h4>
            </div>
            <nav>
                <a href="{{ route('public.home') }}" class="text-dark text-decoration-none mx-3 fw-bold">হ�<ম</a>
                <a href="{{ route('public.about') }}" class="text-dark text-decoration-none mx-3">�?মাদ�?র সম্পর্�.�?</a>
                <a href="{{ route('public.gallery') }}" class="text-dark text-decoration-none mx-3">�-্যালারি</a>
                <a href="{{ route('public.contact') }}" class="text-dark text-decoration-none mx-3">য�<�-ায�<�-</a>
                <a href="{{ route('public.admission') }}" class="btn btn-sm btn-danger ms-3">ভর্তি �?ব�?দন</a>
                <a href="{{ url('/login') }}" class="btn btn-sm btn-outline-dark ms-2">ল�-�?ন</a>
            </nav>
        </div>
    </div>

    <div class="hero">
        <h1>�Y.O {{ $settings['site_name'] ?? 'মাদ্রাসা' }}</h1>
        <p>{{ $settings['address'] ?? '�?সলামি�. শি�.্ষা �" �?ধুনি�. প্রযু�.্তির সমন্বয়�? �-ড়�? ত�<লা সর্বাধুনি�. মাদ্রাসা' }}</p>
        <div class="mt-4">
            <a href="{{ route('public.admission') }}" class="btn btn-danger btn-lg me-2"><i
                    class="bi bi-pencil-square"></i> ভর্তি �?ব�?দন</a>
            <a href="{{ route('public.about') }}" class="btn btn-outline-light btn-lg">�?মাদ�?র সম্পর্�.�?</a>
        </div>
    </div>

    <div class="container py-5">
        <h3 class="text-center mb-5 fw-bold" style="color:var(--primary);">�?মাদ�?র ব�^শিষ্�Y্য</h3>
        <div class="row g-4">
            @foreach([['book', '�.ুর�?ন শি�.্ষা', 'হিফয, নায�?রা �" তা�oভ�?দ সহ সম্প�,র্ণ �.ুর�?ন শি�.্ষা'], ['mortarboard', '�?ধুনি�. শি�.্ষা', 'দ�?শ�?র সিল�?বাস �.নুযায়�? �-ণিত, �?�,র�?�oি, বি�o্�zান'], ['people', '�.ভি�o্�z শি�.্ষ�.', 'দ�.্ষ �" �.ভি�o্�z শি�.্ষ�.মণ্ডল�?'], ['shield-check', 'নিরাপদ পরিব�?শ', 'নিরাপদ �" পরি�s্�>ন্ন শি�.্ষা পরিব�?শ'], ['laptop', 'ডি�oি�Yাল ব্যবস্থাপনা', 'সম্প�,র্ণ ডি�oি�Yাল মাদ্রাসা ম্যান�?�oম�?ন্�Y'], ['heart', '�sরিত্র �-ঠন', '�?সলামি�. ম�,ল্যব�<ধ�? �sরিত্র �-ঠন']] as $f)
                <div class="col-md-4">
                    <div class="feature-card"><i class="bi bi-{{ $f[0] }}"></i>
                        <h5>{{ $f[1] }}</h5>
                        <p class="text-muted mb-0">{{ $f[2] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    @if($gallery->count() > 0)
        <div style="background:#f8f9fa;padding:50px 0;">
            <div class="container">
                <h3 class="text-center mb-5 fw-bold" style="color:var(--primary);">�-্যালারি</h3>
                <div class="row g-3">
                    @foreach($gallery as $photo)
                        <div class="col-md-3 gallery-item"><img src="{{ asset('storage/' . $photo->image) }}" class="w-100"
                                style="height:200px;object-fit:cover;" alt="{{ $photo->title }}"></div>
                    @endforeach
                </div>
                <div class="text-center mt-4"><a href="{{ route('public.gallery') }}" class="btn btn-outline-primary">সব �>বি
                        দ�?�-ুন �?'</a></div>
            </div>
        </div>
    @endif

    @if($notices->count() > 0)
        <div class="container py-5">
            <h3 class="text-center mb-5 fw-bold" style="color:var(--primary);">ন�<�Yিশ ব�<র্ড</h3>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    @foreach($notices as $notice)
                        <div class="notice-card">
                            <h6 class="mb-1">{{ $notice->title }}</h6><small
                                class="text-muted">{{ $notice->created_at->format('d M, Y') }}</small>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <footer>
        <div class="container text-center">
            <h5>{{ $settings['site_name'] ?? 'মাদ্রাসা' }}</h5>
            <p class="mb-1">{{ $settings['address'] ?? '' }}</p>
            <p class="mb-3">ফ�<ন: {{ $settings['phone'] ?? '' }} | �?ম�?�?ল: {{ $settings['email'] ?? '' }}</p>
            <p class="mb-3"><a href="{{ route('public.staff_recruitment.form') }}"
                    class="text-white text-decoration-none">�.্যারিয়ার / নিয়�<�-</a></p>
            <small>&copy; {{ date('Y') }} {{ $settings['site_name'] ?? '' }} | সর্বস্বত্ব স�,র�.্ষিত</small>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
