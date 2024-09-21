@props(['discipline'])
@if(count($discipline->reviews) == 0)
    <span class="text-sm">{{ __('No reviews') }}</span>
@else
    <div class="flex items-center text-sm">
        @for($i = 0; $i < 5; $i++)
            @if(round($discipline->reviews->avg('rating')) > $i)
                <i class="bx bxs-star text-primary"></i>
                @continue
            @endif
            <i class="bx bxs-star text-grey-darker"></i>
        @endfor
    </div>
    <span class="ml-2 font-hk text-sm text-secondary">
        ({{count($discipline->reviews)}})
    </span>
@endif
