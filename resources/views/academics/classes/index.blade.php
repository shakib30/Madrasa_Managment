@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>ক্লাসের তালিকা</h2>
        <a href="{{ route('admin.classes.create') }}" class="btn btn-primary">নতুন ক্লাস যোগ করুন</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>ক্লাসের নাম</th>
                <th>স্ট্যাটাস</th>
                <th>অ্যাকশন</th>
            </tr>
        </thead>
        <tbody>
            @forelse($classes as $class)
            <tr>
                <td>{{ $class->id }}</td>
                <td>{{ $class->name }}</td>
                <td>{{ $class->status ? 'Active' : 'Inactive' }}</td>
                <td>
                    <form action="{{ route('admin.classes.destroy', $class->id) }}" method="POST">
                        <a href="{{ route('admin.classes.edit', $class->id) }}" class="btn btn-warning btn-sm">এডিট</a>
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">ডিলিট</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">No classes found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    {{ $classes->links() }}
@endsection