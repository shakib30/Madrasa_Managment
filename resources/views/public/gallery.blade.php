<!DOCTYPE html>
<html lang="bn">

<head>
    <title>গ্যালারি - {{ $settings['site_name'] ?? 'মাদ্রাসা' }}</title>
    @include('partials.public-head')
    <style>
        .gallery-item {
            overflow: hidden;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
            transition: transform .3s, box-shadow .3s;
        }

        .gallery-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, .15);
        }

        .gallery-item img {
            transition: transform .5s;
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .gallery-title {
            padding: 12px 15px;
            background: #fff;
            font-size: 14px;
            color: #64748b;
        }
    </style>
</head>

<body>
    @include('partials.public-navbar')

    <div class="page-header">
        <h1>📸 গ্যালারি</h1>
        <p>আমাদের মাদ্রাসার স্মৃতিময় মুহূর্ত</p>
    </div>

    <div class="container py-5">
        <div class="row g-4">
            @forelse($photos as $photo)
                <div class="col-lg-3 col-md-4 col-6">
                    <div class="gallery-item">
                        <img src="{{ asset('storage/' . $photo->image) }}" alt="{{ $photo->title }}" loading="lazy">
                        <div class="gallery-title"><i class="bi bi-image me-1"></i>{{ $photo->title }}</div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div style="font-size:80px;color:#cbd5e1;"><i class="bi bi-images"></i></div>
                    <h4 class="text-muted mt-3">এখনো কোনো ছবি যোগ করা হয়নি</h4>
                    <p class="text-muted">শীঘ্রই আমাদের গ্যালারি আপডেট করা হবে।</p>
                </div>
            @endforelse
        </div>
        @if($photos->hasPages())
            <div class="mt-5 d-flex justify-content-center">{{ $photos->links() }}</div>
        @endif
    </div>

    @include('partials.public-footer')
</body>

</html>