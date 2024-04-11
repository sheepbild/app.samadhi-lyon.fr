@props(['events'])
<div id="calendar"></div>
@push('scripts')
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js'></script>
    <script type="module">
        document.addEventListener('DOMContentLoaded', function (){
            const calendarEl = document.getElementById('calendar');

            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                events: @json($events),
                eventClick: function(info) {
                    Swal.fire({
                        title: "{{ __('Do you want to make a reservation?') }}",
                        text: "{{ __('You will be prompted to connect and confirm!') }}",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "{{ __('Yes, book and pay') }}"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location = newUrl;
                        }
                    });
                }
            });

            calendar.render();
        });
    </script>
@endpush
