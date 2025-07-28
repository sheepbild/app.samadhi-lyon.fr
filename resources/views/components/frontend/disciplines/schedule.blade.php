@props(['discipline', 'events', 'nextDate', 'discipline_type'])
<div
    class="md:w-5/6 w-full mx-auto border-b border-grey-darker pb-8 text-left"
>
    <p class="ml-2">
        @if(get_class($discipline) == 'App\Models\Therapie')
            {{ number_format($discipline->auto_following_events, 0, ',') }} créneaux à venir
        @else
            {{ number_format($discipline->auto_following_events, 0, ',') }} séances à venir
        @endif
        <br>
        {{ $nextDate }}
    </p>
    <div id="calendar" style="max-width: 100%;">
        {{--  Adds the title of the current event to each event  --}}
        @if($discipline_type == 'therapie')
            <x-frontend.disciplines.therapies.therapies-calendar :discipline="$discipline"/>
        @else
            <x-calendar :discipline="$discipline" :discipline_type="$discipline_type"/>
        @endif
    </div>
</div>
