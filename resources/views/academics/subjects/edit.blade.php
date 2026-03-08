@extends('layouts.admin')
@section('content')
    <h2>বিষয় এডিট করুন</h2>
    <form action="{{ route('admin.subjects.update', $subject->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="academic_class_id" class="form-label">ক্লাস</label>
            <select name="academic_class_id" id="academic_class_id" class="form-select @error('academic_class_id') is-invalid @enderror">
                <option value="">-- ক্লাস নির্বাচন করুন --</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ $subject->academic_class_id == $class->id ? 'selected' : '' }}>
                        {{ $class->name }}
                    </option>
                @endforeach
            </select>
            @error('academic_class_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label for="name" class="form-label">বিষয়ের নাম</label>
            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ $subject->name }}">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label for="subject_code" class="form-label">বিষয় কোড</label>
            <input type="text" name="subject_code" id="subject_code" class="form-control @error('subject_code') is-invalid @enderror" value="{{ $subject->subject_code }}">
            @error('subject_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <button type="submit" class="btn btn-success">আপডেট</button>
    </form>
@endsection