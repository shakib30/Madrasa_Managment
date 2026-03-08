<div class="tab-pane fade" id="result" role="tabpanel">
    @foreach($examResults as $year => $examsInYear)
        <div class="exam-year-block" data-year="{{ $year }}">
            <h5 class="text-white bg-secondary p-2 rounded mt-3"><i class="bi bi-calendar3"></i> শিক্ষাবর্ষ: {{ $year }}</h5>
            
            @foreach($examsInYear as $examName => $marks)
                <div class="card mb-3 border shadow-sm">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <strong><i class="bi bi-journal-bookmark"></i> {{ $examName }}</strong>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm mb-0 table-striped">
                            <thead>
                                <tr>
                                    <th>বিষয়</th>
                                    <th class="text-end">প্রাপ্ত নম্বর</th>
                                    <th class="text-center">গ্রেড</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0; @endphp
                                @foreach($marks as $mark)
                                <tr>
                                    <td>{{ $mark->subject->name }}</td>
                                    <td class="text-end">{{ $mark->total_mark }}</td>
                                    <td class="text-center">
                                        @if($mark->total_mark >= 80) A+
                                        @elseif($mark->total_mark >= 70) A
                                        @elseif($mark->total_mark >= 60) A-
                                        @elseif($mark->total_mark >= 50) B
                                        @elseif($mark->total_mark >= 40) C
                                        @elseif($mark->total_mark >= 33) D
                                        @else <span class="text-danger fw-bold">F</span>
                                        @endif
                                    </td>
                                </tr>
                                @php $total += $mark->total_mark; @endphp
                                @endforeach
                                <tr class="table-active fw-bold">
                                    <td>মোট নম্বর</td>
                                    <td class="text-end">{{ $total }}</td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        </div>
    @endforeach

    @if($examResults->isEmpty())
        <div class="alert alert-warning text-center mt-3">কোনো পরীক্ষার ফলাফল পাওয়া যায়নি।</div>
    @endif
</div>