<!DOCTYPE html>
<html lang="bn">

<head>
    <title>আবেদন সফল হয়েছে</title>
    @include('partials.public-head')
</head>

<body style="background:var(--light);">
    @include('partials.public-navbar')

    <div class="page-header">
        <h1><i class="bi bi-check-circle-fill me-2 text-success"></i>আবেদন সফল হয়েছে!</h1>
        <p>আপনার ভর্তির আবেদন সফলভাবে জমা হয়েছে।</p>
    </div>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card border-0 shadow rounded-4">
                    <div class="card-body p-4 p-md-5 text-center">

                        <div class="mb-4">
                            <div class="display-1 text-success">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>
                            <h3 class="fw-bold mt-3">আবেদন সফল হয়েছে!</h3>
                            <p class="text-muted">আপনার আবেদন সফলভাবে জমা হয়েছে। নিচের ট্র্যাকিং তথ্য সংরক্ষণ করুন।</p>
                        </div>

                        <div class="bg-light rounded-3 p-4 mb-4">
                            <p class="mb-1 text-muted small">ট্র্যাকিং নম্বর</p>
                            <div class="display-6 fw-bold text-primary font-monospace">
                                {{ $admission->tracking_no }}
                            </div>
                        </div>

                        @if($admission->exam_roll)
                            <div class="bg-success bg-opacity-10 border border-success rounded-3 p-3 mb-4">
                                <p class="mb-1 text-muted small">পরীক্ষার রোল নম্বর</p>
                                <div class="fs-2 fw-bold text-success">
                                    {{ $admission->exam_roll }}
                                </div>
                                <small class="text-muted">ভর্তি পরীক্ষায় এই রোল নম্বরটি ব্যবহার করুন</small>
                            </div>
                        @endif

                        <div class="text-start mb-4">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th>নাম:</th>
                                    <td>{{ $admission->name }}</td>
                                </tr>
                                <tr>
                                    <th>পিতার নাম:</th>
                                    <td>{{ $admission->father_name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>কাঙ্ক্ষিত ক্লাস:</th>
                                    <td>{{ $admission->desired_class }}</td>
                                </tr>
                                <tr>
                                    <th>আবেদনের তারিখ:</th>
                                    <td>{{ $admission->created_at->format('d M, Y h:i A') }}</td>
                                </tr>
                                <tr>
                                    <th>স্ট্যাটাস:</th>
                                    <td><span class="badge bg-warning">⏳ পর্যালোচনাধীন</span></td>
                                </tr>
                            </table>
                        </div>

                        <div class="alert alert-info text-start">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>গুরুত্বপূর্ণ:</strong> এই ট্র্যাকিং নম্বরটি সংরক্ষণ করুন। ভবিষ্যতে আপনার আবেদনের
                            অবস্থা জানতে এবং অ্যাডমিট কার্ড ডাউনলোড করতে এটি প্রয়োজন হবে।
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-4">
                            <a href="{{ route('public.admission.track') }}" class="btn btn-primary rounded-pill px-4">
                                <i class="bi bi-search me-2"></i>আবেদন ট্র্যাক করুন
                            </a>
                            <a href="{{ route('public.admission') }}"
                                class="btn btn-outline-secondary rounded-pill px-4">
                                <i class="bi bi-pencil-square me-2"></i>নতুন আবেদন
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.public-footer')
</body>

</html>