<div class="hidden justify-center lg:flex lg:pt-8">
    <ul class="list-reset flex items-center">

        <li class="mr-10">
            <a
                href="/"
                class="block border-b-2 @if(session()->get('link') == 'home') border-primary text-primary font-bold @else border-white text-secondary @endif px-2 font-hk text-lg transition-all hover:border-primary hover:font-bold hover:text-primary"
            >
                {{ __('Home') }}
            </a
            >
        </li>

        <li class="mr-10">
            <a
                href="{{ route('about') }}"
                class="block border-b-2 @if(session()->get('link') == 'about') border-primary text-primary font-bold @else border-white text-secondary @endif px-2 font-hk text-lg transition-all hover:border-primary hover:font-bold hover:text-primary"
            >
                {{ __('Discover the place') }}
            </a
            >
        </li>

        <li class="group mr-10 hidden lg:block">
            <div class="flex items-center border-b-2 border-white transition-colors @if(session()->get('link') == 'yoga_classes') border-primary @endif group-hover:border-primary">
                <a
                    href="{{ route('yoga_classes.index') }}"
                    class="@if(session()->get('link') == 'yoga_classes') font-bold text-primary @else border-white text-secondary @endif cursor-pointer px-2 font-hk text-lg transition-all group-hover:font-bold group-hover:text-primary"
                >
                    Yoga & Pilates
                </a>
                <i
                    class="bx bx-chevron-down px-2 pl-2 text-secondary transition-colors group-hover:text-primary"
                ></i>
            </div>
            <div
                class="pointer-events-none absolute top-0 left-0 right-0 z-50 mx-auto mt-49 pt-4 w-2/3 opacity-0 group-hover:pointer-events-auto group-hover:opacity-100"
            >
                <div
                    class="relative flex rounded-b bg-white p-8 shadow-lg transition-all"
                >

                    <div class="relative z-20 flex-1">
                        <h4 class="font-hkbold mb-2 text-base text-secondary">
                            {{ __('Current Classes') }}
                        </h4>
                        <ul>
                            @foreach(App\Models\Yoga::whereNull('desactivated_at')->get()->sortByDesc('auto_following_events')->take('6') as $yoga)
                                <li>
                                    <a
                                        href="{{ route('yoga_classes.show', $yoga->id) }}"
                                        class="border-b border-transparent font-hk text-sm leading-loose text-secondary-lighter hover:border-secondary-lighter"
                                    >
                                        {{ $yoga->title }}
                                        @if($yoga->auto_following_events)
                                            <span class="inline-flex items-center bg-white rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">
                                                {{ $yoga->auto_following_events }}
                                            </span>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="relative z-20 flex-1" style="margin-right:150px;">
                        <h4 class="font-hkbold mb-2 text-base text-secondary">
                            {{ __('Most Popular') }}
                        </h4>
                        <ul>
                            @foreach(App\Models\Yoga::whereNull('desactivated_at')->get()->sortByDesc('auto_following_participants')->take('6') as $yoga)
                                <li>
                                    <a
                                        href="{{ route('yoga_classes.show', $yoga->id) }}"
                                        class="border-b border-transparent font-hk text-sm leading-loose text-secondary-lighter hover:border-secondary-lighter"
                                    >
                                        {{ $yoga->title }}
                                        @if($yoga->following_events->count())
                                            <span class="inline-flex items-center bg-white rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">
                                                {{ $yoga->following_events->count() }}
                                            </span>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="flex-1">
                        <div
                            class="absolute inset-0 z-0 bg-contain bg-right-bottom bg-no-repeat"
                            style="background-image: url({{ optional(\App\Models\Banner::where('model', 'yoga')->first())->image_full }})"
                        ></div>
                    </div>
                </div>
            </div>
        </li>

        <li class="group mr-10 hidden lg:block">
            <div class="flex items-center border-b-2 border-white transition-colors  @if(session()->get('link') == 'therapies') border-primary @endif group-hover:border-primary">
                <a
                    href="{{ route('therapies.index') }}"
                    class="@if(session()->get('link') == 'therapies') font-bold text-primary @else border-white text-secondary @endif cursor-pointer px-2 font-hk text-lg transition-all group-hover:font-bold group-hover:text-primary"
                >
                    {{ __('Therapies') }}
                </a>
                <i
                    class="bx bx-chevron-down px-2 pl-2 text-secondary transition-colors group-hover:text-primary"
                ></i>
            </div>
            <div
                class="pointer-events-none absolute top-0 left-0 right-0 z-50 mx-auto mt-49 pt-4 w-2/3 opacity-0 group-hover:pointer-events-auto group-hover:opacity-100"
            >
                <div
                    class="relative flex rounded-b bg-white p-8 shadow-lg transition-all"
                >
                    <div class="relative z-20 flex-1">
                        @php $cat_ids = [3] @endphp
                        @foreach($cat_ids as $cat_id)
                            @php $cat = App\Models\TherapieCategorie::find($cat_id) @endphp
                            @if($cat->therapies->count())
                                <h4 class="font-hkbold mb-2 text-base text-secondary mt-2">
                                    {{ $cat->title }}
                                </h4>
                                <ul>
                                    @foreach($cat->therapies->whereNull('desactivated_at')->take(3) as $therapy)
                                        <li>
                                            <a
                                                href="{{ route('therapies.show', $therapy->id) }}"
                                                class="border-b border-transparent font-hk text-sm leading-loose text-secondary-lighter hover:border-secondary-lighter"
                                            >
                                                {{ $therapy->title }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        @endforeach
                    </div><div class="relative z-20 flex-1">
                        @php $cat_ids = [3] @endphp
                        @foreach($cat_ids as $cat_id)
                            @php $cat = App\Models\TherapieCategorie::find($cat_id) @endphp
                            @if($cat->therapies->count())
                                <h4 class="font-hkbold mb-2 text-base text-secondary mt-2">
                                    {{ $cat->title }}
                                </h4>
                                <ul>
                                    @foreach($cat->therapies->whereNull('desactivated_at')->take(3) as $therapy)
                                        <li>
                                            <a
                                                href="{{ route('therapies.show', $therapy->id) }}"
                                                class="border-b border-transparent font-hk text-sm leading-loose text-secondary-lighter hover:border-secondary-lighter"
                                            >
                                                {{ $therapy->title }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        @endforeach
                    </div>
                    <div class="relative z-20 flex-1">
                        @php $cat_ids = [1,4,5] @endphp
                        @foreach($cat_ids as $cat_id)
                            @php $cat = App\Models\TherapieCategorie::find($cat_id) @endphp
                            @if($cat->therapies->count())
                                <h4 class="font-hkbold mb-2 text-base text-secondary mt-2">
                                    {{ $cat->title }}
                                </h4>
                                <ul>
                                    @foreach($cat->therapies->whereNull('desactivated_at')->take(3) as $therapy)
                                        <li>
                                            <a
                                                href="{{ route('therapies.show', $therapy->id) }}"
                                                class="border-b border-transparent font-hk text-sm leading-loose text-secondary-lighter hover:border-secondary-lighter"
                                            >
                                                {{ $therapy->title }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        @endforeach
                    </div>
                    <div class="flex-1">
                        <div
                            class="absolute inset-0 z-0 bg-contain bg-right-bottom bg-no-repeat"
                            style="background-image: url({{ optional(\App\Models\Banner::where('model', 'therapie')->first())->image_full }})"
                        ></div>
                    </div>
                </div>
            </div>
        </li>

        <li class="mr-10">
            <a
                href="{{ route('trainings.index') }}"
                class="block border-b-2 @if(session()->get('link') == 'trainings') border-primary text-primary font-bold @else border-white text-secondary @endif px-2 font-hk text-lg transition-all hover:border-primary hover:font-bold hover:text-primary"
            >{{ __('Trainings') }}</a
            >
        </li>

        <li class="mr-10">
            <a
                href="{{ route('workshops.index') }}"
                class="block border-b-2 @if(session()->get('link') == 'workshops') border-primary text-primary font-bold @else border-white text-secondary @endif px-2 font-hk text-lg transition-all hover:border-primary hover:font-bold hover:text-primary"
            >
                {{ __('Workshops') }}
            </a
            >
        </li>
    </ul>
</div>
