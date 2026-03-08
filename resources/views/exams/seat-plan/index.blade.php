@extends('layouts.admin')

@section('content')
    <div class="container-fluid p-0">
        <div class="row mb-4">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h3 class="fw-bold text-dark">পরীক্ষার রুম ম্যানেজমেন্ট</h3>
                <a href="{{ route('admin.seat-plan.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-2"></i>রুম যুক্ত করুন
                </a>
            </div>
        </div>

        {{-- Filter Section --}}
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white border-0">
                <button class="btn btn-link text-decoration-none text-dark fw-semibold" type="button"
                    data-bs-toggle="collapse" data-bs-target="#filterSection">
                    <i class="bi bi-funnel me-2"></i>ফিল্টার করুন
                </button>
            </div>
            <div class="collapse {{ request()->hasAny(['exam_id', 'academic_class_id']) ? 'show' : '' }}"
                id="filterSection">
                <div class="card-body">
                    <form action="{{ route('admin.seat-plan.index') }}" method="GET">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label">পরীক্ষা নির্বাচন করুন</label>
                                <select name="exam_id" class="form-select">
                                    <option value="">সব পরীক্ষা</option>
                                    @foreach($exams as $exam)
                                        <option value="{{ $exam->id }}" {{ request('exam_id') == $exam->id ? 'selected' : '' }}>
                                            {{ $exam->name }} ({{ $exam->academic_year }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">ক্লাস নির্বাচন করুন</label>
                                <select name="academic_class_id" class="form-select">
                                    <option value="">সব ক্লাস</option>
                                    @foreach($classes as $class)
                                        <option value="{{ $class->id }}" {{ request('academic_class_id') == $class->id ? 'selected' : '' }}>
                                            {{ $class->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">পেইজ</label>
                                <select name="per_page" class="form-select">
                                    @foreach([10, 20, 30, 50, 100, 500, 1000] as $limit)
                                        <option value="{{ $limit }}" {{ request('per_page', 20) == $limit ? 'selected' : '' }}>
                                            {{ $limit }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-5">
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="bi bi-search me-1"></i>ফিল্টার করুন
                                </button>
                                <a href="{{ route('admin.seat-plan.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-clockwise me-1"></i>রিসেট
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        @if(request('exam_id') && request('academic_class_id'))
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#autoAssignModal">
                        <i class="bi bi-magic me-2"></i>Auto-Assign Students
                    </button>
                    <span class="text-muted ms-3">
                        <i class="bi bi-info-circle me-1"></i>Automatically distribute students to rooms
                    </span>
                </div>
            </div>
        @endif

        {{-- Seat Plans Table --}}
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                @if($seatPlans->isEmpty())
                    <div class="text-center py-5">
                        <i class="bi bi-inbox display-1 text-muted"></i>
                        <p class="text-muted mt-3">কোনো রুম সেটআপ নেই। উপরে ফিল্টার করে পরীক্ষা এবং ক্লাস সিলেক্ট করুন অথবা রুম
                            যুক্ত করুন।</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th>পরীক্ষা</th>
                                    <th>ক্লাস</th>
                                    <th>রুম নম্বর</th>
                                    <th>শুরুর রোল</th>
                                    <th>শেষ রোল</th>
                                    <th>মোট ছাত্র</th>
                                    <th>অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($seatPlans as $plan)
                                    <tr>
                                        <td>{{ $plan->exam->name ?? 'N/A' }}</td>
                                        <td>{{ $plan->class->name ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-primary">{{ $plan->room_number }}</span>
                                        </td>
                                        <td>{{ $plan->start_roll }}</td>
                                        <td>{{ $plan->end_roll }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ $plan->end_roll - $plan->start_roll + 1 }}</span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('admin.seat-plan.edit', $plan->id) }}"
                                                    class="btn btn-outline-primary" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('admin.seat-plan.destroy', $plan->id) }}" method="POST"
                                                    class="d-inline" onsubmit="return confirm('আপনি কি নিশ্চিত?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger" title="Delete">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($seatPlans->hasPages())
                        <div class="mt-4 border-top pt-3">
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                                <div class="text-muted small">
                                    দেখানো হচ্ছে <strong>{{ $seatPlans->firstItem() ?? 0 }}</strong> থেকে
                                    <strong>{{ $seatPlans->lastItem() ?? 0 }}</strong> সর্বমোট
                                    <strong>{{ $seatPlans->total() }}</strong> টি রেকর্ডের মধ্যে।
                                </div>
                                <div>
                                    {{ $seatPlans->appends(request()->query())->links('pagination::bootstrap-5') }}
                                </div>
                            </div>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>

    {{-- Auto-Assign Modal --}}
    <div class="modal fade" id="autoAssignModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('admin.seat-plan.auto-assign') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title">Auto-Assign Students to Rooms</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">পরীক্ষা <span class="text-danger">*</span></label>
                            <select name="exam_id" class="form-select" required>
                                <option value="">-- পরীক্ষা সিলেক্ট করুন --</option>
                                @foreach($exams as $exam)
                                    <option value="{{ $exam->id }}" {{ request('exam_id') == $exam->id ? 'selected' : '' }}>
                                        {{ $exam->name }} ({{ $exam->academic_year }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">ক্লাস <span class="text-danger">*</span></label>
                            <select name="academic_class_id" class="form-select" required>
                                <option value="">-- ক্লাস সিলেক্ট করুন --</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}" {{ request('academic_class_id') == $class->id ? 'selected' : '' }}>
                                        {{ $class->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">প্রতি রুমে ছাত্র সংখ্যা</label>
                            <input type="number" name="students_per_room" class="form-control" value="30" min="1" max="100">
                            <small class="text-muted">Default: 30 students per room</small>
                        </div>
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            এই ক্লাস এবং পরীক্ষার জন্য পূর্বের সব room assignment মুছে যাবে।
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">বন্ধ করুন</button>
                        <button type="submit" class="btn btn-success">Auto-Assign করুন</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                alert('{{ session('success') }}');
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                alert('{{ session('error') }}');
            });
        </script>
    @endif
@endsection