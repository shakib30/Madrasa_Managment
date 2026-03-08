<!DOCTYPE html>
<html lang="bn">

<head>
    <title>স্টাফ আবেদন ট্র্যাক করুন</title>
    @include('partials.public-head')
</head>

<body style="background:var(--light);">
    @include('partials.public-navbar')

    <div class="page-header">
        <h1><i class="bi bi-search me-2"></i>চাকরি/নিয়োগ আবেদন ট্র্যাক করুন</h1>
        <p>আপনার ট্র্যাকিং নম্বর দিয়ে আবেদনের অবস্থা জানুন</p>
    </div>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <form action="{{ route('public.staff_recruitment.track.search') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="bi bi-upc-scan me-1"></i>ট্র্যাকিং
                                    নম্বর</label>
                                <input type="text" name="tracking_no" class="form-control form-control-lg rounded-3"
                                    required placeholder="OFFLINE-XXXX-XXXXXX"
                                    value="{{ old('tracking_no', $request->tracking_no ?? '') }}">
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-3 fw-bold"><i
                                    class="bi bi-search me-2"></i>খুঁজুন</button>
                        </form>
                    </div>
                </div>

                @if(isset($application))
                    <div class="card border-0 shadow-sm rounded-4 mt-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3" style="color:var(--primary);"><i
                                    class="bi bi-file-earmark-text me-2"></i>আবেদনের বিবরণ</h5>
                            <hr>
                            <p><strong>নাম:</strong> {{ $application->name }}</p>
                            <p><strong>মোবাইল:</strong> {{ $application->phone }}</p>
                            <p><strong>পদবী:</strong> {{ $application->designation }}</p>
                            <p><strong>তারিখ:</strong> {{ $application->created_at->format('d M, Y') }}</p>
                            <p><strong>স্ট্যাটাস:</strong>
                                @if(strtolower($application->status) == 'pending')<span class="badge bg-warning text-dark">⏳
                                    পেন্ডিং</span>
                                @elseif(strtolower($application->status) == 'approved')<span class="badge bg-success">✅
                                    অনুমোদিত</span>
                                @elseif(strtolower($application->status) == 'rejected')<span class="badge bg-danger">❌
                                    বাতিল</span>
                                @else <span class="badge bg-secondary">{{ ucfirst($application->status) }}</span> @endif
                            </p>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger mt-3 text-center">
                        <i class="bi bi-exclamation-triangle me-2"></i> {{ session('error') }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    @include('partials.public-footer')
</body>

</html>