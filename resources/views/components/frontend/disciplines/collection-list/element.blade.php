<div class="w-full">
    <div
        class="relative shadow-none rounde group flex flex-col items-center border border-grey-dark transition-shadow hover:shadow-lg sm:flex-row"
    >
        <div class="relative w-full sm:w-2/5 lg:w-5/11">
            <div class="relative rounded-l">
                <div
                    class="h-68 w-full bg-cover bg-center bg-no-repeat"
                    @if($object->image)
                        src="https://manager.samadhi-lyon.fr/storage/{{$object->image}}"
                    @else
                        src="/assets/img/banner-8.jpg"
                    @endif
                    style="background-image:url({{ $object->image ? 'https://manager.samadhi-lyon.fr/storage/'. $object->image : '/assets/img/banner-8.jpg' }})"
                ></div>
                @if($object->is_new)
                    <span
                        class="absolute top-0 right-0 bg-white px-5 py-1 mt-4 mr-4 rounded-full font-hk font-bold  text-v-green text-sm uppercase tracking-wide"
                    >{{ __('New') }}</span
                    >
                @elseif($object->is_trend)
                    <span
                        class="text-v-blue absolute top-0 right-0 bg-white px-5 py-1 my-4 mx-4 rounded-full font-hk font-bold text-sm uppercase tracking-wide"
                    >{{ __('Trend') }}</span
                    >
                @elseif($object->is_hot)
                    <span
                        class="text-v-red absolute top-0 right-0 bg-white px-5 py-1 my-4 mx-4 rounded-full font-hk font-bold text-sm uppercase tracking-wide"
                    >{{ __('Hot') }}</span
                    >
                @endif
                <div
                    class="group absolute inset-0 flex items-center justify-center bg-secondary bg-opacity-85 py-28 opacity-0 transition-all hover:shadow-lg group-hover:opacity-100"
                >
                    <a
                        href="
                        @if(str_contains(url()->current(), 'yoga'))
                            {{ route('yoga_classes.show', ['yoga_class' => $object]) }}
                        @elseif(str_contains(url()->current(), 'therapie'))
                            {{ route('therapies.show', ['therapie' => $object]) }}
                        @elseif(str_contains(url()->current(), 'training'))
                            {{ route('trainings.show',  ['training' => $object]) }}
                        @elseif(str_contains(url()->current(), 'workshop'))
                            {{  route('workshops.show',  ['workshop' => $object]) }}
                        @endif
                        "
                        class="mr-3 flex items-center rounded-full bg-white px-3 py-3 transition-all hover:bg-primary-light"
                    >
                        <img
                            src="/assets/img/icons/hero-eye-o.svg "
                            class="h-6 w-6"
                            alt="icon cart"
                        />
                    </a>
                    <a
                        href="
                        @if(str_contains(url()->current(), 'yoga'))
                            {{ route('yoga_classes.show', ['yoga_class' => $object, 'selected_tab' => 'schedule']) }}
                        @elseif(str_contains(url()->current(), 'therapie'))
                            {{ route('therapies.show', ['therapie' => $object, 'selected_tab' => 'schedule']) }}
                        @elseif(str_contains(url()->current(), 'training'))
                            {{ route('trainings.show',  ['training' => $object, 'selected_tab' => 'schedule']) }}
                        @elseif(str_contains(url()->current(), 'workshop'))
                            {{  route('workshops.show',  ['workshop' => $object, 'selected_tab' => 'schedule']) }}
                        @endif
                        "
                        class="mr-3 flex items-center rounded-full bg-white px-3 py-3 transition-all hover:bg-primary-light"
                    >
                        <img
                            src="/assets/img/icons/hero-calendar-days-o.svg"
                            class="h-6 w-6"
                            alt="icon search"
                        />
                    </a>
                    {{--<a
                        href="/account/wishlist/"
                        class="flex items-center rounded-full bg-white px-3 py-3 transition-all hover:bg-primary-light"
                    >
                        <img
                            src="/assets/img/icons/icon-heart.svg"
                            class="h-6 w-6"
                            alt="icon heart"
                        />
                    </a>--}}
                </div>
            </div>
        </div>
        <div class="w-full px-6 py-6 sm:w-3/5 sm:py-0 lg:w-6/11">
            <a
                href="
                @if(str_contains(url()->current(), 'yoga'))
                    {{ route('yoga_classes.show', ['yoga_class' => $object]) }}
                @elseif(str_contains(url()->current(), 'therapie'))
                    {{ route('therapies.show', ['therapie' => $object]) }}
                @elseif(str_contains(url()->current(), 'training'))
                    {{ route('trainings.show',  ['training' => $object]) }}
                @elseif(str_contains(url()->current(), 'workshop'))
                    {{  route('workshops.show',  ['workshop' => $object]) }}
                @endif
                "
            >
                <h3 class="font-hk text-xl text-grey-darkest xl:text-xl">
                    {{ $object->title }}
                </h3>
            </a>
            <div class="font-hk text-secondary" style="margin-right:auto;">
                {{ __('With:') }} {{ $object->prof->first_name }}
            </div>
            @if($object->following_events)
                <span class="block pt-4 font-hk text-base font-bold @if($object->following_events->count()) text-v-green @endif">
                    {{ $object->following_events->count() .' '. __('courses coming') }}
                </span>
            @endif
            <div class="pt-2 font-hk text-sm text-grey-darkest xl:text-base" style="max-height:155px; overflow:hidden;">
                {!! $object->short_description !!}
            </div>
            <div class="flex items-center py-2 bg-white w-1/2" style="bottom:0px; position:absolute;">
                <x-frontend.disciplines.discipline-rating :discipline="$object"/>
            </div>
        </div>
    </div>
</div>
