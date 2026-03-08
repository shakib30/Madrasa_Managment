@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h2>পরীক্ষা এডিট করুন</h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.exams.update', $exam->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        {{-- Exam Name --}}
                        <div class="mb-3">
                            <label for="name" class="form-label">পরীক্ষার নাম <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $exam->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Academic Year --}}
                        <div class="mb-3">
                            <label for="academic_year" class="form-label">শিক্ষাবর্ষ <span class="text-danger">*</span></label>
                            <input type="text" name="academic_year" id="academic_year" class="form-control @error('academic_year') is-invalid @enderror" value="{{ old('academic_year', $exam->academic_year) }}" required>
                            @error('academic_year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            {{-- Start Date --}}
                            <div class="col-md-6 mb-3">
                                <label for="start_date" class="form-label">শুরুর তারিখ <span class="text-danger">*</span></label>
                                <input type="date" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date', $exam->start_date->format('Y-m-d')) }}" required>
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- End Date --}}
                            <div class="col-md-6 mb-3">
                                <label for="end_date" class="form-label">শেষ তারিখ <span class="text-danger">*</span></label>
                                <input type="date" name="end_date" id="end_date" class="form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date', $exam->end_date->format('Y-m-d')) }}" required>
                                @error('end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Status --}}
                        <div class="mb-3 form-check">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" {{ old('is_active', $exam->is_active) ? 'checked' : '' }}>
                            <label for="is_active" class="form-check-label">সক্রিয় (Active)</label>
                        </div>
                        
                        <div class="d-flex justify-content-end">
                            <a href="{{ route('admin.exams.index') }}" class="btn btn-secondary me-2">বাতিল</a>
                            <button type="submit" class="btn btn-primary">আপডেট করুন</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection