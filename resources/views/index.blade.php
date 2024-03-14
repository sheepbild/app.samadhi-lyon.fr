@extends('layouts.app')

@section('content')
    <div><!-- unibeautify:enable -->

        <div class="container" x-data x-init="collectionSliders">
            <div
                class="hero-slider relative"
                x-data
                x-init="new Splide('.hero-slider', { type: 'loop', arrows: false, pagination: true, autoplay: true, interval: 3000, perMove: 1}).mount()"
            >

                <div class="splide__track">
                    <ul class="splide__list">

                        <li class="splide__slide">
                            <div
                                class="bg-cover bg-left bg-no-repeat sm:bg-center"
                                style="background-image:url(https://source.unsplash.com/1000x640/?de-01)"
                            >
                                <div
                                    class="py-48 px-5 text-center sm:w-5/6 sm:px-10 sm:text-left md:px-12 lg:w-3/4 xl:w-2/3 xl:px-24"
                                >
                                    <h3
                                        class="font-butler text-3xl font-medium text-secondary sm:text-4xl md:text-5xl lg:text-6xl"
                                    >
                                        Samadhi Lyon change d'adresse !
                                    </h3>
                                    <a
                                        href="/collection-grid"
                                        class="btn btn-primary btn-lg mt-8"
                                    >En savoir plus</a
                                    >
                                </div>
                            </div>
                        </li>

                        <li class="splide__slide">
                            <div
                                class="bg-cover bg-left bg-no-repeat sm:bg-center"
                                style="background-image:url(https://source.unsplash.com/1000x640/?de-02)"
                            >
                                <div
                                    class="py-48 px-5 text-center sm:w-5/6 sm:px-10 sm:text-left md:px-12 lg:w-3/4 xl:w-2/3 xl:px-24"
                                >
                                    <h3
                                        class="font-butler text-3xl font-medium text-secondary sm:text-4xl md:text-5xl lg:text-6xl"
                                    >
                                        Blake by Elyssi <br/> 30% off
                                    </h3>
                                    <a
                                        href="/collection-grid"
                                        class="btn btn-primary btn-lg mt-8"
                                    >Know more</a
                                    >
                                </div>
                            </div>
                        </li>

                        <li class="splide__slide">
                            <div
                                class="bg-cover bg-left bg-no-repeat sm:bg-center"
                                style="background-image:url(https://source.unsplash.com/1000x640/?de-03)"
                            >
                                <div
                                    class="py-48 px-5 text-center sm:w-5/6 sm:px-10 sm:text-left md:px-12 lg:w-3/4 xl:w-2/3 xl:px-24"
                                >
                                    <h3
                                        class="font-butler text-3xl font-medium text-secondary sm:text-4xl md:text-5xl lg:text-6xl"
                                    >
                                        Découvrez nos cours <br> de yoga/pilates
                                    </h3>
                                    <a
                                        href="/collection-grid"
                                        class="btn btn-primary btn-lg mt-8"
                                    >Know more</a
                                    >
                                </div>
                            </div>
                        </li>

                        <li class="splide__slide">
                            <div
                                class="bg-cover bg-left bg-no-repeat sm:bg-center"
                                style="background-image:url(https://source.unsplash.com/1000x640/?de-04)"
                            >
                                <div
                                    class="py-48 px-5 text-center sm:w-5/6 sm:px-10 sm:text-left md:px-12 lg:w-3/4 xl:w-2/3 xl:px-24"
                                >
                                    <h3
                                        class="font-butler text-3xl font-medium text-secondary sm:text-4xl md:text-5xl lg:text-6xl"
                                    >
                                        Réservez une séance <br> de thérapie
                                    </h3>
                                    <a
                                        href="/collection-grid"
                                        class="btn btn-primary btn-lg mt-8"
                                    >Know more</a
                                    >
                                </div>
                            </div>
                        </li>

                        <li class="splide__slide">
                            <div
                                class="bg-cover bg-left bg-no-repeat sm:bg-center"
                                style="background-image:url(https://source.unsplash.com/1000x640/?de-05)"
                            >
                                <div
                                    class="py-48 px-5 text-center sm:w-5/6 sm:px-10 sm:text-left md:px-12 lg:w-3/4 xl:w-2/3 xl:px-24"
                                >
                                    <h3
                                        class="font-butler text-3xl font-medium text-secondary sm:text-4xl md:text-5xl lg:text-6xl"
                                    >

                                        Apprenez à devenir <br> professeur de yoga/pilates
                                    </h3>
                                    <a
                                        href="/collection-grid"
                                        class="btn btn-primary btn-lg mt-8"
                                    >Know more</a
                                    >
                                </div>
                            </div>
                        </li>

                    </ul>
                </div>
            </div>

            <div class="flex flex-col py-20 md:flex-row md:py-24">

                <div
                    class="mx-auto flex w-4/5 items-start justify-start pb-3 last:border-r-0 sm:w-1/2 md:w-2/5 md:flex-col md:items-center md:justify-center md:border-r-2 md:border-primary-lighter md:pb-0 md:text-center lg:mx-0 lg:w-1/3 lg:flex-row lg:text-left"
                >
                    <div>
                        <img
                            src="/assets/img/icons/icon-shipping.svg"
                            class="h-12 w-12 object-contain object-center"
                            alt="icon"
                        />
                    </div>
                    <div class="ml-6 md:mt-3 lg:mt-0">
                        <h3 class="font-hk text-xl font-semibold tracking-wide text-primary">
                            Yogas & Pilates
                        </h3>
                        <p class="font-hk text-base tracking-wide text-secondary-lighter">
                            Faire une réservation !
                        </p>
                    </div>
                </div>

                <div
                    class="mx-auto flex w-4/5 items-start justify-start pb-3 last:border-r-0 sm:w-1/2 md:w-2/5 md:flex-col md:items-center md:justify-center md:border-r-2 md:border-primary-lighter md:pb-0 md:text-center lg:mx-0 lg:w-1/3 lg:flex-row lg:text-left"
                >
                    <div>
                        <img
                            src="/assets/img/icons/icon-support.svg"
                            class="h-12 w-12 object-contain object-center"
                            alt="icon"
                        />
                    </div>
                    <div class="ml-6 md:mt-3 lg:mt-0">
                        <h3 class="font-hk text-xl font-semibold tracking-wide text-primary">
                            Therapies
                        </h3>
                        <p class="font-hk text-base tracking-wide text-secondary-lighter">
                            Faire une réservation !
                        </p>
                    </div>
                </div>

                <div
                    class="mx-auto flex w-4/5 items-start justify-start pb-3 last:border-r-0 sm:w-1/2 md:w-2/5 md:flex-col md:items-center md:justify-center md:border-r-2 md:border-primary-lighter md:pb-0 md:text-center lg:mx-0 lg:w-1/3 lg:flex-row lg:text-left"
                >
                    <div>
                        <img
                            src="/assets/img/icons/icon-return.svg"
                            class="h-12 w-12 object-contain object-center"
                            alt="icon"
                        />
                    </div>
                    <div class="ml-6 md:mt-3 lg:mt-0">
                        <h3 class="font-hk text-xl font-semibold tracking-wide text-primary">
                            Training
                        </h3>
                        <p class="font-hk text-base tracking-wide text-secondary-lighter">
                            Vérifiez les cours !
                        </p>
                    </div>
                </div>

            </div>

            <div class="text-center sm:text-left pb-5">
                <h2
                    class="font-butler text-3xl text-secondary md:text-4xl lg:text-4.5xl"
                >
                    Therapies
                </h2>
                <p class="pt-2 font-hk text-lg text-secondary-lighter md:text-xl">
                    Be styling, no matter the season!
                </p>
            </div>

            <div class="grid grid-cols-1 gap-10 pb-20 md:pb-24 lg:grid-cols-2 lg:pb-32">
                @foreach($categories as $category)
                    <x-therapies-categories-card :therapie_category="$category"/>
                @endforeach

            </div>


            <div class="pb-20 md:pb-24 lg:pb-32">
                <div class="mb-12 flex flex-col items-center justify-between sm:mb-10 sm:flex-row sm:pb-4 lg:pb-0">
                    <div class="text-center sm:text-left">
                        <h2
                            class="font-butler text-3xl text-secondary md:text-4xl lg:text-4.5xl"
                        >
                            Yoga & Pilates
                        </h2>
                        <p class="pt-2 font-hk text-lg text-secondary-lighter md:text-xl">
                            Be styling, no matter the season!
                        </p>
                    </div>
                    <a
                        href="/yoga_pilates"  {{-- TO DO: Create a page where you can the complete list of classes--}}
                    class="group flex items-center border-b border-primary pt-1 font-hk text-lg text-primary transition-colors hover:border-primary-light sm:pt-0"
                    >
                        Show all
                        <i
                            class="bx bx-chevron-right pl-3 pt-2 text-xl text-primary transition-colors group-hover:text-primary-light"
                        ></i>
                    </a>
                </div>
                <x-service-carousel :yoga_classes="$yoga_classes"/>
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
                        <x-therapies-container :therapies="$therapies" :category="$category"/>
                    @else
                        <x-therapies-reverse-container :therapies="$therapies" :category="$category"/>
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
