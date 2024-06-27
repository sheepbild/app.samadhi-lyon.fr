@props(['discipline', 'events'])
<div
    class="md:w-5/6 w-full mx-auto border-b border-grey-darker pb-8 text-center sm:text-left"
>
    @if(get_class($discipline) == 'App\Models\Therapie')
        {{ number_format($discipline->auto_following_events, 0, ',') }} créneaux à venir
    @else
        {{ number_format($discipline->auto_following_events, 0, ',') }} séances à venir
    @endif
    <div id="calendar" style="max-width: 100%;">
        {{--  Adds the title of the current event to each event  --}}
        @if(get_class($discipline) == 'App\Models\Therapie')
            <x-frontend.disciplines.therapies.therapies-calendar :discipline="$discipline"/>
        @else
            <x-calendar :discipline="$discipline"/>
        @endif
    </div>
</div>
