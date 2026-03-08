<!DOCTYPE html>
<html lang="bn">

<head>
    <title>আবেদন ট্র্যাক করুন</title>
    @include('partials.public-head')
</head>

<body style="background:var(--light);">
    @include('partials.public-navbar')

    <div class="page-header">
        <h1><i class="bi bi-search me-2"></i>আবেদন ট্র্যাক করুন</h1>
        <p>আপনার ট্র্যাকিং নম্বর দিয়ে আবেদনের অবস্থা জানুন</p>
    </div>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <form action="{{ route('public.admission.track.submit') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="bi bi-upc-scan me-1"></i>ট্র্যাকিং
                                    নম্বর</label>
                                <input type="text" name="tracking_no" class="form-control form-control-lg rounded-3"
                                    required placeholder="ADM-XXXX-XXXXXX" value="{{ old('tracking_no') }}">
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-3 fw-bold"><i
                                    class="bi bi-search me-2"></i>খুঁজুন</button>
                        </form>
                    </div>
                </div>

                @if(isset($admission))
                    <div class="card border-0 shadow-sm rounded-4 mt-4">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fw-bold mb-0" style="color:var(--primary);"><i
                                        class="bi bi-file-earmark-text me-2"></i>আবেদনের স্ট্যাটাস</h5>
                                <a href="{{ route('public.admission.admit_card', $admission->tracking_no) }}"
                                    class="btn btn-sm btn-success rounded-pill px-3"><i
                                        class="bi bi-download me-1"></i>অ্যাডমিট কার্ড</a>
                            </div>
                            <hr>
                            <p><strong>নাম:</strong> {{ $admission->name }}</p>
                            <p><strong>পিতা:</strong> {{ $admission->father_name }}</p>
                            <p><strong>ক্লাস:</strong> {{ $admission->desired_class }}</p>
                            <p><strong>তারিখ:</strong> {{ $admission->created_at->format('d M, Y') }}</p>
                            <p><strong>স্ট্যাটাস:</strong>
                                @if($admission->status == 'pending')<span class="badge bg-warning fs-6">⏳ অপেক্ষমান</span>
                                @elseif($admission->status == 'approved')<span class="badge bg-success fs-6">✅
                                    অনুমোদিত</span>
                                @else<span class="badge bg-danger fs-6">❌ প্রত্যাখ্যাত</span>@endif
                            </p>
                            @if($admission->admin_note)
                                <p><strong>মন্তব্য:</strong> {{ $admission->admin_note }}</p>
                            @endif

                            <div class="mt-4 text-center">
                                @if($admission->admit_card_generated_at || $admission->status == 'approved')
                                     <a href="{{ route('public.admission.admit_card', $admission->tracking_no) }}" class="btn btn-primary me-2"><i class="bi bi-file-earmark-person"></i> অ্যাডমিট কার্ড</a>
                                @endif
                                
                                <a href="{{ route('public.admission.download', $admission->tracking_no) }}" class="btn btn-outline-dark"><i class="bi bi-file-earmark-pdf"></i> ফর্ম ডাউনলোড</a>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="text-center mt-4">
                    <a href="{{ route('public.admission') }}" class="btn btn-outline-danger rounded-pill px-4"><i
                            class="bi bi-pencil-square me-1"></i>নতুন আবেদন করুন</a>
                </div>
            </div>
        </div>
    </div>

    @include('partials.public-footer')
</body>

</html>