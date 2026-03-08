@extends('layouts.admin')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>সেকশনের তালিকা</h2>
        <a href="{{ route('admin.sections.create') }}" class="btn btn-primary">নতুন সেকশন যোগ করুন</a>
    </div>
    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div> @endif
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>সেকশনের নাম</th>
                <th>ক্লাস</th>
                <th>স্ট্যাটাস</th>
                <th>অ্যাকশন</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sections as $section)
                <tr>
                    <td>{{ $sections->firstItem() + $loop->index }}</td>
                    <td>{{ $section->name }}</td>
                    <td>{{ $section->academicClass->name }}</td>
                    <td>{{ $section->status ? 'Active' : 'Inactive' }}</td>
                    <td>
                        <form action="{{ route('admin.sections.destroy', $section->id) }}" method="POST">
                            <a href="{{ route('admin.sections.edit', $section->id) }}" class="btn btn-warning btn-sm">এডিট</a>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure?')">ডিলিট</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No sections found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{ $sections->links() }}
@endsection