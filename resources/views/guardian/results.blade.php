@extends('layouts.guardian')
@section('title', 'ফলাফল - গার্ডিয়ান পোর্টাল')

@section('content')
    <div class="container-fluid p-0">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
            <h4 class="fw-bold text-dark mb-0"><i class="bi bi-award text-primary me-2"></i>একাডেমিক ফলাফল</h4>

            <div class="d-flex gap-2">
                <form action="{{ route('guardian.results') }}" method="GET" class="d-flex gap-2">
                    <select name="student_id" class="form-select border-primary fw-bold" onchange="this.form.submit()">
                        @foreach($students as $navStudent)
                            <option value="{{ $navStudent->id }}" {{ $selectedStudent->id == $navStudent->id ? 'selected' : '' }}>
                                {{ $navStudent->name }}
                            </option>
                        @endforeach
                    </select>
                    @if($exams->isNotEmpty())
                        <select name="exam_id" class="form-select border-primary" onchange="this.form.submit()">
                            @foreach($exams as $exam)
                                <option value="{{ $exam->id }}" {{ isset($selectedExam) && $selectedExam->id == $exam->id ? 'selected' : '' }}>
                                    {{ $exam->name }}
                                </option>
                            @endforeach
                        </select>
                    @endif
                </form>
            </div>
        </div>

        @if(isset($selectedExam) && $marks->isNotEmpty())
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="fw-bold mb-0 text-primary">{{ $selectedExam->name }}</h5>
                            <small class="text-muted">সেশন: {{ $selectedExam->session ?? date('Y') }}</small>
                        </div>
                        <div class="text-end">
                            <h4 class="fw-bold mb-0 text-dark">{{ $obtainedMarks }}</h4>
                            <small class="text-muted">মোট প্রাপ্ত নম্বর</small>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead class="bg-light text-uppercase small text-muted">
                                <tr>
                                    <th class="ps-4 py-3">বিষয়</th>
                                    <th class="text-center">লিখিত</th>
                                    <th class="text-center">মৌখিক/অন্যান্য</th>
                                    <th class="text-end pe-4">মোট</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($marks as $mark)
                                    <tr>
                                        <td class="ps-4 fw-medium">{{ $mark->subject->name ?? 'N/A' }}</td>
                                        <td class="text-center">{{ $mark->written_mark ?? '-' }}</td>
                                        <td class="text-center">
                                            {{ ($mark->practical_mark + $mark->assignment_mark) > 0 ? ($mark->practical_mark + $mark->assignment_mark) : '-' }}
                                        </td>
                                        <td class="text-end pe-4 fw-bold text-dark">{{ $mark->total_mark }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-light">
                                <tr>
                                    <td colspan="3" class="ps-4 fw-bold text-end">সর্বমোট</td>
                                    <td class="text-end pe-4 fw-bold text-primary fs-5">{{ $obtainedMarks }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div class="text-center pt-3">
                <button class="btn btn-outline-secondary" onclick="window.print()"><i class="bi bi-printer me-2"></i>প্রিন্ট
                    করুন</button>
            </div>
        @elseif($exams->isEmpty())
            <div class="alert alert-warning py-5 text-center">
                <i class="bi bi-clipboard-x fs-1 mb-3 d-block"></i>
                <h5>কোনো পরীক্ষার ফলাফল পাওয়া যায়নি</h5>
                <p class="mb-0">এই শিক্ষার্থীর জন্য এখনো কোনো ফলাফল প্রকাশিত হয়নি।</p>
            </div>
        @else
            <div class="alert alert-info py-5 text-center">
                <i class="bi bi-info-circle fs-1 mb-3 d-block"></i>
                <h5>পরীক্ষা নির্বাচন করুন</h5>
                <p>ফলাফল দেখতে উপরে ড্রপডাউন থেকে একটি পরীক্ষা নির্বাচন করুন।</p>
            </div>
        @endif
    </div>
@endsection