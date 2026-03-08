<div class="tab-pane fade" id="attendance" role="tabpanel">
    
    {{-- ১. জেনারেল হাজিরা পরিসংখ্যান --}}
    <h5 class="text-primary border-bottom pb-2"><i class="bi bi-calendar-check"></i> দৈনিক হাজিরা (General)</h5>
    <div class="row mb-4 text-center">
        <div class="col-3">
            <div class="border rounded p-2 bg-success text-white">
                <h4 class="mb-0">{{ $student->attendances->whereNull('subject_id')->where('status', 'present')->count() }}</h4>
                <small>উপস্থিত</small>
            </div>
        </div>
        <div class="col-3">
            <div class="border rounded p-2 bg-danger text-white">
                <h4 class="mb-0">{{ $student->attendances->whereNull('subject_id')->where('status', 'absent')->count() }}</h4>
                <small>অনুপস্থিত</small>
            </div>
        </div>
        {{-- ... late & total ... --}}
    </div>

    {{-- ২. বিষয়ভিত্তিক হাজিরা রিপোর্ট (New Feature) --}}
    <h5 class="text-primary border-bottom pb-2 mt-4"><i class="bi bi-book"></i> বিষয়ভিত্তিক উপস্থিতি</h5>
    <div class="table-responsive mb-4">
        <table class="table table-sm table-bordered text-center">
            <thead class="table-light">
                <tr>
                    <th>বিষয়</th>
                    <th>মোট ক্লাস</th>
                    <th>উপস্থিত</th>
                    <th>অনুপস্থিত</th>
                    <th>হার (%)</th>
                </tr>
            </thead>
            <tbody>
                @php
                    // বিষয় অনুযায়ী হাজিরা গ্রুপ করা
                    $subjectWise = $student->attendances->whereNotNull('subject_id')->groupBy('subject_id');
                @endphp

                @foreach($subjectWise as $subId => $records)
                    @php
                        $total = $records->count();
                        $present = $records->where('status', 'present')->count();
                        $absent = $records->where('status', 'absent')->count();
                        $percent = $total > 0 ? round(($present / $total) * 100) : 0;
                        $subjectName = $records->first()->subject->name ?? 'Unknown';
                    @endphp
                    <tr>
                        <td class="text-start fw-bold">{{ $subjectName }}</td>
                        <td>{{ $total }}</td>
                        <td class="text-success">{{ $present }}</td>
                        <td class="text-danger">{{ $absent }}</td>
                        <td>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-success" style="width: {{ $percent }}%">{{ $percent }}%</div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- ৩. বিস্তারিত লগ (Scrollable) --}}
    <h5 class="text-muted mt-4">বিস্তারিত লগ</h5>
    <div class="history-table-container">
        <table class="table table-sm table-hover mb-0" id="attendanceTable">
            <thead class="table-light sticky-top">
                <tr>
                    <th>তারিখ</th>
                    <th>ধরন / বিষয়</th>
                    <th>স্ট্যাটাস</th>
                </tr>
            </thead>
            <tbody>
                @foreach($student->attendances as $att)
                <tr class="filterable-row" data-year="{{ \Carbon\Carbon::parse($att->attendance_date)->format('Y') }}">
                    <td>{{ \Carbon\Carbon::parse($att->attendance_date)->format('d M, Y') }}</td>
                    <td>
                        @if($att->subject)
                            <span class="badge bg-info text-dark">{{ $att->subject->name }}</span>
                        @else
                            <span class="badge bg-secondary">General</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-{{ $att->status == 'present' ? 'success' : ($att->status == 'absent' ? 'danger' : 'warning') }}">
                            {{ ucfirst($att->status) }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>