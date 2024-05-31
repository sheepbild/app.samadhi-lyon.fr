@props(['slots', 'events'])
<div id="calendar"></div>
@push('scripts')
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js'></script>
    <script type="module">
        document.addEventListener('DOMContentLoaded', function (){
            //Generate slots options
            function generateSlots(startTime, endTime, duration) {
                //Converts into js datetime type
                const start = new Date(`1970-01-01T${startTime}`);
                const end = new Date(`1970-01-01T${endTime}`);
                const [durationHours, durationMinutes] = duration.split(':').map(Number);
                //create the slots array
                const slots = [];
                //aux variable that contains the current hour
                let current = start;
                //Separates into each different time interval depending on the duration of each therapy
                while (current < end) {
                    //create a next time so it keeps progressing
                    const next = new Date(current);
                    //Adding the hours and minutes if needed
                    next.setHours(next.getHours() + durationHours);
                    next.setMinutes(next.getMinutes() + durationMinutes);
                    let currentTimeStamp = current.getTime();
                    let nextTimeStamp = next.getTime();
                    //Goes and changes the format for readability
                    slots.push({
                        time: `${formatTime(current)} - ${formatTime(next)}`,
                        startTimeStamp: `${currentTimeStamp}`,
                        endTimeStamp: `${nextTimeStamp}`
                    });
                    //changes the current time so it progresses
                    current = next;
                }
                //at the end it has a collection of all the diferrent times for the class
                return slots;
            }


            //Change the format of the time
            function formatTime(date) {
                const hours = date.getHours();
                const minutes = date.getMinutes();
                const period = hours < 12 ? 'AM' : 'PM';
                const formattedHours = hours % 12 || 12; // Convert 0 to 12 for 12 AM and 12 PM
                const formattedMinutes = minutes < 10 ? `0${minutes}` : minutes;
                return `${formattedHours}:${formattedMinutes} ${period}`;
            }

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
                    console.log(info.event);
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
                    // Getting the slots
                    let slotTimes = generateSlots(info.event.extendedProps.start_time, info.event.extendedProps.end_time, info.event.extendedProps.slot_duration);
                    // Extract the time attribute from slotTimes
                    const inputOptions = slotTimes.reduce((options, slot) => {
                        options[slot.time] = slot.time;
                        return options;
                    }, {});
                    //Calendar with inputs
                    Swal.fire({
                        title: "{{ __('Do you want to make a reservation?') }}",
                        html:`{{ __('You will be prompted to connect and confirm!') }}`,
                        input: 'select',
                        inputOptions: inputOptions,
                        inputPlaceholder: "{{ __('Select an available hour slot') }}",
                        confirmButtonColor: "#3085d6",
                        confirmButtonText: "{{ __('Make a reservation') }}",
                    }).then((result) => {
                        if (result.isConfirmed) { //Book
                            // Accessing the properties of the `info` variable
                            // If you want to access the model : info.event.extendedProps;
                            // Get the parameters to send
                            const modelId = info.event._def.publicId;
                            const disciplineId = info.event.extendedProps.discipline_id;
                            // Get the selected object and extract the time stamps
                            const selectedSlot = slotTimes.find(slot => slot.time === result.value);
                            const startTimeStamp = selectedSlot ? selectedSlot.startTimeStamp : '';
                            const endTimeStamp = selectedSlot ? selectedSlot.endTimeStamp : '';
                            // Redirecting to the cart page with modelId
                            window.open('/cart?modele=' + modelId + '&discipline='+ disciplineId +'&start='+ startTimeStamp + '&end=' + endTimeStamp + '&go_to_cart=1' , "_blank")
                        }
                    });
                }
            });
            calendar.render();
        });
    </script>
@endpush
