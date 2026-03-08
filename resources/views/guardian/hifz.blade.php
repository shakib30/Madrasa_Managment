@extends('layouts.guardian')
@section('title', 'হিফজ অগ্রগতি - গার্ডিয়ান পোর্টাল')

@section('content')
    <div class="container-fluid p-0">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-dark mb-0"><i class="bi bi-flower1 text-success me-2"></i>হিফজ অগ্রগতি</h4>

            <form action="{{ route('guardian.hifz') }}" method="GET">
                <select name="student_id" class="form-select border-primary fw-bold" onchange="this.form.submit()">
                    @foreach($students as $navStudent)
                        <option value="{{ $navStudent->id }}" {{ $selectedStudent->id == $navStudent->id ? 'selected' : '' }}>
                            {{ $navStudent->name }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small text-uppercase">
                            <tr>
                                <th class="ps-4">তারিখ</th>
                                <th>বর্তমান সবক</th>
                                <th>সবক পারা</th>
                                <th>আমুখতো</th>
                                <th>মন্তব্য</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($hifzRecords as $record)
                                <tr>
                                    <td class="ps-4 text-nowrap">
                                        <span class="fw-bold text-dark">{{ $record->date->format('d M, Y') }}</span>
                                        <small class="d-block text-muted">{{ $record->date->format('l') }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                                            {{ $record->detail ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if(Str::contains($record->teacher_comment, 'Para'))
                                            {{ $record->teacher_comment }}
                                        @else
                                            -
                                        @endif
                                        {{-- Placeholder logic as fields are generic --}}
                                    </td>
                                    <td>-</td> <!-- Placeholder -->
                                    <td>
                                        @if($record->rating)
                                            <span class="badge bg-warning text-dark">{{ $record->rating }}</span>
                                        @endif
                                        <small class="text-muted ms-2">{{ $record->teacher_comment }}</small>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <i class="bi bi-journal-x fs-1 text-muted d-block mb-2"></i>
                                        <span class="text-muted">কোনো রেকর্ড পাওয়া যায়নি</span>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($hifzRecords->hasPages())
                <div class="card-footer bg-white py-3">
                    {{ $hifzRecords->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection