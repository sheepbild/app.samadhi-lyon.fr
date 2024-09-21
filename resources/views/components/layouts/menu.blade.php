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
                href="{{ route('yoga_classes.index') }}"
                class="block border-b-2 @if(session()->get('link') == 'yoga_classes') border-primary text-primary font-bold @else border-white text-secondary @endif px-2 font-hk text-lg transition-all hover:border-primary hover:font-bold hover:text-primary"
            >{{ __('Yoga & Pilates') }}</a>
        </li>

        <li class="mr-10">
            <a
                href="{{ route('yoga_classes.index') }}"
                class="block border-b-2 @if(session()->get('link') == 'yoga_classes') border-primary text-primary font-bold @else border-white text-secondary @endif px-2 font-hk text-lg transition-all hover:border-primary hover:font-bold hover:text-primary"
            >{{ __('Pilates Reformer') }}</a>
        </li>

        <li class="mr-10">
            <a
                href="{{ route('trainings.index') }}"
                class="block border-b-2 @if(session()->get('link') == 'trainings') border-primary text-primary font-bold @else border-white text-secondary @endif px-2 font-hk text-lg transition-all hover:border-primary hover:font-bold hover:text-primary"
            >{{ __('Formations & évènements') }}</a>
        </li>

        {{--<li class="group mr-10 hidden lg:block">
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
                class="pointer-events-none absolute top-0 left-0 right-0 z-50 mx-auto mt-49 pt-5 w-3/4 opacity-0 group-hover:pointer-events-auto group-hover:opacity-100"
            >
                <div
                    class="relative flex rounded-b bg-grey-light p-8 shadow-lg transition-all"
                >
                    <div class="relative z-20 flex-1">
                        <h4 class="font-hkbold mb-2 text-base text-secondary">
                            {{ __('Current Classes') }}
                        </h4>
                        <ul>
                            @foreach(App\Models\Yoga::whereNull('desactivated_at')->where('company', 'samadhi')->orderByDesc('auto_following_events')->get()->take(8) as $yoga)
                                <li>
                                    <a
                                        href="{{ route('yoga_classes.show', $yoga->id) }}"
                                        data-tippy-content="avec {{ $yoga->prof->first_name }}"
                                        class="description inline-flex border-b border-transparent font-hk text-sm leading-loose text-secondary-lighter hover:border-secondary-lighter"
                                    >
                                        {{ $yoga->title }} &nbsp;
                                        @if($yoga->is_trend)
                                            <span
                                                class="text-v-green font-hk font-bold mt-1"
                                            > <x-bi-emoji-heart-eyes /> </span
                                            >
                                        @elseif($yoga->is_hot)
                                            <span
                                                class="text-v-red font-hk font-bold mt-1"
                                            > <x-bi-fire /> </span
                                            >
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="relative z-20 flex-1">
                        <h4 class="font-hkbold mb-2 text-base text-secondary">
                            Plus de cours
                        </h4>
                        <ul>
                            @foreach(App\Models\Yoga::whereNull('desactivated_at')->where('company', 'samadhi')->orderByDesc('auto_following_events')->get()->skip(8) as $yoga)
                                <li>
                                    <a
                                        href="{{ route('yoga_classes.show', $yoga->id) }}"
                                        data-tippy-content="avec {{ $yoga->prof->first_name }}"
                                        class="description inline-flex border-b border-transparent font-hk text-sm leading-loose text-secondary-lighter hover:border-secondary-lighter"
                                    >
                                        {{ $yoga->title }} &nbsp;
                                        @if($yoga->is_trend)
                                            <span
                                                class="text-v-green font-hk font-bold mt-1"
                                            > <x-bi-emoji-heart-eyes /> </span
                                            >
                                        @elseif($yoga->is_hot)
                                            <span
                                                class="text-v-red font-hk font-bold mt-1"
                                            > <x-bi-fire /> </span
                                            >
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="relative z-20 flex-1">
                        <h4 class="font-hkbold mb-2 text-base text-secondary inline-flex">
                            <span style="color:#e5c74d;">
                                @svg('tabler-crown')
                            </span>&nbsp;
                            {{ __('Pilates reformer') }}
                        </h4>
                        <ul>
                            @foreach(App\Models\Yoga::whereNull('desactivated_at')->where('company', 'cp pilates')->get()->sortByDesc('auto_following_participants')->take('6') as $yoga)
                                <li>
                                    <a
                                        href="{{ route('yoga_classes.show', $yoga->id) }}"
                                        data-tippy-content="avec {{ $yoga->prof->first_name }}"
                                        class="description inline-flex border-b border-transparent font-hk text-sm leading-loose text-secondary-lighter hover:border-secondary-lighter"
                                    >
                                        {{ $yoga->title }} &nbsp;
                                        @if($yoga->is_trend)
                                            <span
                                                class="text-v-green font-hk font-bold mt-1"
                                            > <x-bi-emoji-heart-eyes /> </span
                                            >
                                        @elseif($yoga->is_hot)
                                            <span
                                                class="text-v-red font-hk font-bold mt-1"
                                            > <x-bi-fire /> </span
                                            >
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </li>--}}

        {{--<li class="group mr-10 hidden lg:block">
            <div class="flex items-center border-b-2 border-white transition-colors  @if(session()->get('link') == 'therapies') border-primary @endif group-hover:border-primary">
                <a
                    href="{{ route('therapies.index') }}"
                    class="@if(session()->get('link') == 'therapies') font-bold text-primary @else border-white text-secondary @endif cursor-pointer px-2 font-hk text-lg transition-all group-hover:font-bold group-hover:text-primary"
                >
                    {{ __('Thérapies douces et bien-être') }}
                </a>
                <i
                    class="bx bx-chevron-down px-2 pl-2 text-secondary transition-colors group-hover:text-primary"
                ></i>
            </div>
            <div
                class="pointer-events-none absolute top-0 left-0 right-0 z-50 mx-auto mt-49 pt-5 w-4/5 opacity-0 group-hover:pointer-events-auto group-hover:opacity-100"
            >
                <div
                    class="relative flex rounded-b p-4 shadow-lg transition-all w-full bg-grey-light"
                >
                    <div class="relative z-20 flex-1">
                        @php $cat_ids = [2] @endphp
                        @foreach($cat_ids as $cat_id)
                            @php $cat = App\Models\TherapieCategorie::find($cat_id) @endphp
                            @if($cat->therapies->count())
                                <h4 class="font-hkbold mb-2 text-base text-secondary mt-2">
                                    {{ $cat->title }}
                                </h4>
                                <ul>
                                    @foreach($cat->therapies->whereNull('desactivated_at') as $therapy)
                                        <li>
                                            <a
                                                href="{{ route('therapies.show', $therapy->id) }}"
                                                data-tippy-content="avec {{ $therapy->prof->first_name }}"
                                                class="description inline-flex border-b border-transparent font-hk text-sm leading-loose text-secondary-lighter hover:border-secondary-lighter"
                                            >
                                                {{ $therapy->title }}
                                                @if($therapy->is_new)
                                                    <span
                                                        class="text-v-green font-hk font-bold"
                                                    > <x-gmdi-new-releases-o /> </span
                                                    >
                                                @elseif($therapy->is_trend)
                                                    <span
                                                        class="text-v-blue font-hk font-bold"
                                                    > <x-phosphor-trend-up /> </span
                                                    >
                                                @elseif($therapy->is_hot)
                                                    <span
                                                        class="text-v-red font-hk font-bold"
                                                    > <x-bi-fire /> </span
                                                    >
                                                @endif
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        @endforeach
                    </div>
                    <div class="relative z-20 flex-1" style="margin-left:25px;">
                        @php $cat_ids = [5] @endphp
                        @foreach($cat_ids as $cat_id)
                            @php $cat = App\Models\TherapieCategorie::find($cat_id) @endphp
                            @if($cat->therapies->count())
                                <h4 class="font-hkbold mb-2 text-base text-secondary mt-2">
                                    {{ $cat->title }}
                                </h4>
                                <ul>
                                    @foreach($cat->therapies->whereNull('desactivated_at') as $therapy)
                                        <li>
                                            <a
                                                href="{{ route('therapies.show', $therapy->id) }}"
                                                data-tippy-content="avec {{ $therapy->prof->first_name }}"
                                                class="description border-b border-transparent font-hk text-sm leading-loose text-secondary-lighter hover:border-secondary-lighter"
                                            >
                                                {{ $therapy->title }}@if($therapy->is_new)
                                                    <span
                                                        class="text-v-green font-hk font-bold"
                                                    > <x-gmdi-new-releases-o /> </span
                                                    >
                                                @elseif($therapy->is_trend)
                                                    <span
                                                        class="text-v-blue font-hk font-bold"
                                                    > <x-phosphor-trend-up /> </span
                                                    >
                                                @elseif($therapy->is_hot)
                                                    <span
                                                        class="text-v-red font-hk font-bold"
                                                    > <x-bi-fire /> </span
                                                    >
                                                @endif
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        @endforeach
                    </div>
                    <div class="relative z-20 flex-1" style="margin-left:25px;">
                        @php $cat_ids = [3,1] @endphp
                        @foreach($cat_ids as $cat_id)
                            @php $cat = App\Models\TherapieCategorie::find($cat_id) @endphp
                            @if($cat->therapies->count())
                                <h4 class="font-hkbold mb-2 text-base text-secondary mt-2">
                                    {{ $cat->title }}
                                </h4>
                                <ul>
                                    @foreach($cat->therapies->whereNull('desactivated_at') as $therapy)
                                        <li>
                                            <a
                                                href="{{ route('therapies.show', $therapy->id) }}"
                                                data-tippy-content="avec {{ $therapy->prof->first_name }}"
                                                class="description border-b border-transparent font-hk text-sm leading-loose text-secondary-lighter hover:border-secondary-lighter"
                                            >
                                                {{ $therapy->title }}
                                                @if($therapy->is_new)
                                                    <span
                                                        class="text-v-green font-hk font-bold"
                                                    > <x-gmdi-new-releases-o /> </span
                                                    >
                                                @elseif($therapy->is_trend)
                                                    <span
                                                        class="text-v-blue font-hk font-bold"
                                                    > <x-phosphor-trend-up /> </span
                                                    >
                                                @elseif($therapy->is_hot)
                                                    <span
                                                        class="text-v-red font-hk font-bold"
                                                    > <x-bi-fire /> </span
                                                    >
                                                @endif
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </li>--}}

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


        <li class="mr-10">
            <a
                href="{{ route('about') }}"
                class="block border-b-2 @if(session()->get('link') == 'about') border-primary text-primary font-bold @else border-white text-secondary @endif px-2 font-hk text-lg transition-all hover:border-primary hover:font-bold hover:text-primary"
            >
                {{ __('Contact') }}
            </a>
        </li>
    </ul>
</div>
