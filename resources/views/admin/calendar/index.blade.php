@extends('layouts.admin')
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4><i class="bi bi-calendar3 text-primary"></i> একাডেমিক ক্যালেন্ডার</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addEventModal">
                <i class="bi bi-plus-circle"></i> নতুন ইভেন্ট
            </button>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle"></i>
                {{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif

        {{-- Calendar View --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div id="calendar"></div>
            </div>
        </div>

        {{-- Event List --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h6 class="mb-0 fw-bold">সকল ইভেন্ট</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>শিরোনাম</th>
                            <th>ধরন</th>
                            <th>তারিখ</th>
                            <th>অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($events as $event)
                            <tr>
                                <td><span class="badge" style="background:{{ $event->color }}">●</span> {{ $event->title }}</td>
                                <td>
                                    @php $types = ['holiday' => 'ছুটি', 'exam' => 'পরীক্ষা', 'event' => 'অনুষ্ঠান', 'meeting' => 'সভা', 'other' => 'অন্যান্য']; @endphp
                                    {{ $types[$event->type] ?? $event->type }}
                                </td>
                                <td>{{ $event->start_date->format('d M, Y') }}
                                    {{ $event->end_date ? '- ' . $event->end_date->format('d M, Y') : '' }}
                                </td>
                                <td>
                                    <form action="{{ route('admin.calendar.destroy', $event->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">কোনো ইভেন্ট নেই</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Add Event Modal --}}
    <div class="modal fade" id="addEventModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admin.calendar.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">নতুন ইভেন্ট</h5><button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3"><label class="form-label">শিরোনাম *</label><input type="text" name="title"
                                class="form-control" required></div>
                        <div class="mb-3"><label class="form-label">ধরন *</label>
                            <select name="type" class="form-select" required>
                                <option value="event">অনুষ্ঠান</option>
                                <option value="holiday">ছুটি</option>
                                <option value="exam">পরীক্ষা</option>
                                <option value="meeting">সভা</option>
                                <option value="other">অন্যান্য</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3"><label class="form-label">শুরু *</label><input type="date"
                                    name="start_date" class="form-control" required></div>
                            <div class="col-6 mb-3"><label class="form-label">শেষ</label><input type="date" name="end_date"
                                    class="form-control"></div>
                        </div>
                        <div class="mb-3"><label class="form-label">বিবরণ</label><textarea name="description"
                                class="form-control" rows="2"></textarea></div>
                    </div>
                    <div class="modal-footer"><button type="submit" class="btn btn-primary"><i class="bi bi-check2"></i>
                            সেভ</button></div>
                </div>
            </form>
        </div>
    </div>

    {{-- FullCalendar CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/index.global.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @php
                $calendarEvents = $events->map(function ($e) {
                    return [
                        'title' => $e->title,
                        'start' => $e->start_date->format('Y-m-d'),
                        'end' => $e->end_date ? $e->end_date->format('Y-m-d') : null,
                        'color' => $e->color ?? '#3788d8'
                    ];
                });
            @endphp

            var cal = new FullCalendar.Calendar(document.getElementById('calendar'), {
                initialView: 'dayGridMonth',
                locale: 'bn',
                headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,listMonth' },
                events: @json($calendarEvents),
                height: 500,
            });
            cal.render();
        });
    </script>
@endsection