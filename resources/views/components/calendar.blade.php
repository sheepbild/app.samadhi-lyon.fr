@props(['events'])
<div id="calendar"></div>
@push('scripts')
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js'></script>
    <script type="module">
        document.addEventListener('DOMContentLoaded', function (){
            const calendarEl = document.getElementById('calendar');
            //get current date
            const date = new Date();
            const calendar = new FullCalendar.Calendar(calendarEl, {
                schedulerLicenseKey: 'CC-Attribution-NonCommercial-NoDerivatives',
                locale: '{{ session('lang') }}',
                initialView: 'timeGridWeek',
                minTime: '08:00:00',
                maxTime: '21:00:00',
                headerToolbar: {
                    left: 'prev,next',
                    center: 'title',
                    right: 'timeGridWeek,dayGridMonth' // user can switch between the two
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
                        console.log($(this).parent());
                    });
                },
                eventContent: function(info){
                    let booked_str = '';
                    switch (info.event.extendedProps.status){
                        case 'delivered':
                            let phrase = '';
                            if(info.event.start < date) {
                                phrase = "{{ __('You were present') }}"
                            } else {
                                phrase = "{{ __('Already booked') }}"
                            }
                            booked_str = `<div style="background-color:white; padding:3px; border-radius:5px; width:50%; margin:3px;">
                                        <svg style="vertical-align: middle; display: inline;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="#3DA147" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg><span style="vertical-align: middle; display: inline-block; font-weight:bold; color:#3DA147">`+ phrase +`</span>
                                        </div>`;
                            break;
                        case 'new':
                            booked_str = `<div style="background-color:white; padding:2px; border-radius:5px; width:50%; margin:3px;">
                            <svg style="vertical-align: middle; display: inline-block;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="#C2B829" class="h-5 w-5">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg> <span style="vertical-align: middle; display: inline-block; font-weight:bold; color:#C2B829;">{{ __('Pending on Cart') }}</span>
                            </div>`;
                            break
                        default :
                            booked_str = '';
                            break;
                    }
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
                            <div style="width:100%; display:inline; text-overflow:clip !important; overflow:hidden !important;">${booked_str}</div>
                            <div>{{ __('Free Places') }}: ${info.event.extendedProps.participants_max-info.event.extendedProps.participants} </div>
                            </div>
                        `
                    }
                },
                eventClick: function(info) {
                    let places = info.event.extendedProps.places;
                     if (info.event.extendedProps.is_active){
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
                     else {
                         return false;
                     }
                }
            });
            calendar.render();
        });
    </script>
@endpush
