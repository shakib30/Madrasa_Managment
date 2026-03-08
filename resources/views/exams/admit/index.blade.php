@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="card shadow-sm border-0 mx-auto" style="max-width: 600px;">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">এডমিট কার্ড প্রিন্ট করুন</h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.exam.admit.print') }}" method="GET" target="_blank">
                
                <div class="mb-3">
                    <label class="form-label">পরীক্ষা নির্বাচন করুন</label>
                    <select name="exam_id" class="form-select" required>
                        <option value="">-- নির্বাচন করুন --</option>
                        @foreach($exams as $exam)
                            <option value="{{ $exam->id }}">{{ $exam->name }} ({{ $exam->academic_year }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label">ক্লাস</label>
                    <select name="academic_class_id" class="form-select" required>
                        <option value="">-- নির্বাচন করুন --</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-printer"></i> এডমিট কার্ড জেনারেট করুন
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
