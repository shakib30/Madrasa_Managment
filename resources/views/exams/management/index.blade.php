@extends('layouts.admin')

@section('content')
    <div class="container">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3>পরীক্ষা ব্যবস্থাপনা</h3>
                <div class="d-flex align-items-center gap-2">
                    <form action="{{ route('admin.exams.index') }}" method="GET" class="d-flex align-items-center gap-2">
                        <label class="small fw-bold text-nowrap mb-0">পেইজ:</label>
                        <select name="per_page" class="form-select form-select-sm" onchange="this.form.submit()">
                            @foreach([10, 20, 30, 50, 100, 500, 1000] as $limit)
                                <option value="{{ $limit }}" {{ request('per_page', 20) == $limit ? 'selected' : '' }}>
                                    {{ $limit }}</option>
                            @endforeach
                        </select>
                    </form>
                    <a href="{{ route('admin.exams.create') }}" class="btn btn-primary">নতুন পরীক্ষা যোগ করুন</a>
                </div>
            </div>
            <div class="card-body">
                @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div> @endif
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>পরীক্ষার নাম</th>
                                <th>শিক্ষাবর্ষ</th>
                                <th>শুরুর তারিখ</th>
                                <th>শেষ তারিখ</th>
                                <th>স্ট্যাটাস</th>
                                <th>অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($exams as $exam)
                                <tr>
                                    <td>{{ $exam->name }}</td>
                                    <td>{{ $exam->academic_year }}</td>
                                    <td>{{ $exam->start_date->format('d M, Y') }}</td>
                                    <td>{{ $exam->end_date->format('d M, Y') }}</td>
                                    <td>
                                        @if($exam->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('admin.exams.edit', $exam->id) }}"
                                                class="btn btn-sm btn-primary">এডিট</a>
                                            <form action="{{ route('admin.exams.destroy', $exam->id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                    style="border-top-left-radius: 0; border-bottom-left-radius: 0;">ডিলিট</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No exams found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @if($exams->hasPages())
                        <div class="mt-4 border-top pt-3">
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                                <div class="text-muted small">
                                    দেখানো হচ্ছে <strong>{{ $exams->firstItem() ?? 0 }}</strong> থেকে
                                    <strong>{{ $exams->lastItem() ?? 0 }}</strong> সর্বমোট
                                    <strong>{{ $exams->total() }}</strong> টি রেকর্ডের মধ্যে।
                                </div>
                                <div>
                                    {{ $exams->appends(request()->query())->links('pagination::bootstrap-5') }}
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection