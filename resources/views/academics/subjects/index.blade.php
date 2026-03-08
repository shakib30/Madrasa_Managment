@extends('layouts.admin')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>বিষয়ের তালিকা</h2>
        <a href="{{ route('admin.subjects.create') }}" class="btn btn-primary">নতুন বিষয় যোগ করুন</a>
    </div>
    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div> @endif
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>বিষয়ের নাম</th>
                <th>বিষয় কোড</th>
                <th>ক্লাস</th>
                <th>স্ট্যাটাস</th>
                <th>অ্যাকশন</th>
            </tr>
        </thead>
        <tbody>
            @forelse($subjects as $subject)
                <tr>
                    <td>{{ $subjects->firstItem() + $loop->index }}</td>
                    <td>{{ $subject->name }}</td>
                    <td>{{ $subject->subject_code }}</td>
                    <td>{{ $subject->academicClass->name }}</td>
                    <td>{{ $subject->status ? 'Active' : 'Inactive' }}</td>
                    <td>
                        <form action="{{ route('admin.subjects.destroy', $subject->id) }}" method="POST">
                            <a href="{{ route('admin.subjects.edit', $subject->id) }}" class="btn btn-warning btn-sm">এডিট</a>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure?')">ডিলিট</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No subjects found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{ $subjects->links() }}
@endsection