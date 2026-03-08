@extends('layouts.admin')
@section('content')
    <h2>নতুন সেকশন যোগ করুন</h2>
    <form action="{{ route('admin.sections.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="academic_class_id" class="form-label">ক্লাস</label>
            <select name="academic_class_id" id="academic_class_id" class="form-select @error('academic_class_id') is-invalid @enderror">
                <option value="">-- ক্লাস নির্বাচন করুন --</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                @endforeach
            </select>
            @error('academic_class_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label for="name" class="form-label">সেকশনের নাম</label>
            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <button type="submit" class="btn btn-success">সাবমিট</button>
    </form>
@endsection