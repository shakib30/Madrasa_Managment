@extends('layouts.admin')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="fw-bold text-dark">রুম আপডেট করুন</h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.seat-plan.index') }}">Seat Plan</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('admin.seat-plan.update', $seatPlan->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">পরীক্ষা <span class="text-danger">*</span></label>
                            <select name="exam_id" class="form-select @error('exam_id') is-invalid @enderror" required>
                                <option value="">-- পরীক্ষা সিলেক্ট করুন --</option>
                                @foreach($exams as $exam)
                                    <option value="{{ $exam->id }}" {{ ($seatPlan->exam_id == $exam->id || old('exam_id') == $exam->id) ? 'selected' : '' }}>
                                        {{ $exam->name }} ({{ $exam->academic_year }})
                                    </option>
                                @endforeach
                            </select>
                            @error('exam_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">ক্লাস <span class="text-danger">*</span></label>
                            <select name="academic_class_id" class="form-select @error('academic_class_id') is-invalid @enderror" required>
                                <option value="">-- ক্লাস সিলেক্ট করুন --</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}" {{ ($seatPlan->academic_class_id == $class->id || old('academic_class_id') == $class->id) ? 'selected' : '' }}>
                                        {{ $class->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('academic_class_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">রুম নম্বর <span class="text-danger">*</span></label>
                            <input type="text" name="room_number" class="form-control @error('room_number') is-invalid @enderror" 
                                   value="{{ old('room_number', $seatPlan->room_number) }}" placeholder="যেমন: Room-1, A-101" required>
                            @error('room_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">শুরুর রোল <span class="text-danger">*</span></label>
                                <input type="number" name="start_roll" class="form-control @error('start_roll') is-invalid @enderror" 
                                       value="{{ old('start_roll', $seatPlan->start_roll) }}" min="1" required>
                                @error('start_roll')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">শেষ রোল <span class="text-danger">*</span></label>
                                <input type="number" name="end_roll" class="form-control @error('end_roll') is-invalid @enderror" 
                                       value="{{ old('end_roll', $seatPlan->end_roll) }}" min="1" required>
                                @error('end_roll')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            শুরুর রোল অবশ্যই শেষ রোলের থেকে ছোট বা সমান হতে হবে।
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.seat-plan.index') }}" class="btn btn-secondary">বাতিল করুন</a>
                            <button type="submit" class="btn btn-primary">আপডেট করুন</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
