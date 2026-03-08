<!DOCTYPE html>
<html lang="bn">

<head>
    <title>যোগাযোগ - {{ $settings['site_name'] ?? 'মাদ্রাসা' }}</title>
    @include('partials.public-head')
    <style>
        .contact-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, .06);
            transition: transform .3s;
            overflow: hidden;
        }

        .contact-card:hover {
            transform: translateY(-4px);
        }

        .contact-icon {
            width: 60px;
            height: 60px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #fff;
            flex-shrink: 0;
        }
    </style>
</head>

<body>
    @include('partials.public-navbar')

    <div class="page-header">
        <h1>📞 যোগাযোগ</h1>
        <p>আমাদের সাথে যেকোনো সময় যোগাযোগ করুন</p>
    </div>

    <div class="container py-5">
        <div class="row g-4">
            <!-- Contact Info Cards -->
            <div class="col-lg-6">
                <div class="card contact-card h-100">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-4" style="color:var(--primary);"><i
                                class="bi bi-info-circle me-2"></i>যোগাযোগের তথ্য</h4>

                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="contact-icon" style="background:linear-gradient(135deg,#ef4444,#dc2626);"><i
                                    class="bi bi-geo-alt-fill"></i></div>
                            <div>
                                <h6 class="fw-bold mb-1">ঠিকানা</h6>
                                <p class="text-muted mb-0">{{ $settings['address'] ?? 'ঠিকানা পাওয়া যায়নি' }}</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="contact-icon" style="background:linear-gradient(135deg,#22c55e,#16a34a);"><i
                                    class="bi bi-telephone-fill"></i></div>
                            <div>
                                <h6 class="fw-bold mb-1">ফোন</h6>
                                <p class="text-muted mb-0">{{ $settings['phone'] ?? '' }}</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="contact-icon" style="background:linear-gradient(135deg,#3b82f6,#2563eb);"><i
                                    class="bi bi-envelope-fill"></i></div>
                            <div>
                                <h6 class="fw-bold mb-1">ইমেইল</h6>
                                <p class="text-muted mb-0">{{ $settings['email'] ?? '' }}</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-3">
                            <div class="contact-icon" style="background:linear-gradient(135deg,#25d366,#128c7e);"><i
                                    class="bi bi-whatsapp"></i></div>
                            <div>
                                <h6 class="fw-bold mb-1">WhatsApp</h6>
                                <p class="text-muted mb-0">{{ $settings['whatsapp'] ?? $settings['phone'] ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Office Hours & Actions -->
            <div class="col-lg-6">
                <div class="card contact-card mb-4">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-4" style="color:var(--primary);"><i class="bi bi-clock me-2"></i>অফিস সময়
                        </h4>
                        <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded-3 mb-3">
                            <span class="fw-bold"><i class="bi bi-calendar-week text-primary me-2"></i>শনিবার -
                                বৃহস্পতিবার</span>
                            <span class="badge bg-success rounded-pill px-3 py-2">সকাল ৮:০০ - বিকাল ৪:০০</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded-3">
                            <span class="fw-bold"><i class="bi bi-calendar-x text-danger me-2"></i>শুক্রবার</span>
                            <span class="badge bg-danger rounded-pill px-3 py-2">সাপ্তাহিক বন্ধ</span>
                        </div>
                    </div>
                </div>
                <div class="d-grid gap-3">
                    <a href="{{ route('public.admission') }}" class="btn btn-danger btn-lg rounded-3 py-3"><i
                            class="bi bi-pencil-square me-2"></i>অনলাইন ভর্তি আবেদন</a>
                    <a href="{{ route('public.admission.track') }}"
                        class="btn btn-outline-primary btn-lg rounded-3 py-3"><i class="bi bi-search me-2"></i>আবেদন
                        ট্র্যাক করুন</a>
                </div>
            </div>
        </div>

        <!-- Social Media -->
        <div class="row mt-5">
            <div class="col-lg-8 mx-auto text-center">
                <h4 class="fw-bold mb-4" style="color:var(--primary);">সোশ্যাল মিডিয়ায় আমরা</h4>
                <div class="d-flex justify-content-center gap-3">
                    @if(!empty($settings['social_facebook']))
                        <a href="{{ $settings['social_facebook'] }}" target="_blank"
                            class="btn btn-outline-primary btn-lg rounded-3 px-4"><i
                                class="bi bi-facebook me-2"></i>Facebook</a>
                    @endif
                    @if(!empty($settings['social_youtube']))
                        <a href="{{ $settings['social_youtube'] }}" target="_blank"
                            class="btn btn-outline-danger btn-lg rounded-3 px-4"><i
                                class="bi bi-youtube me-2"></i>YouTube</a>
                    @endif
                    @if(!empty($settings['social_whatsapp']))
                        <a href="{{ $settings['social_whatsapp'] }}" target="_blank"
                            class="btn btn-outline-success btn-lg rounded-3 px-4"><i
                                class="bi bi-whatsapp me-2"></i>WhatsApp</a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @include('partials.public-footer')
</body>

</html>