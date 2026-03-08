@extends('layouts.guardian')
@section('title', 'আচরণ ও শৃঙ্খলা')

@section('content')
    <div class="container-fluid px-0">
        <div class="row mb-4">
            <div class="col-12">
                <h4 class="mb-0 text-primary fw-bold"><i class="bi bi-exclamation-triangle"></i> আচরণ ও শৃঙ্খলা রেকর্ড</h4>
                <p class="text-muted small">আপনার সন্তানের আচরণের রেকর্ড দেখুন</p>
            </div>
        </div>

        {{-- Student Selector (If multiple children) --}}
        @if($students->count() > 1)
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-body py-2">
                    <form action="{{ route('guardian.discipline') }}" method="GET" class="d-flex align-items-center">
                        <label class="me-2 fw-bold text-muted small">সন্তান নির্বাচন করুন:</label>
                        <select name="student_id"
                            class="form-select form-select-sm w-auto border-0 bg-light fw-bold text-primary"
                            onchange="this.form.submit()">
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ $selectedStudent->id == $student->id ? 'selected' : '' }}>
                                    {{ $student->name }} (Roll: {{ $student->roll_no }})
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="bg-light text-muted small text-uppercase">
                            <tr>
                                <th class="ps-4">তারিখ</th>
                                <th>ধরন</th>
                                <th>কারণ</th>
                                <th>বিস্তারিত</th>
                                <th>পদক্ষেপ</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            @forelse($records as $record)
                                @php
                                    $badgeClass = match ($record->type) {
                                        'reward' => 'success',
                                        'warning' => 'warning',
                                        'punishment' => 'danger',
                                        default => 'secondary'
                                    };
                                    $typeText = match ($record->type) {
                                        'reward' => 'পুরস্কার',
                                        'warning' => 'সতর্কতা',
                                        'punishment' => 'শাস্তি',
                                        'note' => 'নোট',
                                        default => ucfirst($record->type)
                                    };
                                @endphp
                                <tr>
                                    <td class="ps-4 text-nowrap">{{ \Carbon\Carbon::parse($record->date)->format('d M, Y') }}
                                    </td>
                                    <td><span
                                            class="badge bg-{{ $badgeClass }} bg-opacity-10 text-{{ $badgeClass }} px-3 py-2 rounded-pill">{{ $typeText }}</span>
                                    </td>
                                    <td class="fw-bold text-dark">{{ $record->title }}</td>
                                    <td class="text-muted small" style="max-width: 300px;">{{ $record->description }}</td>
                                    <td>{{ $record->action_taken ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <div class="d-flex flex-column align-items-center">
                                            <i class="bi bi-check-circle fs-1 text-light mb-2"
                                                style="font-size: 3rem !important;"></i>
                                            <p class="mb-0">আলহামদুলিল্লাহ! কোনো নেতিবাচক রেকর্ড নেই।</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($records->hasPages())
                <div class="card-footer bg-white border-0 py-3">
                    {{ $records->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection