@extends('layouts.guardian')
@section('title', 'তারবিয়াহ ও আমল - গার্ডিয়ান পোর্টাল')

@section('content')
    <div class="container-fluid p-0">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
            <h4 class="fw-bold text-dark mb-0"><i class="bi bi-heart-pulse text-primary me-2"></i>তারবিয়াহ ও আমল</h4>

            <div class="d-flex gap-2">
                <form action="{{ route('guardian.tarbiyah') }}" method="GET" class="d-flex gap-2">
                    <select name="student_id" class="form-select border-primary fw-bold" onchange="this.form.submit()">
                        @foreach($students as $navStudent)
                            <option value="{{ $navStudent->id }}" {{ $selectedStudent->id == $navStudent->id ? 'selected' : '' }}>
                                {{ $navStudent->name }}
                            </option>
                        @endforeach
                    </select>
                    <input type="date" name="date" class="form-control border-primary" value="{{ $date->format('Y-m-d') }}"
                        onchange="this.form.submit()">
                </form>
            </div>
        </div>

        <!-- Stats for the day -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 fw-bold">{{ $date->format('d M, Y') }} - দৈনিক আমলনামা</div>
            <div class="card-body p-0">
                @if($activities->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead class="bg-light text-uppercase small text-muted">
                                <tr>
                                    <th class="ps-4 py-3">আমলের নাম</th>
                                    <th class="text-center">স্ট্যাটাস/রেটিং</th>
                                    <th class="text-end pe-4">মন্তব্য</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($activities as $activity)
                                    <tr>
                                        <td class="ps-4 fw-medium">{{ $activity->detail ?? 'N/A' }}</td>
                                        <td class="text-center">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i
                                                    class="bi bi-star-fill {{ $i <= $activity->rating ? 'text-warning' : 'text-muted opacity-25' }}"></i>
                                            @endfor
                                        </td>
                                        <td class="text-end pe-4 small text-muted">{{ $activity->teacher_comment ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="py-5 text-center text-muted">
                        <i class="bi bi-journal-x fs-1 mb-2 d-block opacity-50"></i>
                        <p class="mb-0">এই দিনের জন্য কোনো আমল রেকর্ড করা হয়নি।</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection