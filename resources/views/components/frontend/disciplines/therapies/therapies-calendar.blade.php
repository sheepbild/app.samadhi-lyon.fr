@props(['discipline'])
<div id="calendar"></div>
<div id="loading-calendar" style="display:flex;">
    <img src="/assets/img/loading.gif" alt="">
    <span class="mt-8 ml-3">Chargement du calendrier</span>
</div>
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

            function refreshEvents(calendar) {
                fetchEvents().then(function(events) {
                    calendar.removeAllEvents();
                    calendar.addEventSource(events);
                }).catch(function(error) {
                    console.error('Error fetching events:', error);
                });
            }

            $(document).ready(function() {
                const calendarEl = document.getElementById('calendar');
                //get current date
                const date = new Date();
                fetchEvents().then(function(events) {
                    const calendar = new FullCalendar.Calendar(calendarEl, {
                        loading: function( isLoading, view ) {
                            if(isLoading) {// isLoading gives boolean value
                                $('#loading-calendar').css('display:flex');
                            } else {
                                $('#loading-calendar').css('display:none');
                            }
                        },
                        schedulerLicenseKey: 'CC-Attribution-NonCommercial-NoDerivatives',
                        locale: '{{ session('lang') }}',
                        //initialView: $(window).width() < 765 ? 'listWeek' : 'timeGridWeek',
                        initialView: 'timeGridWeek',
                        minTime: '07:00:00',
                        maxTime: '22:00:00',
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
                            startTime: '07:00', // a start time (10am in this example)
                            endTime: '22:00', // an end time (6pm in this example)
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
                                if (time < "07:00:00") {
                                    $(this).parent().remove();
                                }
                                if (time > "22:00:00") {
                                    $(this).parent().remove();
                                }
                            });
                        },
                        eventContent: function (info) {
                            let cursor = info.event.extendedProps.is_active ? 'pointer' : 'initial';
                            let title = '';
                            if (info.event.extendedProps.discipline_type === 'slot') {
                                if(info.event.extendedProps.is_active) {
                                    title = '{{ __('Available slot:') }}';
                                } else {
                                    title = '{{ __('Créneau terminé.') }}';
                                }
                            } else {
                                title = 'Votre séance :';
                            }

                            return {
                                html: `
                                <div style="overflow: hidden; font-size: 12px; position: relative; cursor: ` + cursor + `;
                                font-family: 'Inter', sans-serif; overflow:hidden;">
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
                            if (info.event.extendedProps.is_active && info.event.extendedProps.discipline_type === 'slot') {
                                let timerInterval;
                                Swal.fire({
                                    title: "Chargement...",
                                    html: "Merci d'attendre quelques secondes",
                                    timer: 7000,
                                    timerProgressBar: true,
                                    didOpen: () => {
                                        Swal.showLoading();
                                    },
                                    willClose: () => {
                                        clearInterval(timerInterval);
                                    }
                                }).then((result) => {
                                    /* Read more about handling dismissals below */
                                    if (result.dismiss === Swal.DismissReason.timer) {
                                        console.log("I was closed by the timer");
                                    }
                                });
                            }
                            let places = info.event.extendedProps.places;
                            // Getting the slots
                            generateSlots(info.event.id)
                                .then(function (slots) {
                                    let slotTimes = slots; // Handle the slots data here
                                    // Extract the time attribute from slotTimes
                                    const inputOptions = slots;
                                    const inputKeys = Object.keys(inputOptions);
                                    if (info.event.extendedProps.is_active && info.event.extendedProps.discipline_type === 'slot') {
                                        //Calendar with inputs
                                        Swal.fire({
                                            title: "{{ __('Do you want to make a reservation?') }}",
                                            html: `${info.event.title}
                                <br>{{ __('Duration:') }}
                                            ${info.event.extendedProps.duration_class}`,
                                            input: 'select',
                                            inputOptions: inputOptions,
                                            inputValue: inputKeys.find(Boolean),
                                            showDenyButton: true,
                                            inputPlaceholder: "{{ __('Select an available hour slot') }}",
                                            denyButtonColor: "#5D7074",
                                            confirmButtonColor: "#B57467",
                                            @if(auth()->check())
                                            confirmButtonText: "{{ __('Make a reservation') }}",
                                            @else
                                            confirmButtonText: "{{ __('Oui, se connecter') }}",
                                            @endif
                                                @if(!str_contains(request()->route()->getName(), 'show'))
                                            denyButtonText: "{{ __('See therapy details') }}",
                                            showDenyButton:true,
                                            @else
                                            showDenyButton:false,
                                            @endif
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                @if(auth()->check())
                                                let timerInterval;
                                                Swal.fire({
                                                    title: "Chargement...",
                                                    html: "Merci d'attendre quelques secondes",
                                                    timer: 5000,
                                                    timerProgressBar: true,
                                                    didOpen: () => {
                                                        Swal.showLoading();
                                                    },
                                                    willClose: () => {
                                                        clearInterval(timerInterval);
                                                    }
                                                }).then((result) => {});
                                                add_to_cart(info.event._def.publicId, result.value)
                                                    .then(function (slots) {
                                                        toastr.success("Réservation effectuée avec succès !", "Succès !", {
                                                            timeOut: "3000", closeButton: !0
                                                        });
                                                        refreshEvents(calendar);
                                                    })
                                                    .catch(function (error) {
                                                        console.error('Error fetching slots:', error);
                                                        toastr.error("Une erreur a été détectée.", "Impossible de réserver !", {
                                                            timeOut: "3000", closeButton: !0
                                                        });
                                                    });
                                                @else
                                                    document.location.href = '{{ route('login') }}';
                                                @endif
                                            }
                                            if (result.isDenied) {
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
        });
    </script>
@endpush
