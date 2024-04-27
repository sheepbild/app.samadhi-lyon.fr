@extends('layouts.app')

@section('title', 'Calendar •')

@section('content')
    <div>
        <div id="calendar"></div>
    </div>
@endsection
@push('scripts')
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js'></script>
    <script type="module">
        document.addEventListener('DOMContentLoaded', function (){
            const calendarEl = document.getElementById('calendar');

            const calendar = new FullCalendar.Calendar(calendarEl, {
                lang: '{{ session('lang') }}',
                initialView: 'dayGridMonth'
            });

            calendar.render();
        });
    </script>
@endpush
