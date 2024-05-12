@props(['discipline'])
<div
    class="w-5/6 mx-auto border-b border-grey-darker pb-8 text-center sm:text-left"
>
    <div id="calendar" style="max-width: 100%;">
        {{--  Adds the title of the current event to each event  --}}
        @php
            $events = [];
        @endphp
        @foreach($discipline->events as $event)
            @php
                $event['title'] = $discipline->title;
                $events[] = $event;
            @endphp
        @endforeach
        <x-calendar :events="$events"/>
    </div>
</div>
