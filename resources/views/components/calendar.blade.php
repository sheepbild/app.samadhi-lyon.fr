@props(['events'])
<div id="calendar"></div>
@push('scripts')
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js'></script>
    <script type="module">
        document.addEventListener('DOMContentLoaded', function (){
            const calendarEl = document.getElementById('calendar');
            //get current date
            const date = new Date();
            //check if the event is on the users cart and if that event is cancelled
            function checkEvent(id){
                @if(auth()->user())
                    //get a json list of all the carts from user
                    var userCarts = <?php echo json_encode(auth()->user()->allCarts, JSON_HEX_TAG);?>;
                    for(var i = 0; i < userCarts.length; i++){
                        if(userCarts[i].event_id == id){
                            if(userCarts[i].status != 'cancel'){
                                return false;
                            }
                        }
                    }
                    return true;
                @endif
            }
            function getEventStatus(id){
                @if(auth()->user())
                //get a json list of all the carts from user
                var userCarts = <?php echo json_encode(auth()->user()->allCarts, JSON_HEX_TAG);?>;
                for(var i = 0; i < userCarts.length; i++){
                    if(userCarts[i].event_id == id){
                        return userCarts[i].status;
                    }
                }
                return true;
                @endif
            }
            //import frLocale from '@fullcalendar/core/locales/fr';
            //import enLocale from '@fullcalendar/core/locales/en';
            const calendar = new FullCalendar.Calendar(calendarEl, {
                locale: '{{ session('lang') }}',
                initialView: 'dayGridMonth',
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
                eventContent: function(info){
                    let booked_str = '';
                    console.log(info.event);
                    if(!checkEvent(info.event._def.publicId)) {
                        switch (getEventStatus(info.event._def.publicId)){
                            case 'delivered':
                                booked_str = `<svg style="vertical-align: middle; display: inline-block;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg><span style="vertical-align: middle; display: inline-block;">{{ __('Already booked') }}</span>`;
                                break;
                            case 'new':
                                booked_str = `<svg style="vertical-align: middle; display: inline-block;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="orange" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg><span style="vertical-align: middle; display: inline-block; color: orange;">{{ __('Pending on Cart') }}</span>`;
                                break
                        }
                    }
                    return {
                        html: `
                            <div style="overflow: hidden; font-size: 12px; position: relative; cursor: pointer;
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
                            <div style="color:forestgreen; display:inline; text-overflow:clip !important; overflow:hidden !important;">${booked_str}</div>
                            <div>{{ __('Free Places') }}: ${info.event.extendedProps.participants_max-info.event.extendedProps.participants} </div>
                            </div>
                        `
                    }
                },
                eventClick: function(info) {
                    let places = info.event.extendedProps.participants_max-info.event.extendedProps.participants;
                     if (info.event.start >= date && checkEvent(info.event._def.publicId) && places > 0){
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
