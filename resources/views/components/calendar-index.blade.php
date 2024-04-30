@props(['events'])
<div id="calendar"></div>
@push('scripts')
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js'></script>
    <script type="module">
        document.addEventListener('DOMContentLoaded', function (){
            const calendarEl = document.getElementById('calendar');
            //convert php to js variable
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                events: @json($events),
                eventContent: function(info){
                    // console.log(info);
                    return {
                        html: `
                            <div style="overflow: hidden; font-size: 12px; position: relative; cursor: pointer;
                            font-family: 'Inter', sans-serif;">
                            <div> <strong>${info.event.title}</strong> </div>
                            <div>Date: ${info.event.start.toLocaleDateString(
                            "en-Us",
                            {
                                month: "long",
                                day: "numeric",
                                year: "numeric"
                            }
                        )} </div>
                            <div>Time: ${info.event.extendedProps.start_time} -
                            <br> ${info.event.extendedProps.end_time} </div>
                            </div>
                        `
                    }
                },
            });
            calendar.render();
        });
    </script>
@endpush
