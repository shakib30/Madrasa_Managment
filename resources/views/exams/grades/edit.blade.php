@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h2>গ্রেড এডিট করুন</h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.grades.update', $grade->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            {{-- Grade Name --}}
                            <div class="col-md-6 mb-3">
                                <label for="grade_name" class="form-label">গ্রেডের নাম <span class="text-danger">*</span></label>
                                <input type="text" name="grade_name" id="grade_name" class="form-control @error('grade_name') is-invalid @enderror" value="{{ old('grade_name', $grade->grade_name) }}" required>
                                @error('grade_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Grade Point --}}
                            <div class="col-md-6 mb-3">
                                <label for="grade_point" class="form-label">গ্রেড পয়েন্ট <span class="text-danger">*</span></label>
                                <input type="text" name="grade_point" id="grade_point" class="form-control @error('grade_point') is-invalid @enderror" value="{{ old('grade_point', $grade->grade_point) }}" required>
                                @error('grade_point')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Mark From --}}
                            <div class="col-md-6 mb-3">
                                <label for="mark_from" class="form-label">নম্বর (শুরু) <span class="text-danger">*</span></label>
                                <input type="number" name="mark_from" id="mark_from" class="form-control @error('mark_from') is-invalid @enderror" value="{{ old('mark_from', $grade->mark_from) }}" required>
                                @error('mark_from')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Mark To --}}
                            <div class="col-md-6 mb-3">
                                <label for="mark_to" class="form-label">নম্বর (শেষ) <span class="text-danger">*</span></label>
                                <input type="number" name="mark_to" id="mark_to" class="form-control @error('mark_to') is-invalid @enderror" value="{{ old('mark_to', $grade->mark_to) }}" required>
                                @error('mark_to')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Comment --}}
                            <div class="col-md-12 mb-3">
                                <label for="comment" class="form-label">মন্তব্য (ঐচ্ছিক)</label>
                                <input type="text" name="comment" id="comment" class="form-control" value="{{ old('comment', $grade->comment) }}">
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-end">
                            <a href="{{ route('admin.grades.index') }}" class="btn btn-secondary me-2">বাতিল</a>
                            <button type="submit" class="btn btn-primary">আপডেট করুন</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection