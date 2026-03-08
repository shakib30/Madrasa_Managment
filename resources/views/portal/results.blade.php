@extends('portal.layout')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-file-earmark-text me-2 text-primary"></i>পরীক্ষার ফলাফল</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('portal.results') }}" method="GET" class="mb-3">
                    <div class="row">
                        <div class="col-md-4">
                            <select name="exam_id" class="form-select" onchange="this.form.submit()">
                                <option value="">সকল পরীক্ষা</option>
                                @foreach($exams as $exam)
                                    <option value="{{ $exam->id }}" {{ request('exam_id') == $exam->id ? 'selected' : '' }}>
                                        {{ $exam->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </form>
                @if($exams->isEmpty())
                    <div class="text-center py-5">
                        <i class="bi bi-journal-x display-1 text-muted"></i>
                        <p class="text-muted mt-3">কোনো পরীক্ষার ফলাফল পাওয়া যায়নি।</p>
                    </div>
                @else
                    <div class="accordion" id="resultsAccordion">
                        @foreach($exams as $index => $exam)
                        <div class="accordion-item border-0 mb-3 shadow-sm rounded overflow-hidden">
                            <h2 class="accordion-header" id="heading{{ $exam->id }}">
                                <button class="accordion-button {{ $index !== 0 ? 'collapsed' : '' }} fw-bold bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $exam->id }}">
                                    {{ $exam->name }} ({{ $exam->academic_year }})
                                </button>
                            </h2>
                            <div id="collapse{{ $exam->id }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" data-bs-parent="#resultsAccordion">
                                <div class="accordion-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-striped mb-0">
                                            <thead class="bg-white">
                                                <tr>
                                                    <th class="ps-4">বিষয়</th>
                                                    <th class="text-center">পূর্ণমান</th>
                                                    <th class="text-center">প্রাপ্ত নম্বর</th>
                                                    <th class="text-center">গ্রেড</th>
                                                    <th class="text-center">পয়েন্ট</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php 
                                                    $totalMarks = 0; 
                                                    $totalObtained = 0;
                                                    $totalPoint = 0;
                                                    $subjectCount = 0;
                                                @endphp
                                                @foreach($exam->marks as $mark)
                                                <tr>
                                                    <td class="ps-4">{{ $mark->subject->name ?? 'N/A' }}</td>
                                                    <td class="text-center">{{ $mark->subject->full_marks ?? 100 }}</td>
                                                    <td class="text-center fw-bold">{{ $mark->obtained_mark }}</td>
                                                    <td class="text-center"><span class="badge bg-primary">{{ $mark->grade }}</span></td>
                                                    <td class="text-center">{{ $mark->grade_point }}</td>
                                                </tr>
                                                @php 
                                                    $totalMarks += ($mark->subject->full_marks ?? 100);
                                                    $totalObtained += $mark->obtained_mark;
                                                    $totalPoint += $mark->grade_point;
                                                    $subjectCount++;
                                                @endphp
                                                @endforeach
                                            </tbody>
                                            <tfoot class="bg-light fw-bold">
                                                <tr>
                                                    <td class="ps-4">মোট</td>
                                                    <td class="text-center">{{ $totalMarks }}</td>
                                                    <td class="text-center">{{ $totalObtained }}</td>
                                                    <td class="text-center" colspan="2">GPA: {{ $subjectCount > 0 ? number_format($totalPoint / $subjectCount, 2) : '0.00' }}</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
