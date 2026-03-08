@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>গ্রেড সিস্টেম</h3>
            <a href="{{ route('admin.grades.create') }}" class="btn btn-primary">নতুন গ্রেড যোগ করুন</a>
        </div>
        <div class="card-body">
            @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>গ্রেডের নাম</th>
                            <th>গ্রেড পয়েন্ট</th>
                            <th>নম্বরের পরিসর (Mark Range)</th>
                            <th>মন্তব্য</th>
                            <th>অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($grades as $grade)
                        <tr>
                            <td>{{ $grade->grade_name }}</td>
                            <td>{{ $grade->grade_point }}</td>
                            <td>{{ $grade->mark_from }} - {{ $grade->mark_to }}</td>
                            <td>{{ $grade->comment }}</td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('admin.grades.edit', $grade->id) }}" class="btn btn-sm btn-primary">এডিট</a>
                                    <form action="{{ route('admin.grades.destroy', $grade->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" style="border-top-left-radius: 0; border-bottom-left-radius: 0;">ডিলিট</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center">No grades found. Please add some.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection