@props(['events'])
<div id="calendar"></div>
@push('scripts')
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js'></script>
    <script type="module">
        document.addEventListener('DOMContentLoaded', function (){
            //Generate slots options
            function generateSlots(startTime, endTime, duration, pause) {
                //Converts into js datetime type
                const start = new Date(startTime);
                const end = new Date(endTime);
                const [durationHours, durationMinutes] = duration.split(':').map(Number);
                const [pauseHours, pauseMinutes] = pause.split(':').map(Number);
                //create the slots array
                const slots = [];
                //aux variable that contains the current hour
                let current = start;
                //Separates into each different time interval depending on the duration of each therapy
                while (current < end) {
                    //create a next time so it keeps progressing
                    const next = new Date(current);
                    //Adding the hours and minutes if needed
                    next.setHours(next.getHours() + durationHours + pauseHours);
                    next.setMinutes(next.getMinutes() + durationMinutes + pauseMinutes);
                    let currentTimeStamp = current.getTime();
                    let nextTimeStamp = next.getTime();
                    // Check if the current/next slot is between 12:00 PM and 12:59 PM
                    if (current.getHours() === 12 || next.getHours() === 12) {
                        current.setHours(13);  // Skip to 1:00 PM
                        current.setMinutes(0);
                        continue;  // Skip the rest of the loop and start next iteration
                    }
                    // Check if the next slot is between 6:00 pm
                    if  ((current.getHours() >= 18 && current.getMinutes() > 0) || (next.getHours() >= 18 && next.getMinutes() > 0)){
                        break; // Exit the loop if the next slot goes beyond 6:00 PM
                    }

                    //Goes and changes the format for readability
                    slots.push({
                        time: `${formatTime(current)} - ${formatTime(next)}`,
                        startTimeStamp: currentTimeStamp,
                        endTimeStamp: nextTimeStamp
                    });
                    //changes the current time so it progresses
                    current = next;
                }
                //at the end it has a collection of all the different times for the class
                return slots;
            }

            // Change the format for the view page
            function formatTime(date) {
                const hours = date.getHours();
                let minutes = date.getMinutes();
                /* English way :
                const period = hours < 12 ? 'AM' : 'PM';
                const formattedHours = hours % 12 || 12; // Convert 0 to 12 for 12 AM and 12 PM
                const formattedMinutes = minutes < 10 ? `0${minutes}` : minutes;

                return `${formattedHours}:${formattedMinutes} ${period}`;*/

                // Add leading zero to minutes if necessary

                if (minutes < 10) {
                    minutes = '0' + minutes;
                }

                return `${hours}h${minutes}`;
            }

            const calendarEl = document.getElementById('calendar');
            //get current date
            const date = new Date();
            const calendar = new FullCalendar.Calendar(calendarEl, {
                schedulerLicenseKey: 'CC-Attribution-NonCommercial-NoDerivatives',
                locale: '{{ session('lang') }}',
                initialView: $(window).width() < 765 ? 'listWeek' : 'timeGridWeek',
                minTime: '08:00:00',
                maxTime: '21:00:00',
                headerToolbar: {
                    left: 'prev,next',
                    center: 'title',
                    right: 'timeGridWeek,dayGridMonth,listWeek' // user can switch between the two
                },
                // responsive
                windowResize: function(view) {
                    if ($(window).width() < 765){
                        $('#calendar').fullCalendar( 'changeView', 'timeGridDay' );
                    } else {
                        $('#calendar').fullCalendar( 'changeView', 'timeGridWeek' );
                    }
                },
                contentHeight: 680,
                businessHours: {
                    daysOfWeek: [1,2,3,4,5,6,7],
                    startTime: '08:00', // a start time (10am in this example)
                    endTime: '21:00', // an end time (6pm in this example)
                },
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
                events: @json($events),
                viewDidMount: function(event, element) {
                    $('td[data-time]').each(function() {
                        var time = $(this).attr("data-time");
                        if(time < "08:00:00"){
                            $(this).parent().remove();
                        }
                        if(time > "21:00:00"){
                            $(this).parent().remove();
                        }
                        // console.log($(this).parent());
                    });
                },
                eventContent: function(info){
                    console.log(info.event);
                    let cursor = info.event.extendedProps.is_active ? 'pointer' : 'initial';
                    return {
                        html: `
                            <div style="overflow: hidden; font-size: 12px; position: relative; cursor: `+ cursor +`;
                            font-family: 'Inter', sans-serif;">
                            <div> <strong> {{ __('Available: ') }} </strong> </div>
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
                    let slotTimes = generateSlots(info.event.start, info.event.end, info.event.extendedProps.duration_class, info.event.extendedProps.pause);
                    // Extract the time attribute from slotTimes
                    const inputOptions = slotTimes.reduce((options, slot) => {
                        options[slot.time] = slot.time;
                        return options;
                    }, {});
                    if(info.event.extendedProps.discipline_type === 'slot' && info.event.extendedProps.start_time !== '12:00:00'){
                        //Calendar with inputs
                        Swal.fire({
                            title: "{{ __('Do you want to make a reservation?') }}",
                            html:`{{ __('You will be prompted to connect and confirm!') }}`,
                            input: 'select',
                            inputOptions: inputOptions,
                            inputPlaceholder: "{{ __('Select an available hour slot') }}",
                            confirmButtonColor: "#5D7074",
                            confirmButtonText: "{{ __('Make a reservation') }}",
                        }).then((result) => {
                            if (result.isConfirmed) { //Book
                                // Accessing the properties of the `info` variable
                                // If you want to access the model : info.event.extendedProps;
                                // Get the parameters to send
                                const modelId = info.event._def.publicId;
                                // Get the selected object and extract the time stamps
                                const selectedSlot = slotTimes.find(slot => slot.time === result.value);
                                const startTimeStamp = selectedSlot ? selectedSlot.startTimeStamp : '';
                                const endTimeStamp = selectedSlot ? selectedSlot.endTimeStamp : '';
                                // Redirecting to the cart page with modelId
                                window.open('/cart?modele=' + modelId  +'&start='+ startTimeStamp + '&end=' + endTimeStamp , "_blank")
                            }
                        });
                    }
                    else {
                        return false;
                    }
                }
            });
            calendar.render();
        });
    </script>
@endpush
