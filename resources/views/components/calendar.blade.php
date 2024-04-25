@props(['events'])
<div id="calendar"></div>
@push('scripts')
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js'></script>
    <script type="module">
        document.addEventListener('DOMContentLoaded', function (){
            const calendarEl = document.getElementById('calendar');
            //convert php to js variable
            var userCarts = <?php echo json_encode(auth()->user()->pendingCarts, JSON_HEX_TAG);?>;
            //get current date
            const date = new Date();
            //check if the event is on the users cart and if that event is cancelled
            function checkEvent(id){
                var userCarts = <?php echo json_encode(auth()->user()->pendingCarts, JSON_HEX_TAG);?>;
                for(var i = 0; i < userCarts.length; i++){
                    if(userCarts[i].event_id == id){
                        if(userCarts[i].status != 'cancel'){
                            return false;
                        }
                        console.log('the event is cancelled')
                    }
                }
                return true;
            }

            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                events: @json($events),
                eventContent: function(info){
                    // console.log(info);
                    return {
                        html: `
                            <div style="overflow: hidden; font-size: 12px; position: relative; cursor: pointer;
                            font-family: 'Inter', sans-serif;">
                            <div> <strong>${info.event.title}</strong> </div>
                            <div>Date: ${info.event.start.toLocaleDateString(
                                        "en-Us",
                                        {
                                            month: "long",
                                            day: "numeric",
                                            year: "numeric"
                                        }
                                    )} </div>
                            <div>Time: ${info.event.extendedProps.start_time} -
                            <br> ${info.event.extendedProps.end_time} </div>
                            <div>{{ __('Free Places') }}: ${info.event.extendedProps.participants_max-info.event.extendedProps.participants} </div>
                            </div>
                        `
                    }
                },
                eventClick: function(info) {
                    let places = info.event.extendedProps.participants_max-info.event.extendedProps.participants;
                    Swal.fire({
                        title: "{{ __('Do you want to make a reservation?') }}",
                        html:`{{ __('You will be prompted to connect and confirm!') }}
                        <br> {{ __('Free Places') }}:
                        ${places}`,
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "{{ __('Yes, book and pay') }}"
                    }).then((result) => {
                        if (info.event.start < date){
                            Swal.fire({
                                title: "{{ __('Error when booking event') }}",
                                html:`{{ __('Posible reasons') }}
                                <br> {{ __('The event has already passed') }}`,
                                confirmButtonColor: "#3085d6",
                                confirmButtonText: "{{ __('OK') }}"
                            });
                        } else if(places <= 0){
                            Swal.fire({
                                title: "{{ __('Error when booking event') }}",
                                html:`{{ __('Posible reason:') }}
                                <br> {{ __('The event is already full') }}`,
                                confirmButtonColor: "#3085d6",
                                confirmButtonText: "{{ __('OK') }}"
                            });
                        }
                        @if(auth()->user())
                            else if(!checkEvent(info.event._def.publicId)){
                                Swal.fire({
                                    title: "{{ __('Error when booking event') }}",
                                    html:`{{ __('Posible reason:') }}
                                    <br> {{ __('This event is already on your cart') }}`,
                                    confirmButtonColor: "#3085d6",
                                    confirmButtonText: "{{ __('OK') }}"
                                });
                            }
                        @endif
                        else {
                            if (result.isConfirmed) {
                                // Accessing the properties of the `info` variable
                                console.log(info.event._def);
                                // If you want to access the model : info.event.extendedProps;
                                const modelId = info.event._def.publicId;
                                // Redirecting to the cart page with modelId
                                window.open('/cart?modele=' + modelId, "_blank")
                            }
                        }
                    });
                }
            });
            calendar.render();
        });
    </script>
@endpush
