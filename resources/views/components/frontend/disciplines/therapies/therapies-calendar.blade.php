@props(['discipline'])
<div id="calendar"></div>
@push('scripts')
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js'></script>
    <script type="module">
        document.addEventListener('DOMContentLoaded', function (){
            function fetchEvents() {
                return new Promise(function(resolve, reject) {
                    $.ajax({
                        url: '/therapies/get_events/{{ $discipline->id }}',  // Update this URL to match your route
                        type: "POST",
                        success: function(data) {
                            resolve(data);
                        },
                        error: function(error) {
                            reject(error);
                        }
                    });
                });
            }
            // Generate slots options
            function generateSlots(slot_id) {
                return new Promise(function(resolve, reject) {
                    $.ajax({
                        url: '/events/generate_slots/' + slot_id,
                        type: "POST",
                        success: function(data) {
                            // Resolve the promise with the data
                            resolve(data);
                        },
                        error: function(error) {
                            // Reject the promise if there is an error
                            reject(error);
                        }
                    });
                });
            }

            function add_to_cart(slot_id, timestamp) {
                return new Promise(function(resolve, reject) {
                    $.ajax({
                        url: '/events/add_slot_to_cart',
                        data: {
                            'slot_id': slot_id,
                            'timestamp': timestamp
                        },
                        type: "POST",
                        success: function(data) {
                            // Resolve the promise with the data
                            resolve(data);
                        },
                        error: function(error) {
                            // Reject the promise if there is an error
                            reject(error);
                        }
                    });
                });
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

            function formatDateTime(originalDate) {
                let year = originalDate.getFullYear();
                let month = ('0' + (originalDate.getMonth() + 1)).slice(-2); // Months are zero indexed, so we add 1
                let day = ('0' + originalDate.getDate()).slice(-2);
                let hour = ('0' + originalDate.getHours()).slice(-2);
                let minute = ('0' + originalDate.getMinutes()).slice(-2);
                let second = ('0' + originalDate.getSeconds()).slice(-2);

                // Construct the formatted datetime string
                return `${year}-${month}-${day} ${hour}:${minute}:${second}`;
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

            function refreshEvents(calendar) {
                fetchEvents().then(function(events) {
                    calendar.removeAllEvents();
                    calendar.addEventSource(events);
                }).catch(function(error) {
                    console.error('Error fetching events:', error);
                });
            }

            const calendarEl = document.getElementById('calendar');
            //get current date
            const date = new Date();
            fetchEvents().then(function(events) {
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
                    windowResize: function (view) {
                        if ($('#calendar').length) {
                            if ($(window).width() < 765) {
                                $('#calendar').fullCalendar('changeView', 'timeGridDay');
                            } else {
                                $('#calendar').fullCalendar('changeView', 'timeGridWeek');
                            }
                        }
                    },
                    contentHeight: 680,
                    businessHours: {
                        daysOfWeek: [1, 2, 3, 4, 5, 6, 7],
                        startTime: '08:00', // a start time (10am in this example)
                        endTime: '21:00', // an end time (6pm in this example)
                    },
                    view: {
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
                    events: events,
                    viewDidMount: function (event, element) {
                        $('td[data-time]').each(function () {
                            var time = $(this).attr("data-time");
                            if (time < "08:00:00") {
                                $(this).parent().remove();
                            }
                            if (time > "21:00:00") {
                                $(this).parent().remove();
                            }
                            // console.log($(this).parent());
                        });
                    },
                    eventContent: function (info) {
                        let cursor = info.event.extendedProps.is_active ? 'pointer' : 'initial';
                        let title = '';
                        if (info.event.extendedProps.discipline_type === 'slot') {
                            title = '{{ __('Available slot:') }}';
                        } else {
                            title = 'Votre séance :';
                        }

                        return {
                            html: `
                                <div style="overflow: hidden; font-size: 12px; position: relative; cursor: ` + cursor + `;
                                font-family: 'Inter', sans-serif;">
                                <div> <strong>${title}</strong> </div>
                                <div>${info.event.start.toLocaleDateString(
                                "{{ session('calendar-locale') }}",
                                {
                                    month: "long",
                                    day: "numeric",
                                    year: "numeric"
                                }
                            )} {{ __('from') }}
                            ${info.event.start.toLocaleTimeString(
                                "{{ session('calendar-locale') }}",
                                {
                                    hour: "numeric",
                                    minute: "numeric",
                                }
                            )}
                            {{ __('to') }}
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
                    eventClick: function (info) {
                        let places = info.event.extendedProps.places;
                        // Getting the slots
                        generateSlots(info.event.id)
                            .then(function (slots) {
                                let slotTimes = slots; // Handle the slots data here
                                // Extract the time attribute from slotTimes
                                const inputOptions = slots;
                                if (info.event.extendedProps.is_active && info.event.extendedProps.discipline_type === 'slot') {
                                    //Calendar with inputs
                                    Swal.fire({
                                        title: "{{ __('Do you want to make a reservation?') }}",
                                        html: `${info.event.title}
                                <br>{{ __('Duration:') }}
                                        ${info.event.extendedProps.duration_class}`,
                                        input: 'select',
                                        inputOptions: inputOptions,
                                        showDenyButton: true,
                                        inputPlaceholder: "{{ __('Select an available hour slot') }}",
                                        denyButtonColor: "#5D7074",
                                        confirmButtonColor: "#B57467",
                                        denyButtonText: "{{ __('See class details') }}",
                                        confirmButtonText: "{{ __('Make a reservation') }}",
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            add_to_cart(info.event._def.publicId, result.value)
                                                .then(function (slots) {
                                                    toastr.success("Réservation effectuée avec succès !", "Succès !", {
                                                        timeOut: "3000", closeButton: !0
                                                    });
                                                    refreshEvents(calendar);
                                                })
                                                .catch(function (error) {
                                                    console.error('Error fetching slots:', error);
                                                });
                                            //window.open('/cart?modele=' + modelId  +'&start='+ startTimeStamp + '&end=' + endTimeStamp , "_blank")
                                        }
                                        if (result.isDenied) { //Book
                                            // Accessing the properties of the `info` variable
                                            console.log(info.event._def);
                                            // Create an url to go to their respective class using php
                                            // Redirecting to the cart page with modelId
                                            window.open(info.event.extendedProps.class_url + "_blank")
                                        }
                                    });
                                } else {
                                    return false;
                                }
                            })
                            .catch(function (error) {
                                console.error('Error fetching slots:', error);
                            });
                    }
                });
                calendar.render();
            });
        });
    </script>
@endpush
