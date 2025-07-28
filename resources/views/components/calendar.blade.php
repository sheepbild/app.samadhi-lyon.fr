@props(['discipline' => null, 'discipline_type' => null, 'company' => null])
<div>
    <div id="loading-calendar" class="flex mb-2">
        <img src="/assets/img/loading.gif" alt="" style="width:50px;">
        <span class="mt-4 ml-3">Chargement du calendrier</span>
    </div>
    <div id="calendar"></div>
    @push('scripts')
        <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js'></script>
        <script src='{{ asset('assets/js/libs/fullcalendar/locales-all.global.min.js') }}'></script>
        <script type="module">
        document.addEventListener('DOMContentLoaded', function () {
            function fetchEvents() {
                return new Promise(function (resolve, reject) {
                    $.ajax({
                        url: '/events/get_events',
                        data: {
                            start: calendar.view.activeStart.toISOString().split('T')[0],
                            end: calendar.view.activeEnd.toISOString().split('T')[0],
                            @if($discipline) discipline_id: {{ $discipline->id }}, @endif
                            @if($discipline_type) discipline_type: '{{ $discipline_type }}', @endif
                            @if($company) company: '{{ $company }}' @endif
                        },
                        type: "POST",
                        success: function (data) {
                            resolve(data);
                            calendar.updateSize()
                        },
                        error: function (error) {
                            reject(error);
                        }
                    });
                });
            }

            function generateCart(slot_id) {
                return new Promise(function(resolve, reject) {
                    $.ajax({
                        url: '/events/generate_cart/' + slot_id,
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

            function add_to_cart(event_id, family_member, booklet) {
                return new Promise(function (resolve, reject) {
                    $.ajax({
                        url: '/events/add_to_cart',
                        data: {
                            'event_id': event_id,
                            'family_member':family_member,
                            'booklet':booklet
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
                console.log('refreshEvents!')
                $('#loading-calendar').css('display', 'flex');
                fetchEvents().then(function (events) {
                    calendar.removeAllEvents();
                    calendar.addEventSource(events);

                    $('#loading-calendar').css('display', 'none');
                }).catch(function (error) {
                    console.error('Error fetching events:', error);
                });
            }

            const calendarEl = document.getElementById('calendar');
            //get current date
            const date = new Date();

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
                initialView: 'listWeek',
                minTime: '07:00:00',
                maxTime: '22:00:00',
                headerToolbar: {
                    left: 'prev,next',
                    center: 'title',
                    right: 'timeGridWeek,dayGridMonth,listWeek' // user can switch between the two
                },
                handleWindowResize: true,
                height:'auto',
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

                    let family_member = null;
                    let booklet = null;

                    generateCart(info.event.id)
                        .then(function (data) {
                            if(data[2] < 1) {
                                Swal.fire({
                                    @if(!auth()->check())
                                    title: "{{ __('Vous n\'êtes pas connecté') }}",
                                    @else
                                    title: "{{ __('Vous n\'avez pas de carnet disponible !') }}",
                                    @endif
                                    html: `${info.event.title}
                                    <br>{{ __('Duration:') }}
                                    ${info.event.extendedProps.duration_class}
                                    | {{ __('Free Places') }}:
                                    ${places}`,
                                    confirmButtonColor: "#5D7074",
                                    @if(!auth()->check())
                                    icon:"warning",
                                    @else
                                    icon:"question",
                                    @endif
                                    denyButtonColor: "#5D7074",
                                    cancelButtonColor: "#B57467",
                                    @if(!str_contains(request()->route()->getName(), 'show'))
                                    confirmButtonText: "{{ __('See class details') }}",
                                    showConfirmButton:true,
                                    @else
                                    showConfirmButton:false,
                                    @endif
                                    showDenyButton: true,
                                    @if(!auth()->check())
                                        denyButtonText: "{{ __('Se connecter') }}",
                                    @else
                                        denyButtonText: "{{ __('Acheter un carnet') }}",
                                    @endif //
                                    showCancelButton: true,
                                    cancelButtonText: "{{ __('Cancel') }}"
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        window.open(info.event.extendedProps.class_url + "_blank")
                                    }
                                    if (result.isDenied) { //Add to cart
                                        @if(auth()->check())
                                            document.location.href = '#booklet_anchor';
                                        @else
                                            document.location.href = '{{ route('login') }}?add_to_cart='+ info.event._def.publicId;
                                        @endif
                                    }
                                });
                            } else if (info.event.extendedProps.is_active) {
                                Swal.fire({
                                    title: "{{ __('Souhaitez-vous réserver ?') }}",
                                    html: `${info.event.title}
                                    <br>{{ __('Duration:') }}
                                    ${info.event.extendedProps.duration_class}
                                    | {{ __('Free Places') }}:
                                    ${places} <br>
                                    ${data[0]}
                                    ${data[1]}`,
                                    preDeny: () => {
                                        family_member = $('#family_member_swal').val();
                                        booklet = $('#booklet_swal').val();
                                    },
                                    confirmButtonColor: "#5D7074",
                                    icon:"question",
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
                                    denyButtonText: "Réserver maintenant",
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
                                        add_to_cart(info.event._def.publicId, family_member, booklet)
                                        .then(function () {
                                            toastr.success("Réservation confirmée avec succès !", "Succès !", {
                                                timeOut: "3000", closeButton: !0
                                            });
                                            refreshEvents(calendar);
                                            updateCart();
                                        })
                                        .catch(function (error) {
                                            console.error('Error fetching slots:', error);
                                        });

                                        Swal.fire({
                                            title: "{{ __('Réservation effectuée avec succès !') }}",
                                            icon: "success",
                                            html: `${info.event.title}
                                            <br>{{ __('Duration:') }}
                                                        ${info.event.extendedProps.duration_class}
                                            <br> {{ __('Free Places') }}:
                                            ${places}`,
                                            confirmButtonColor: "#5D7074",
                                            denyButtonColor: "#5D7074",
                                            cancelButtonColor: "#B57467",
                                            confirmButtonText: "{{ __('Voir mes réservations') }}",
                                            showConfirmButton:true,
                                            showCancelButton: true,
                                            cancelButtonText: "{{ __('Cancel') }}"
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                window.open("/dashboard/history")
                                            }
                                        });
                                        @else
                                            document.location.href = '{{ route('login') }}?add_to_cart='+ info.event._def.publicId;
                                        @endif
                                    }
                                });
                            } else if(info.event.extendedProps.places == 0) {
                                Swal.fire({
                                    title: "{{ __('Ce cours est plein :(') }}",
                                    html: `${info.event.title}
                                    <br>{{ __('Duration:') }}
                                    ${info.event.extendedProps.duration_class}`,
                                    confirmButtonColor: "#5D7074",
                                    icon: "error",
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
                            } else if(info.event.extendedProps.status == 'delivered') {
                                Swal.fire({
                                    title: "{{ __('Vous êtes déjà inscrit.') }}",
                                    html: `${info.event.title}
                                <br>{{ __('Duration:') }}
                                    ${info.event.extendedProps.duration_class}`,
                                    confirmButtonColor: "#5D7074",
                                    icon: "success",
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
                            } else if(info.event.extendedProps.status == 'new') {
                                Swal.fire({
                                    title: "{{ __('Cours ajouté au panier.') }}",
                                    html: `${info.event.title}
                                <br>{{ __('Duration:') }}
                                    ${info.event.extendedProps.duration_class}`,
                                    confirmButtonColor: "#5D7074",
                                    denyButtonColor: "#5D7074",
                                    icon: "success",
                                    cancelButtonColor: "#B57467",
                                    confirmButtonText: "{{ __('Voir mon panier') }}",
                                    showConfirmButton:true,
                                    showCancelButton: true,
                                    cancelButtonText: "{{ __('Cancel') }}"
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        window.open("/cart/step_1")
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
                                    icon: "error",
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


                    })
                },
                eventRender: function(event, element, view) {
                    refreshEvents(calendar);
                },
                datesSet: function(dateInfo) {
                    refreshEvents(calendar);
                }
            });
            calendar.render();

            fetchEvents(calendar).then(function (events) {
                calendar.removeAllEvents();
                calendar.addEventSource(events);
            }).catch(function (error) {
                console.error('Error fetching events:', error);
            });
        });

        function getbr(calendar) {
            console.log(calendar.view.activeStart);
            //$('calender').fullCalendar('getView').intervalEnd
        }
    </script>
    @endpush
</div>
