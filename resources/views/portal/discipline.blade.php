@extends('portal.layout')
@section('title', 'Discipline & Behavior')

@section('content')
    <div class="container-fluid px-0">
        <div class="row mb-4">
            <div class="col-12">
                <h4 class="mb-0 text-primary fw-bold"><i class="bi bi-exclamation-triangle"></i> আচরণ ও শৃঙ্খলা</h4>
                <p class="text-muted small">আপনার বিস্তারিত আচরণ রেকর্ড</p>
            </div>
        </div>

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