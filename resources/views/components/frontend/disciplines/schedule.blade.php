@props(['discipline', 'events'])
<div
    class="w-5/6 mx-auto border-b border-grey-darker pb-8 text-center sm:text-left"
>
    {{ $discipline->getNextEventAttribute()->count() }} séances à venir
    <div id="calendar" style="max-width: 100%;">
        {{--  Adds the title of the current event to each event  --}}
        @php
            $slots = [];
        @endphp
        @if(get_class($discipline) == 'App\Models\Therapie')
        {{--    Add the slots to a collection   --}}
            @foreach($discipline->prof->slots as $slot)
                @php
                    $slot['title'] = $discipline->title;
                    $slot['slot_duration'] = $discipline->duree_seance;
                    $slot['discipline_id'] = $discipline->id;
                    $slots[] = $slot;
                @endphp
            @endforeach
            @foreach($events as $event)
                @php
                    $event['title'] = $discipline->title;
                    $slots[] = $event
                @endphp
            @endforeach
                <x-frontend.disciplines.therapies.therapies-calendar :slots="$slots"/>
        @else
            <x-calendar :events="$events"/>
        @endif
    </div>
</div>
