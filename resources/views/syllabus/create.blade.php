@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="bi bi-upload"></i> সিলেবাস আপলোড করুন</h3>
        <a href="{{ route('admin.syllabus.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> ফিরে যান
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.syllabus.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">ক্লাস *</label>
                                <select name="academic_class_id" class="form-select" required>
                                    <option value="">নির্বাচন করুন</option>
                                    @foreach($classes as $class)
                                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">বিষয় *</label>
                                <select name="subject_id" class="form-select" required>
                                    <option value="">নির্বাচন করুন</option>
                                    @foreach($subjects as $subject)
                                        <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label">শিরোনাম *</label>
                                <input type="text" name="title" class="form-control" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label">বিবরণ</label>
                                <textarea name="description" class="form-control" rows="3"></textarea>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">একাডেমিক বছর *</label>
                                <input type="text" name="academic_year" class="form-control" value="{{ date('Y') }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">ফাইল আপলোড করুন (PDF/DOC) *</label>
                                <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx" required>
                                <small class="text-muted">সর্বোচ্চ সাইজ: 10MB</small>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-upload"></i> আপলোড করুন
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
