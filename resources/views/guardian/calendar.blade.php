@extends('layouts.guardian')
@section('title', 'একাডেমিক ক্যালেন্ডার - গার্ডিয়ান পোর্টাল')

@section('content')
    <div class="container-fluid p-0">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-dark mb-0"><i class="bi bi-calendar-event text-primary me-2"></i>একাডেমিক ক্যালেন্ডার
            </h4>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div id='calendar'></div>
            </div>
        </div>
    </div>

    <!-- FullCalendar CSS & JS -->
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'bn', // Bengali locale if supported, or stick to en
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,listMonth'
                },
                events: "{{ route('guardian.calendar.events') }}", // Using dedicated guardian API
                eventClick: function (info) {
                    alert('ইভেন্ট: ' + info.event.title);
                }
            });
            calendar.render();
        });
    </script>
@endsection