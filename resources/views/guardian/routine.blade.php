@extends('layouts.guardian')
@section('title', 'ক্লাস রুটিন - গার্ডিয়ান পোর্টাল')

@section('content')
    <div class="container-fluid p-0">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
            <h4 class="fw-bold text-dark mb-0"><i class="bi bi-book text-primary me-2"></i>ক্লাস রুটিন</h4>

            <div class="d-flex gap-2">
                <form action="{{ route('guardian.routine') }}" method="GET" class="d-flex gap-2">
                    <select name="student_id" class="form-select border-primary fw-bold" onchange="this.form.submit()">
                        @foreach($students as $navStudent)
                            <option value="{{ $navStudent->id }}" {{ $selectedStudent->id == $navStudent->id ? 'selected' : '' }}>
                                {{ $navStudent->name }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                @if($routines->isEmpty())
                    <div class="alert alert-info text-center">
                        কোনো রুটিন পাওয়া যায়নি।
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead class="bg-light">
                                <tr class="text-center">
                                    <th width="15%">দিন</th>
                                    <th>ক্লাস সূচি</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($routines as $day => $dayRoutines)
                                    <tr>
                                        <td class="text-center fw-bold bg-light">{{ ucfirst($day) }}</td>
                                        <td>
                                            <div class="d-flex flex-wrap gap-2">
                                                @foreach($dayRoutines as $routine)
                                                    <div class="border rounded p-2 bg-white shadow-sm" style="min-width: 200px;">
                                                        <div class="fw-bold text-primary">{{ $routine->subject->name ?? 'Subject' }}</div>
                                                        <div class="small text-muted">
                                                            <i class="bi bi-clock"></i> 
                                                            {{ date('h:i A', strtotime($routine->start_time)) }} - {{ date('h:i A', strtotime($routine->end_time)) }}
                                                        </div>
                                                        <div class="small text-secondary">
                                                            <i class="bi bi-person"></i> {{ $routine->teacher->name ?? 'Teacher' }}
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
