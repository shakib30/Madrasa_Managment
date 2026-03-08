<!DOCTYPE html>
<html lang="bn">

<head>
    @include('partials.public-head')
    <title>নোটিশ বোর্ড | {{ $settings['site_name'] ?? config('app.name') }}</title>
    <style>
        .notice-item {
            background: #fff;
            border-radius: 16px;
            padding: 24px 28px;
            margin-bottom: 16px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .06);
            border-left: 4px solid var(--primary);
            transition: all .3s;
        }

        .notice-item:hover {
            box-shadow: 0 6px 24px rgba(0, 0, 0, .1);
            transform: translateY(-2px);
        }

        .notice-date {
            background: var(--primary);
            color: #fff;
            border-radius: 12px;
            padding: 8px 14px;
            text-align: center;
            min-width: 70px;
        }

        .notice-date .day {
            font-size: 24px;
            font-weight: 700;
            line-height: 1;
        }

        .notice-date .month {
            font-size: 12px;
            text-transform: uppercase;
        }

        .notice-content {
            cursor: pointer;
        }

        .notice-full {
            display: none;
        }

        .notice-item.expanded .notice-full {
            display: block;
        }

        .notice-item.expanded .notice-preview {
            display: none;
        }

        .notice-item.expanded .notice-chevron {
            transform: rotate(180deg);
        }

        .notice-chevron {
            transition: transform .3s;
        }

        .empty-notices {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-notices i {
            font-size: 64px;
            color: #ddd;
            margin-bottom: 16px;
        }
    </style>
</head>

<body style="background:var(--light);">
    @include('partials.public-navbar')

    <div class="page-header">
        <h1><i class="bi bi-megaphone-fill me-2"></i>নোটিশ বোর্ড</h1>
        <p>প্রতিষ্ঠানের সকল নোটিশ ও বিজ্ঞপ্তি</p>
    </div>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                @if($notices->count() > 0)
                    @foreach($notices as $notice)
                        <div class="notice-item" onclick="this.classList.toggle('expanded')">
                            <div class="d-flex gap-3 align-items-start">
                                <div class="notice-date flex-shrink-0">
                                    <div class="day">{{ $notice->created_at->format('d') }}</div>
                                    <div class="month">{{ $notice->created_at->format('M Y') }}</div>
                                </div>
                                <div class="flex-grow-1 notice-content">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <h5 class="fw-bold mb-1" style="color:var(--primary);">{{ $notice->title }}</h5>
                                        <i class="bi bi-chevron-down notice-chevron text-muted ms-2 flex-shrink-0"></i>
                                    </div>
                                    <p class="text-muted mb-0 notice-preview">{{ Str::limit($notice->content, 150) }}</p>
                                    <div class="notice-full mt-2">
                                        <p class="text-muted mb-2" style="line-height:1.8; white-space:pre-line;">
                                            {{ $notice->content }}</p>
                                        @if($notice->file)
                                            <a href="{{ asset('storage/' . $notice->file) }}" target="_blank"
                                                class="btn btn-sm btn-outline-primary rounded-pill mt-2">
                                                <i class="bi bi-download me-1"></i>ফাইল ডাউনলোড
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="d-flex justify-content-center mt-4">
                        {{ $notices->links() }}
                    </div>
                @else
                    <div class="empty-notices">
                        <i class="bi bi-megaphone d-block"></i>
                        <h4 class="text-muted fw-bold">কোনো নোটিশ নেই</h4>
                        <p class="text-muted">বর্তমানে কোনো নোটিশ প্রকাশিত হয়নি।</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @include('partials.public-footer')
</body>

</html>