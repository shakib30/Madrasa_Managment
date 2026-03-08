@extends('layouts.admin')

@section('content')
    <h2>ক্লাস এডিট করুন</h2>
    <form action="{{ route('admin.classes.update', $class->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">ক্লাসের নাম</label>
            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $class->name) }}">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-success">আপডেট</button>
        <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary">বাতিল</a>
    </form>
@endsection