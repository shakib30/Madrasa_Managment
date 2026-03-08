@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="bi bi-file-earmark-text"></i> সিলেবাস ম্যানেজমেন্ট</h3>
        <a href="{{ route('admin.syllabus.create') }}" class="btn btn-primary">
            <i class="bi bi-upload"></i> সিলেবাস আপলোড করুন
        </a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>শিরোনাম</th>
                            <th>ক্লাস</th>
                            <th>বিষয়</th>
                            <th>একাডেমিক বছর</th>
                            <th>আপলোড করেছেন</th>
                            <th class="text-end">অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($syllabi as $syllabus)
                        <tr>
                            <td>
                                <strong>{{ $syllabus->title }}</strong>
                                @if($syllabus->description)
                                    <br><small class="text-muted">{{ Str::limit($syllabus->description, 50) }}</small>
                                @endif
                            </td>
                            <td>{{ $syllabus->academicClass->name }}</td>
                            <td>{{ $syllabus->subject->name }}</td>
                            <td>{{ $syllabus->academic_year }}</td>
                            <td>{{ $syllabus->uploader->name }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.syllabus.download', $syllabus->id) }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-download"></i> ডাউনলোড
                                </a>
                                <form action="{{ route('admin.syllabus.destroy', $syllabus->id) }}" method="POST" class="d-inline" onsubmit="return confirm('ডিলিট করবেন?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">কোনো সিলেবাস পাওয়া যায়নি</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($syllabi->hasPages())
        <div class="card-footer">
            {{ $syllabi->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
