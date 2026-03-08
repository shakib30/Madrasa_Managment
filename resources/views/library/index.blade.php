@extends('layouts.admin')

@section('content')
    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3><i class="bi bi-book"></i> কুতুবখানা (লাইব্রেরি)</h3>
            <div>
                <a href="{{ route('admin.library.issue.create') }}" class="btn btn-warning text-dark me-2">
                    <i class="bi bi-arrow-left-right"></i> কিতাব ইস্যু করুন
                </a>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBookModal">
                    <i class="bi bi-plus-circle"></i> নতুন কিতাব যুক্ত করুন
                </button>
            </div>
        </div>

        <div class="row">
            {{-- Book List --}}
            <div class="col-md-7">
                <div class="card shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">কিতাবের তালিকা</h5>
                        <form action="{{ route('admin.library.index') }}" method="GET" class="d-flex align-items-center">
                            <select name="per_page" class="form-select form-select-sm me-2" onchange="this.form.submit()">
                                @foreach([10, 20, 30, 50, 100, 500, 1000] as $limit)
                                    <option value="{{ $limit }}" {{ request('per_page', 20) == $limit ? 'selected' : '' }}>
                                        {{ $limit }}
                                    </option>
                                @endforeach
                            </select>
                            <input type="text" name="search" class="form-control form-control-sm me-2"
                                placeholder="খুঁজুন..." value="{{ request('search') }}">
                            <button type="submit" class="btn btn-sm btn-dark"><i class="bi bi-search"></i></button>
                        </form>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>কিতাবের নাম</th>
                                    <th>লেখক/ক্যাটাগরি</th>
                                    <th class="text-center">র‍্যাক</th>
                                    <th class="text-center">মজুদ</th>
                                    <th class="text-end">অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($books as $book)
                                    <tr>
                                        <td>
                                            <span class="fw-bold">{{ $book->title }}</span>
                                            @if($book->isbn) <br><small class="text-muted">ISBN: {{ $book->isbn }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $book->author }} <br>
                                            <span class="badge bg-secondary">{{ $book->category }}</span>
                                        </td>
                                        <td class="text-center">{{ $book->rack_no ?? '-' }}</td>
                                        <td class="text-center">
                                            <span class="badge {{ $book->available_qty > 0 ? 'bg-success' : 'bg-danger' }}">
                                                {{ $book->available_qty }} / {{ $book->quantity }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <form action="{{ route('admin.library.destroy', $book->id) }}" method="POST"
                                                onsubmit="return confirm('ডিলিট করবেন?')" class="d-inline">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger"><i
                                                        class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-3 text-muted">কোনো কিতাব পাওয়া যায়নি</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($books->hasPages())
                        <div class="card-footer bg-white border-top-0 py-3 px-4">
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
                                <div class="text-muted small">
                                    <strong>{{ $books->firstItem() }}-{{ $books->lastItem() }}</strong> of
                                    <strong>{{ $books->total() }}</strong>
                                </div>
                                <div>
                                    {{ $books->withQueryString()->links('pagination::bootstrap-5') }}
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Issued Books --}}
            <div class="col-md-5">
                <div class="card shadow-sm border-warning">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0"><i class="bi bi-clock-history"></i> ইস্যুকৃত কিতাব (Active Issues)</h5>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>কিতাব</th>
                                    <th>গ্রহীতা</th>
                                    <th>তারিখ</th>
                                    <th>অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($issuedBooks as $issue)
                                    <tr>
                                        <td>{{ $issue->book->title }}</td>
                                        <td>
                                            @if($issue->student)
                                                {{ $issue->student->name }} <br> <small>Roll: {{ $issue->student->roll_no }}</small>
                                            @else
                                                শিক্ষক/অন্যান্য
                                            @endif
                                        </td>
                                        <td>
                                            {{ \Carbon\Carbon::parse($issue->issue_date)->format('d M') }} <br>
                                            <small class="text-danger">Ret:
                                                {{ $issue->return_date ? \Carbon\Carbon::parse($issue->return_date)->format('d M') : '-' }}</small>
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.library.return', $issue->id) }}" method="POST"
                                                onsubmit="return confirm('কিতাবটি ফেরত নেওয়া হচ্ছে?')">
                                                @csrf
                                                <button class="btn btn-sm btn-success">ফেরত</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-3 text-muted">কোনো ইস্যু নেই</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($issuedBooks->hasPages())
                        <div class="card-footer bg-white border-top-0 py-3 px-4">
                            {{ $issuedBooks->withQueryString()->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Add Book Modal -->
        <div class="modal fade" id="addBookModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">নতুন কিতাব যুক্ত করুন</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('admin.library.store') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label>কিতাবের নাম</label>
                                <input type="text" name="title" class="form-control" required>
                            </div>
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label>লেখক</label>
                                    <input type="text" name="author" class="form-control">
                                </div>
                                <div class="col-6 mb-3">
                                    <label>ক্যাটাগরি</label>
                                    <input type="text" name="category" class="form-control" placeholder="যেমন: ফিকহ">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label>র‍্যাক নং</label>
                                    <input type="text" name="rack_no" class="form-control">
                                </div>
                                <div class="col-6 mb-3">
                                    <label>পরিমাণ (কপি)</label>
                                    <input type="number" name="quantity" class="form-control" value="1" min="1" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label>ISBN (ঐচ্ছিক)</label>
                                <input type="text" name="isbn" class="form-control">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">বন্ধ করুন</button>
                            <button type="submit" class="btn btn-primary">সেভ করুন</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection