@props(['discipline'])
<div class="splide__slide group relative pt-16 md:pt-0">
    <div class="sm:px-5 lg:px-4">
        <div class="relative flex items-center justify-center">
            <div class="aspect-w-1 aspect-h-1 w-full">
                <img
                    @if($discipline->image)
                        src="https://manager.samadhi-lyon.fr/storage/{{$discipline->image}}"
                    @else
                        src="/assets/img/banner-8.webp"
                    @endif
                    alt=""
                    class="object-cover"
                />
            </div>
            {{--            <div--}}
{{--                class="absolute top-0 right-0 m-4 rounded-full bg-white px-5 py-1"--}}
{{--            >--}}
{{--                <p--}}
{{--                    class="text-v-green font-hk font-bold text-sm uppercase tracking-wide"--}}
{{--                >--}}
{{--                    New--}}
{{--                </p>--}}
{{--            </div>--}}
            <div class="absolute inset-0 flex items-center justify-center bg-secondary bg-opacity-85 opacity-0 transition-opacity group-hover:opacity-100" >
                {{-- detail of the specific --}}
                <a
                    href="
                    @if(get_class($discipline) == 'App\Models\Yoga')
                        {{ route('yoga_classes.show', ['yoga_class' => $discipline]) }}
                    @elseif(get_class($discipline) == 'App\Models\Therapie')
                        {{ route('therapies.show', ['therapie' => $discipline]) }}
                    @endif
                    "
                    class="mr-3 flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                >
                    <img
                        src="/assets/img/icons/hero-eye-o.svg"
                        class="h-6 w-6"
                        alt="icon cart"
                    />
                </a>
                {{-- book a class --}}
                <a
                    href="
                    @if(get_class($discipline) == 'App\Models\Yoga')
                        {{ route('yoga_classes.show', ['yoga_class' => $discipline, 'selected_tab' => 'schedule']) }}
                    @elseif(get_class($discipline) == 'App\Models\Therapie')
                        {{ route('therapies.show', ['therapie' => $discipline, 'selected_tab' => 'schedule']) }}
                    @endif
                    "
                    class="mr-3 flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                >
                    <img
                        src="/assets/img/icons/hero-calendar-days-o.svg"
                        class="h-6 w-6"
                        alt="icon search"
                    />
                </a>
{{--                <a--}}
{{--                    href="/account/wishlist/"--}}
{{--                    class="flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"--}}
{{--                >--}}
{{--                    <img--}}
{{--                        src="/assets/img/icons/icon-heart.svg"--}}
{{--                        class="h-6 w-6"--}}
{{--                        alt="icon heart"--}}
{{--                    />--}}
{{--                </a>--}}
            </div>
        </div>
        <a
            href="@if(get_class($discipline) == 'App\Models\Yoga')
                    {{ route('yoga_classes.show', ['yoga_class' => $discipline, 'selected_tab' => 'schedule']) }}
                @elseif(get_class($discipline) == 'App\Models\Therapie')
                    {{ route('therapies.show', ['therapie' => $discipline, 'selected_tab' => 'schedule']) }}
                @endif"
            class="pt-6"
        >
            <div class="w-full flex">
                <h3 class="font-hk text-base text-secondary" style="margin-right:auto;">
                    {{ $discipline->title }}
                </h3>
                <x-frontend.disciplines.discipline-rating :discipline="$discipline"/>
            </div>
            <div>
                <div class="flex w-full">
                    <div class="font-hk text-sm text-secondary" style="margin-right:auto;">
                        {{ __('With:') }} {{ $discipline->prof->first_name }}
                    </div>
                    <div class="font-hk text-sm text-secondary">
                        @if(get_class($discipline) == 'App\Models\Therapie')
                            {{ number_format($discipline->auto_following_events, 0, ',') }} créneaux à venir
                        @else
                            {{ number_format($discipline->auto_following_events, 0, ',') }} séances à venir
                        @endif
                    </div>
                </div>
            </div>
            {{--
            <span class="font-hkbold text-xl text-primary">
                {{ rand(5, 15) }} à venir
            </span>
            --}}
        </a>
    </div>
</div>
