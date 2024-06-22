@props(['review'])
<div
    class="w-5/6 mx-auto border-b border-grey-darker pb-8 text-center sm:text-left"
>
    <div
        class="flex items-center justify-center pt-3 sm:justify-start xl:pt-5"
    >
        @for($i = 0; $i < 5; $i++)
            @if($review->rating > $i)
                <i class="bx bxs-star text-primary"></i>
                @continue
            @endif
                <i class="bx bxs-star text-grey-darker"></i>
        @endfor
    </div>
    <p class="font-hkbold pt-3 text-lg text-secondary">
        {{ $review->discipline }}
    </p>
    <p class="pt-4 font-hk text-secondary lg:w-5/6 xl:w-2/3">
        {{ $review->message }}
    </p>
    <div class="flex items-center justify-center pt-3 sm:justify-start">
        <p class="font-hk text-sm text-grey-darkest">
            <span>{{ __('By') }}</span> {{ optional($review->user)->name }}
        </p>
        <span class="block px-4 font-hk text-sm text-grey-darkest">•</span>
        <p class="font-hk text-sm text-grey-darkest">{{ __('Published') }} {{ $review->created_at->diffForHumans() }}</p>
    </div>
</div>

