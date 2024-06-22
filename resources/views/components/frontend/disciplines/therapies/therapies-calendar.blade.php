@props(['events'])
<div id="calendar"></div>
@push('scripts')
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js'></script>
    <script type="module">
        document.addEventListener('DOMContentLoaded', function (){
            // Generate slots options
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


                    //Check if next session is within the duration + pause time
                    if(next > end){
                        //Stops
                        break;
                    }

                    //Goes and changes the format for readability
                    slots.push({
                        time: `${formatTime(current)}`,
                        startTimeStamp: currentTimeStamp,
                        endTimeStamp: nextTimeStamp
                    });

                    //changes the current time and adds 15 minutes
                    current.setMinutes(current.getMinutes() + 30);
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

            // Just to add both duration of the class and the pause
            function fullDuration(duration, pause){
                // Helper function to convert HH:MM to total minutes
                function toMinutes(timeStr) {
                    const [hours, minutes] = timeStr.split(':').map(Number);
                    return hours * 60 + minutes;
                }

                // Helper function to convert total minutes back to HH:MM
                function toTimeString(totalMinutes) {
                    const hours = Math.floor(totalMinutes / 60).toString().padStart(2, '0');
                    const minutes = (totalMinutes % 60).toString().padStart(2, '0');
                    return `${hours}:${minutes}`;
                }

                const totalMinutes = toMinutes(duration) + toMinutes(pause);
                return toTimeString(totalMinutes);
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
                    var end = info.event.end;
                    console.log(end);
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
                            <div>${end.toLocaleDateString(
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
                    if(info.event.extendedProps.is_active && info.event.extendedProps.discipline_type === 'slot'){
                        //Calendar with inputs
                        Swal.fire({
                            title: "{{ __('Do you want to make a reservation?') }}",
                            html:`${info.event.title}
                            <br>{{ __('Duration:') }}
                            ${info.event.extendedProps.duration_class}`,
                            input: 'select',
                            inputOptions: inputOptions,
                            showDenyButton: true,
                            inputPlaceholder: "{{ __('Select an available hour slot') }}",
                            denyButtonColor : "#5D7074",
                            confirmButtonColor: "#B57467",
                            denyButtonText: "{{ __('See class details') }}",
                            confirmButtonText: "{{ __('Make a reservation') }}",
                        }).then((result) => {
                            if (result.isConfirmed) { //Show the class
                                // Get the parameters to send
                                const modelId = info.event._def.publicId;
                                // Get the selected object and extract the time stamps
                                const selectedSlot = slotTimes.find(slot => slot.time === result.value);
                                const startTimeStamp = selectedSlot ? selectedSlot.startTimeStamp : '';
                                const endTimeStamp = selectedSlot ? selectedSlot.endTimeStamp : '';
                                // Redirecting to the cart page with modelId
                                window.open('/cart?modele=' + modelId  +'&start='+ startTimeStamp + '&end=' + endTimeStamp , "_blank")
                            }
                            if (result.isDenied) { //Book
                                // Accessing the properties of the `info` variable
                                console.log(info.event._def);
                                // Create an url to go to their respective class using php
                                // Redirecting to the cart page with modelId
                                window.open(info.event.extendedProps.class_url + "_blank")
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
