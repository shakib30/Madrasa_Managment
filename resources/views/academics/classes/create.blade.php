@extends('layouts.admin')

@section('content')
    <h2>নতুন ক্লাস যোগ করুন</h2>
    <form action="{{ route('admin.classes.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">ক্লাসের নাম</label>
            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-success">সাবমিট</button>
        <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary">বাতিল</a>
    </form>
@endsection