document.addEventListener('DOMContentLoaded', function() {
    let request_calendar = "./json/events.json";
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',

        events:function(info, successCallback, failureCallback){
            fetch(request_calendar)
                .then(function(response){
                    return response.json()
                })
                .then(function(data){
                    let events = data.events.map(function(event){
                        return {
                            title: event.eventTitle,
                            start: new Date(event.eventStartDate),
                            end: new Date(event.eventEndDate),
                            url: event.eventUrl,
                            location: event.eventLocation,
                            timeStart: event.eventStartTime,
                            timeEnd: event.eventEndTime,
                        }
                    })
                    successCallback(events)
                })
                .catch(function(error){
                    failureCallback(error)
                });
        },

        eventContent: function(info){
            return {
                html: `
                <div style="overflow: hidden; font-size: 12px; position: relative; cursor: pointer;
                font-family: 'Inter', sans-serif;">
                <div> <strong>${info.event.title}</strong> </div>
                <div>Location: ${info.event.extendedProps.location} </div>
                <div>Date: ${info.event.start.toLocaleDateString(
                    "es-Us",
                    {
                        month: "long",
                        day: "numeric",
                        year: "numeric"
                    }
                )} </div>
                <div>Time: ${info.event.extendedProps.timeStart} - ${info.event.extendedProps.timeEnd} </div>
                </div>
                `
            }
        },

        eventMouseEnter: function(mouseEnterInfo){
            let element = mouseEnterInfo.el
            element.classList.add("relative")

            let newElement = document.createElement("div")
            let newElementTitle = mouseEnterInfo.event.title
            let newElementLocation = mouseEnterInfo.event.extendedProps.location
            newElement.innerHTML = `
                <div
                    class="fc-hoverable-event"
                    style="position: absolute; bottom: 100%; left: 0; width: 300px; height: auto;
                    background-color: white; z-index: 50; border: 1px solid #e2e8f0; border-radius: 0.375rem
                    padding: 0.75rem; font-size: 14px; font-family: 'Inter', sans-serif; cursor: pointer;"
                >
                    <strong>${newElementTitle}</strong>
                    <div>Location: ${newElementLocation} </div>
                </div>
            `
            element.after(newElement);
        },

        eventMouseLeave: function(){
            document.querySelector(".fc-hoverable-event").remove()
        }
    });
    calendar.render();
});
