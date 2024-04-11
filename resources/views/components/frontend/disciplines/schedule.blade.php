@props(['discipline'])
<div
    class="w-5/6 mx-auto border-b border-grey-darker pb-8 text-center sm:text-left"
>
    <div id="calendar" style="max-width: 100%;">
        <x-calendar :events="$discipline->events"/>
    </div>
</div>
