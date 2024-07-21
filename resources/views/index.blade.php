@extends('layouts.app')

@section('title', 'Yoga et Thérapies douces')

@section('content')
    <div><!-- unibeautify:enable -->
        <div class="container" x-data x-init="collectionSliders">
            <div
                class="hero-slider relative"
                x-data
                x-init="new Splide('.hero-slider', { type: 'loop', arrows: false, pagination: true, autoplay: true, interval: 5000, perMove: 1}).mount()"
            >
                <div class="text-center sm:text-left py-5">
                    <h2 class="font-butler text-3xl text-secondary md:text-4xl lg:text-4.5xl" >
                        {{ __('Découvrez notre calendrier !') }}
                    </h2>
                    <p class="pt-2 font-hk text-lg text-secondary-lighter md:text-xl">
                        {{ __('Cours de yoga, ateliers, événements et formations!') }}
                    </p>
                </div>
                <div class="py-5 w-full mx-auto" id="cal_div">
                    <x-calendar/>
                </div>

                <div class="splide__track">
                    <ul class="splide__list">
                        @foreach(\App\Models\Banner::all() as $banner)
                            <li class="splide__slide">
                                <div
                                    class="bg-cover sm:bg-center"
                                    style="background-image:url('{{ $banner->image }}'); background-position:{{ $banner->bg_position }};"
                                >
                                    <div
                                        class="py-48 px-5 text-center sm:w-5/6 sm:px-10 sm:text-left md:px-12 lg:w-3/4 xl:w-2/3 xl:px-24"
                                    >
                                        <h3
                                            class="font-butler text-3xl font-medium text-secondary sm:text-4xl md:text-5xl lg:text-6xl"
                                        >
                                            {!! $banner->text !!}
                                        </h3>
                                        <a
                                            href="{{ $banner->button_link }}"
                                            class="btn btn-primary btn-lg mt-8"
                                        >
                                            {{ $banner->button_text }}
                                        </a>
                                    </div>
                                </div>
                            </li>
                    @endforeach
                    </ul>
                </div>
            </div>

            <div class="flex flex-col py-20 md:flex-row md:py-24">
                <div class="mx-auto flex w-4/5 items-start justify-start pb-3 last:border-r-0 sm:w-1/2 md:w-2/5 md:flex-col md:items-center md:justify-center md:border-r-2 md:border-primary-lighter md:pb-0 md:text-center lg:mx-0 lg:w-1/3 lg:flex-row lg:text-left" >
                    <div>
                        <img
                            src="/assets/img/icons/mentoring-and-training/svg/010-training.svg"
                            class="h-12 w-12 object-contain object-center"
                            alt="icon"
                        />
                    </div>
                    <div class="ml-6 md:mt-3 lg:mt-0">
                        <h3 class="font-hk text-xl font-semibold tracking-wide text-primary">
                            Yogas & Pilates
                        </h3>
                        <p class="font-hk text-base tracking-wide text-secondary-lighter">
                            {{ __('Parcourez le calendrier') }}
                        </p>
                    </div>
                </div>

                <div class="mx-auto flex w-4/5 items-start justify-start pb-3 last:border-r-0 sm:w-1/2 md:w-2/5 md:flex-col md:items-center md:justify-center md:border-r-2 md:border-primary-lighter md:pb-0 md:text-center lg:mx-0 lg:w-1/3 lg:flex-row lg:text-left" >
                    <div>
                        <img
                            src="/assets/img/icons/mentoring-and-training/svg/023-key person.svg"
                            class="h-12 w-12 object-contain object-center"
                            alt="icon"
                        />
                    </div>
                    <div class="ml-6 md:mt-3 lg:mt-0">
                        <h3 class="font-hk text-xl font-semibold tracking-wide text-primary">
                            Therapies
                        </h3>
                        <p class="font-hk text-base tracking-wide text-secondary-lighter">
                            Découvrez nos thérapeutes talentueux
                        </p>
                    </div>
                </div>

                <div class="mx-auto flex w-4/5 items-start justify-start pb-3 last:border-r-0 sm:w-1/2 md:w-2/5 md:flex-col md:items-center md:justify-center md:border-r-2 md:border-primary-lighter md:pb-0 md:text-center lg:mx-0 lg:w-1/3 lg:flex-row lg:text-left">
                    <div>
                        <img
                            src="/assets/img/icons/mentoring-and-training/svg/004-coaching.svg"
                            class="h-12 w-12 object-contain object-center"
                            alt="icon"
                        />
                    </div>
                    <div class="ml-6 md:mt-3 lg:mt-0">
                        <h3 class="font-hk text-xl font-semibold tracking-wide text-primary">
                            {{ __('Workshops') }}
                        </h3>
                        <p class="font-hk text-base tracking-wide text-secondary-lighter">
                            Inscrivez vos enfants le mercredi matin !
                        </p>
                    </div>
                </div>
            </div>
            @if($settings->planning_yoga || $settings->tarifs_yoga)
                <div class="text-center sm:text-left py-5">
                    <h2 class="font-butler text-3xl text-secondary md:text-4xl lg:text-4.5xl" >
                        {{ __('Planning et tarifs des cours de Yoga') }}
                    </h2>
                    <p class="pt-2 font-hk text-lg text-secondary-lighter md:text-xl">
                        {{ __('Informations à titre informationnelles, susceptible de changer pour répondre aux contraintes des différents professeurs.') }}
                    </p>
                    <a
                        href="{{ route('cart.buy_booklets') }}"
                        class="btn btn-primary my-4 btn-sm"
                    >
                        Acheter un nouveau carnet de séance
                    </a>
                </div>
                <div class="lg:flex">
                    @if($settings->planning_yoga)
                        <div class="w-full md:w-1/2 mt-3">
                            <div class="px-4">
                                <img
                                    src="{{ env('MANAGER_URL') .'/storage/'. \App\Models\Setting::where('key', 'samadhi')->first()->planning_yoga }}"
                                    alt="Planning des cours de yoga chez Samadhi"
                                    class="object-cover"
                                />
                            </div>
                        </div>
                    @endif
                    @if($settings->tarifs_yoga)
                        <div class="w-full md:w-1/2 mt-3">
                            <div class="px-4">
                                    <img
                                        src="{{ env('MANAGER_URL') .'/storage/'. \App\Models\Setting::where('key', 'samadhi')->first()->tarifs_yoga }}"
                                        alt="Tarifs des cours de yoga chez Samadhi"
                                        class="object-cover"
                                    />
                            </div>
                        </div>
                    @endif
                @endif
            </div>

            <div class="text-center sm:text-left py-5">
                <h2 class="font-butler text-3xl text-secondary md:text-4xl lg:text-4.5xl" >
                    {{ __('Workshops') }}
                </h2>
                <p class="pt-2 font-hk text-lg text-secondary-lighter md:text-xl">
                    {{ __('Discover our unique workshops, all the year at Samadhi!') }}
                </p>
            </div>

            <div class="grid grid-cols-1 gap-10 pb-20 md:pb-24 lg:grid-cols-2 lg:pb-32">
                @foreach(\App\Models\Workshop::whereNull('desactivated_at')->get() as $workshop)
                    <x-frontend.disciplines.workshops.card :obj="$workshop"/>
                @endforeach
            </div>

            <div class="pb-20 md:pb-24 lg:pb-32">
                <div class="mb-12 flex flex-col items-center justify-between sm:mb-6 sm:flex-row sm:pb-4 lg:pb-0">
                    <div class="text-center sm:text-left">
                        <h2
                            class="font-butler text-3xl text-secondary md:text-4xl lg:text-4.5xl"
                        >
                            Yoga & Pilates
                        </h2>
                        <p class="pt-2 font-hk text-lg text-secondary-lighter md:text-xl">
                            {{ __('Discover our range of courses') }}
                        </p>
                    </div>
                    <a
                        href="/yoga_classes"
                        class="group flex items-center border-b border-primary pt-1 font-hk text-lg text-primary transition-colors hover:border-primary-light sm:pt-0"
                    >
                        {{ __('Show All') }}
                        <i
                            class="bx bx-chevron-right pl-3 pt-2 text-xl text-primary transition-colors group-hover:text-primary-light"
                        ></i>
                    </a>
                </div>
                <x-frontend.disciplines.discipline-carousel :disciplines="$yoga_classes"/>
            </div>
        </div>
        <div class="relative w-full mb-10">
            <div
                class="absolute inset-y-0 right-0 w-13/14 bg-cover bg-center bg-no-repeat"
                style="background-image: url(/assets/img/bg-products.png)"
            ></div>
            <div class="2xl:max-w-screen-xxl relative z-10 mx-auto w-5/6 md:max-w-screen-sm lg:ml-auto lg:mr-10 lg:max-w-full xl:mr-16 xl:w-5/6 2xl:mx-auto">
                @foreach($categories as $category)
                    @if($loop->even)
                        <x-frontend.disciplines.therapies.therapies-container :category="$category"/>
                    @else
                        <x-frontend.disciplines.therapies.therapies-reverse-container :category="$category"/>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    <!-- Splide's CDN  -->
    <script
        src="https://cdn.jsdelivr.net/npm/@splidejs/splide@3.6.12/dist/js/splide.min.js"
        crossorigin="anonymous"
    ></script>

@endsection
