@props(['discipline' => null])
<div id="calendar"></div>
<div id="loading-calendar" style="display:flex;">
    <img src="/assets/img/loading.gif" alt="">
    <span class="mt-8 ml-3">Chargement du calendrier</span>
</div>
@push('scripts')
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js'></script>
    <script type="module">
        document.addEventListener('DOMContentLoaded', function () {
            function fetchEvents() {
                return new Promise(function (resolve, reject) {
                    $.ajax({
                        url: '/events/get_events',
                        data: {
                            @if($discipline) discipline_id: {{ $discipline->id }} @endif
                        },
                        type: "POST",
                        success: function (data) {
                            resolve(data);
                        },
                        error: function (error) {
                            reject(error);
                        }
                    });
                });
            }

            function add_to_cart(event_id) {
                return new Promise(function (resolve, reject) {
                    $.ajax({
                        url: '/events/add_to_cart',
                        data: {
                            'event_id': event_id,
                        },
                        type: "POST",
                        success: function (data) {
                            // Resolve the promise with the data
                            resolve(data);
                        },
                        error: function (error) {
                            // Reject the promise if there is an error
                            reject(error);
                        }
                    });
                });
            }

            function refreshEvents(calendar) {
                fetchEvents().then(function (events) {
                    calendar.removeAllEvents();
                    calendar.addEventSource(events);
                }).catch(function (error) {
                    console.error('Error fetching events:', error);
                });
            }

            const calendarEl = document.getElementById('calendar');
            //get current date
            const date = new Date();
            fetchEvents().then(function (events) {
                const calendar = new FullCalendar.Calendar(calendarEl, {
                    loading: function( isLoading, view ) {
                        if(isLoading) {// isLoading gives boolean value
                            $('#loading-calendar').css('display', 'flex');
                        } else {
                            $('#loading-calendar').css('display', 'none');
                        }
                    },
                    firstDay:1,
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
                        let booked_str = '';
                        switch (info.event.extendedProps.status) {
                            case 'delivered':
                                let phrase = '';
                                if (info.event.start < date) {
                                    phrase = "{{ __('You were present') }}"
                                } else {
                                    phrase = "{{ __('Already booked') }}"
                                }
                                booked_str = `<div style="background-color:rgb(255,255,255); padding:1px; border-radius:5px; width:min-content; display:inline;">
                                            <svg style="vertical-align: middle; display: inline; width:13px; height:13px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="#3DA147">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                            </svg><span style="vertical-align: middle; display: inline-block; font-weight:bold; color:#3da147">` + phrase + `</span>
                                            </div>`;
                                break;
                            case 'new':
                                booked_str = `<div style="background-color:rgb(255,255,255); padding:1px; border-radius:5px; width:min-content; display:inline;">
                                <svg style="vertical-align: middle; display: inline-block; width:13px; height:13px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="#B57467">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg> <span style="vertical-align: middle; display: inline-block; font-weight:bold; color:#B57467; font-size:0.8em;">{{ __('Pending on Cart') }}</span>
                                </div>`;
                                break
                            default :
                                booked_str = '';
                                break;
                        }
                        let cursor = 'pointer';
                        return {
                            html: `
                                <div style="font-size: 12px; position: relative; cursor: ` + cursor + `;
                                font-family: 'Inter', sans-serif; overflow:hidden;">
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
                                ${booked_str}
                                </div>
                            `
                        }
                    },
                    eventClick: function (info) {
                        let places = info.event.extendedProps.places;
                        if (info.event.extendedProps.is_active) {
                            Swal.fire({
                                title: "{{ __('Do you want to make a reservation?') }}",
                                html: `${info.event.title}
                                <br>{{ __('Duration:') }}
                                ${info.event.extendedProps.duration_class}
                                <br> {{ __('Free Places') }}:
                                ${places}`,
                                confirmButtonColor: "#5D7074",
                                denyButtonColor: "#5D7074",
                                cancelButtonColor: "#B57467",
                                @if(!str_contains(request()->route()->getName(), 'show'))
                                    confirmButtonText: "{{ __('See class details') }}",
                                    showConfirmButton:true,
                                @else
                                    showConfirmButton:false,
                                @endif
                                showDenyButton: true,
                                @if(auth()->check())
                                    denyButtonText: "{{ __('Yes, add to cart') }}",
                                @else
                                    denyButtonText: "{{ __('Oui, se connecter') }}",
                                @endif
                                showCancelButton: true,
                                cancelButtonText: "{{ __('Cancel') }}"
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.open(info.event.extendedProps.class_url + "_blank")
                                }
                                if (result.isDenied) { //Add to cart
                                    @if(auth()->check())
                                        add_to_cart(info.event._def.publicId)
                                            .then(function () {
                                                toastr.success("Réservation ajoutée au panier. Confirmez votre choix dès maintenant !", "Succès !", {
                                                    timeOut: "3000", closeButton: !0
                                                });
                                                refreshEvents(calendar);
                                                updateCart();
                                            })
                                            .catch(function (error) {
                                                console.error('Error fetching slots:', error);
                                            });
                                    @else
                                        document.location.href = '{{ route('login') }}?add_to_cart='+ info.event._def.publicId;
                                    @endif
                                }
                            });
                        } else if(info.event.extendedProps.places == 0) {
                            Swal.fire({
                                title: "{{ __('Ce cours est plein.') }}",
                                html: `${info.event.title}
                                    <br>{{ __('Duration:') }}
                                ${info.event.extendedProps.duration_class}`,
                                confirmButtonColor: "#5D7074",
                                denyButtonColor: "#5D7074",
                                cancelButtonColor: "#B57467",
                                @if(!str_contains(request()->route()->getName(), 'show'))
                                confirmButtonText: "{{ __('See class details') }}",
                                showConfirmButton:true,
                                @else
                                showConfirmButton:false,
                                @endif
                                showCancelButton: true,
                                cancelButtonText: "{{ __('Cancel') }}"
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.open(info.event.extendedProps.class_url + "_blank")
                                }
                            });
                        } else {
                            Swal.fire({
                                title: "{{ __('Ce cours est terminé.') }}",
                                html: `${info.event.title}
                                <br>{{ __('Duration:') }}
                                ${info.event.extendedProps.duration_class}`,
                                confirmButtonColor: "#5D7074",
                                denyButtonColor: "#5D7074",
                                cancelButtonColor: "#B57467",
                                @if(!str_contains(request()->route()->getName(), 'show'))
                                confirmButtonText: "{{ __('See class details') }}",
                                showConfirmButton:true,
                                @else
                                showConfirmButton:false,
                                @endif
                                showCancelButton: true,
                                cancelButtonText: "{{ __('Cancel') }}"
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.open(info.event.extendedProps.class_url + "_blank")
                                }
                            });
                        }
                    }
                });
                calendar.render();

                getbr(calendar);
            });
        });

        function getbr(calendar) {
            console.log(calendar.view.activeStart);
            //$('calender').fullCalendar('getView').intervalEnd
        }
    </script>
@endpush
