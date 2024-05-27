@props(['slots'])
<div id="calendar"></div>
@push('scripts')
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js'></script>
    <script type="module">
        document.addEventListener('DOMContentLoaded', function (){
            const calendarEl = document.getElementById('calendar');
            //get current date
            const date = new Date();
            const calendar = new FullCalendar.Calendar(calendarEl, {
                locale: '{{ session('lang') }}',
                initialView: 'timeGridWeek',
                view:{
                    dayGrid: {
                        // options apply to dayGridMonth, dayGridWeek, and dayGridDay views
                    },
                    timeGrid: {
                        // options apply to timeGridWeek and timeGridDay views
                    },
                    week: {
                        // options apply to dayGridWeek and timeGridWeek views
                    },
                    day: {
                        // options apply to dayGridDay and timeGridDay views
                    }
                },
                allDaySlot: false,
                events: @json($slots),
                eventContent: function(info){
                    let cursor = info.event.extendedProps.is_active ? 'pointer' : 'initial';
                    return {
                        html: `
                            <div style="overflow: hidden; font-size: 12px; position: relative; cursor: `+ cursor +`;
                            font-family: 'Inter', sans-serif;">
                            <div> <strong>${info.event.title}</strong> </div>
                            <div>${info.event.start.toLocaleDateString(
                            "{{ session('calendar-locale') }}",
                            {
                                month: "long",
                                day: "numeric",
                                year: "numeric"
                            }
                            )} {{ __('at') }}
                            ${info.event.start.toLocaleTimeString(
                                "{{ session('calendar-locale') }}",
                                {
                                    hour: "numeric",
                                    minute: "numeric",
                                }
                            )}
                            </div>
                            <div>${info.event.end.toLocaleDateString(
                                "{{ session('calendar-locale') }}",
                                {
                                    month: "long",
                                    day: "numeric",
                                    year: "numeric"
                                }
                            )} {{ __('at') }}
                            ${info.event.end.toLocaleTimeString(
                                "{{ session('calendar-locale') }}",
                                {
                                    hour: "numeric",
                                    minute: "numeric",
                                }
                            )}
                            </div>
                        `
                    }
                },
                eventClick: function(info) {
                    let places = info.event.extendedProps.places;
                    Swal.fire({
                        title: "{{ __('Do you want to make a reservation?') }}",
                        html:`{{ __('You will be prompted to connect and confirm!') }}
                        <br> {{ __('Free Places') }}:
                         ${places}`,
                        showCancelButton: true,
                        showDenyButton: true,
                        confirmButtonColor: "#3085d6",
                        denyButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "{{ __('Yes, book and pay') }}",
                        denyButtonText: "{{ __('Yes, add to cart') }}"
                    }).then((result) => {
                        if (result.isConfirmed) { //Book and pay
                            // Accessing the properties of the `info` variable
                            console.log(info.event._def);
                            // If you want to access the model : info.event.extendedProps;
                            const modelId = info.event._def.publicId;
                            // Redirecting to the cart page with modelId
                            window.open('/cart?modele=' + modelId +'&go_to_cart=1', "_blank")
                        }
                        if (result.isDenied){ //Add to cart
                            // Accessing the properties of the `info` variable
                            console.log(info.event._def);
                            // If you want to access the model : info.event.extendedProps;
                            const modelId = info.event._def.publicId;
                            // Redirecting to the cart page with modelId
                            window.open('/cart?modele=' + modelId)
                        }
                    });
                }

            });
            calendar.render();
        });
    </script>
@endpush
