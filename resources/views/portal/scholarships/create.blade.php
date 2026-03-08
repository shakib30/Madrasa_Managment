@extends('portal.layout')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold text-secondary">
                        <i class="bi bi-pencil-square me-2"></i>বৃত্তির জন্য আবেদন
                    </h5>
                </div>
                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('portal.scholarships.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Guardian Info Section -->
                        <h6 class="fw-bold text-primary mb-3 border-bottom pb-2">অভিভাবকের তথ্য</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label required">অভিভাবকের নাম <span class="text-danger">*</span></label>
                                <input type="text" name="guardian_name" class="form-control"
                                    value="{{ $student->guardian->name ?? old('guardian_name') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required">অভিভাবকের ফোন নম্বর <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="guardian_phone" class="form-control"
                                    value="{{ $student->guardian->phone ?? old('guardian_phone') }}" required
                                    placeholder="017xxxxxxxx">
                                <div class="form-text text-muted">এই নম্বরে যোগাযোগ করা হবে।</div>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">অভিভাবকের পেশা</label>
                                <input type="text" name="guardian_profession" class="form-control"
                                    value="{{ $student->guardian->occupation ?? old('guardian_profession') }}"
                                    placeholder="যেমন: কৃষি, ব্যবসা...">
                            </div>
                        </div>

                        <!-- Application Info Section -->
                        <h6 class="fw-bold text-primary mb-3 border-bottom pb-2">আবেদনের তথ্য</h6>
                        <div class="mb-3">
                            <label class="form-label">বৃত্তির ধরন <span class="text-danger">*</span></label>
                            <select name="scholarship_id" class="form-select" required>
                                <option value="">নির্বাচন করুন...</option>
                                @foreach($scholarships as $scholarship)
                                    <option value="{{ $scholarship->id }}">{{ $scholarship->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">চাহিদা (টাকা) <span class="text-danger">*</span></label>
                            <input type="number" name="amount_requested" class="form-control" placeholder="কত টাকা প্রয়োজন?"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">আবেদনের কারণ (বিস্তারিত) <span class="text-danger">*</span></label>
                            <textarea name="reason" class="form-control" rows="4"
                                placeholder="কেন বৃত্তির প্রয়োজন বিস্তারিত লিখুন..." required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">প্রয়োজনীয় কাগজপত্র (ছবি/PDF)</label>
                            <input type="file" name="documents[]" class="form-control" multiple accept="image/*,.pdf">
                            <div class="form-text">একসাথে একাধিক ফাইল নির্বাচন করতে পারবেন।</div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <a href="{{ route('portal.scholarships') }}" class="btn btn-light me-md-2">বাতিল</a>
                            <button type="submit" class="btn btn-primary px-4 fw-bold">আবেদন জমা দিন</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection