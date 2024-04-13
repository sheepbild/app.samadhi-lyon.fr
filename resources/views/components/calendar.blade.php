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
                    let places = info.event.extendedProps.participants_max-info.event.extendedProps.participants;
                    Swal.fire({
                        title: "{{ __('Do you want to make a reservation?') }}",
                        html:`{{ __('You will be prompted to connect and confirm!') }}
                        <br> {{ __('Free Places') }}:
                        ${places}`,
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "{{ __('Yes, book and pay') }}"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Accessing the properties of the `info` variable
                            console.log(info.event._def);
                            // If you want to access the model : info.event.extendedProps;
                            const modelId = info.event._def.publicId;
                            // Redirecting to the cart page with modelId
                            window.open('/cart?modele=' + modelId, "_blank")
                        }
                    });
                }
            });

            calendar.render();
        });
    </script>
@endpush
