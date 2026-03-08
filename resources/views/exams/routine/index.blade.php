@extends('layouts.admin')

@section('content')
    <div class="container-fluid p-0">
        <div class="row mb-4">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h3 class="fw-bold text-dark">পরীক্ষার রুটিন</h3>
                <a href="{{ route('admin.exam.routine.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-2"></i>নতুন রুটিন তৈরি করুন
                </a>
            </div>
        </div>

        {{-- Filter Section --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0 text-muted"><i class="bi bi-funnel me-2"></i>ফিল্টার করুন</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.exam.routine.index') }}" method="GET">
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
                        <div class="col-md-2">
                            <label class="form-label">পেইজ</label>
                            <select name="per_page" class="form-select">
                                @foreach([10, 20, 30, 50, 100, 500, 1000] as $limit)
                                    <option value="{{ $limit }}" {{ request('per_page', 20) == $limit ? 'selected' : '' }}>
                                        {{ $limit }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-search me-1"></i>খুঁজুন
                                </button>
                                <a href="{{ route('admin.exam.routine.index') }}" class="btn btn-secondary w-100">
                                    <i class="bi bi-arrow-clockwise me-1"></i>রিসেট
                                </a>
                            </div>
                        </div>

                        @if(request('exam_id') && request('academic_class_id') && $routines->count() > 0)
                            <button type="button" class="btn btn-success ms-2" onclick="printRoutine()">
                                <i class="bi bi-printer me-1"></i>প্রিন্ট করুন
                            </button>
                        @endif
                    </div>
            </div>
            </form>
        </div>
    </div>

    {{-- Routine Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            @if($routines->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-calendar-x display-1 text-muted"></i>
                    <p class="text-muted mt-3">কোনো রুটিন পাওয়া যায়নি। দয়া করে ফিল্টার চেক করুন অথবা নতুন রুটিন তৈরি করুন।</p>
                </div>
            @else
                <div class="table-responsive" id="printableArea">
                    <div class="d-none d-print-block text-center mb-4">
                        <h2>মাদ্রাসা ম্যানেজমেন্ট সিস্টেম</h2>
                        <h4>পরীক্ষার রুটিন</h4>
                        @if(request('exam_id'))
                            <p class="mb-0"><strong>পরীক্ষা:</strong> {{ $exams->find(request('exam_id'))->name }}</p>
                        @endif
                        @if(request('academic_class_id'))
                            <p class="mb-0"><strong>ক্লাস:</strong> {{ $classes->find(request('academic_class_id'))->name }}</p>
                        @endif
                    </div>

                    <table class="table table-bordered table-hover align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>তারিখ</th>
                                <th>বার</th>
                                <th>সময়</th>
                                <th>বিষয়</th>
                                <th>ক্লাস</th>
                                <th>রুম</th>
                                <th class="d-print-none">পরীক্ষা</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($routines as $routine)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($routine->date)->format('d M, Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($routine->date)->format('l') }}</td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($routine->start_time)->format('h:i A') }} -
                                        {{ \Carbon\Carbon::parse($routine->end_time)->format('h:i A') }}
                                    </td>
                                    <td class="fw-bold">{{ $routine->subject->name ?? 'N/A' }}</td>
                                    <td>{{ $routine->class->name ?? 'N/A' }}</td>
                                    <td>{{ $routine->room_number ?? '-' }}</td>
                                    <td class="d-print-none">{{ $routine->exam->name ?? 'N/A' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($routines->hasPages())
                    <div class="mt-4 border-top pt-3">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                            <div class="text-muted small">
                                দেখানো হচ্ছে <strong>{{ $routines->firstItem() ?? 0 }}</strong> থেকে <strong>{{ $routines->lastItem() ?? 0 }}</strong> সর্বমোট <strong>{{ $routines->total() }}</strong> টি রেকর্ডের মধ্যে।
                            </div>
                            <div class="d-print-none">
                                {{ $routines->appends(request()->query())->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </div>
    </div>

    <script>
        function printRoutine() {
            var printContents = document.getElementById('printableArea').innerHTML;
            var originalContents = document.body.innerHTML;

            document.body.innerHTML = printContents;

            window.print();

            document.body.innerHTML = originalContents;
            window.location.reload(); // Reload to restore event listeners
        }
    </script>

    <style>
        @media print {
            body * {
                visibility: hidden;
            }

            #printableArea,
            #printableArea * {
                visibility: visible;
            }

            #printableArea {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }

            .d-print-none {
                display: none !important;
            }

            .d-print-block {
                display: block !important;
            }
        }
    </style>
@endsection