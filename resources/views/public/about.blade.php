<!DOCTYPE html>
<html lang="bn">

<head>
    <title>আমাদের সম্পর্কে - {{ $settings['site_name'] ?? 'মাদ্রাসা' }}</title>
    @include('partials.public-head')
</head>

<body>
    @include('partials.public-navbar')

    <div class="page-header">
        <h1>আমাদের সম্পর্কে</h1>
        <p>{{ $settings['site_name'] ?? 'মাদ্রাসা' }} — ইসলামিক শিক্ষা প্রতিষ্ঠান</p>
    </div>

    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <!-- About Intro -->
                <div class="mb-5">
                    <h3 style="color:var(--primary);" class="fw-bold mb-3">
                        <i class="bi bi-building me-2"></i>{{ $settings['site_name'] ?? '' }}
                    </h3>
                    <p class="lead" style="line-height:2;">
                        {{ $settings['about'] ?? 'ইসলামিক ও আধুনিক শিক্ষার সমন্বয়ে গড়ে ওঠা একটি আদর্শ শিক্ষা প্রতিষ্ঠান।' }}
                    </p>
                </div>
                <hr>
                <!-- Info Cards -->
                <div class="row g-4 mt-2">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100"
                            style="border-left:4px solid var(--accent)!important;">
                            <div class="card-body p-4">
                                <h5 class="fw-bold"><i class="bi bi-geo-alt-fill text-danger me-2"></i>ঠিকানা</h5>
                                <p class="text-muted mb-0">{{ $settings['address'] ?? 'ঠিকানা পাওয়া যায়নি' }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100" style="border-left:4px solid #22c55e!important;">
                            <div class="card-body p-4">
                                <h5 class="fw-bold"><i class="bi bi-telephone-fill text-success me-2"></i>যোগাযোগ</h5>
                                <p class="text-muted mb-0">
                                    {{ $settings['phone'] ?? '' }}<br>{{ $settings['email'] ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100"
                            style="border-left:4px solid var(--primary)!important;">
                            <div class="card-body p-4">
                                <h5 class="fw-bold"><i class="bi bi-calendar-check-fill text-primary me-2"></i>প্রতিষ্ঠা
                                </h5>
                                <p class="text-muted mb-0">{{ $settings['established_year'] ?? 'প্রতিষ্ঠিত' }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100" style="border-left:4px solid var(--gold)!important;">
                            <div class="card-body p-4">
                                <h5 class="fw-bold"><i class="bi bi-person-check-fill text-warning me-2"></i>অধ্যক্ষ /
                                    মোহতামিম</h5>
                                <p class="text-muted mb-0">{{ $settings['principal_name'] ?? '' }}</p>
                                @if(!empty($settings['principal_title']))
                                    <small class="text-muted">{{ $settings['principal_title'] }}</small>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                @if(!empty($settings['eiin_no']))
                    <div class="mt-4 p-4 bg-light rounded-3 text-center">
                        <span class="fw-bold text-primary"><i class="bi bi-award me-2"></i>EIIN নম্বর:</span>
                        <span class="ms-2 fs-5 fw-bold">{{ $settings['eiin_no'] }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @include('partials.public-footer')
</body>

</html>