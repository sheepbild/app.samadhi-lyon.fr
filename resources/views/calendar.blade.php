@extends('layouts.app')

@section('title', 'Calendar •')

@section('content')
    <div>
        <div class="w-full" style="margin: auto;" id="calendar"></div>
    </div>
@endsection
@push('scripts')
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js'></script>
    <script>
        document.addEventListener('DOMContentLoaded', function (){
            const calendarEl = document.getElementById('calendar');
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                events: @json($events),
                eventClick: function(info) {
                    alert('Do you want to make a reservation?');
                    // change the border color just for fun
                    info.el.style.borderColor = 'red';
                }
            });

            calendar.render();
        });
    </script>

@endpush
