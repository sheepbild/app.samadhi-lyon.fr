@extends('layouts.app')

@section('content')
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
        <div
            class="product-slider relative"
            x-data
            x-init="
            new Splide($el, {
                type: 'loop',
                start: 1,
                perPage: 4,
                gap: 0,
                perMove: 1,
                rewind: true,
                pagination: false,
                padding: {
                    left: 50,
                    right: 50,
                },
                breakpoints: {
                    1024: {
                        perPage: 3,
                        padding: {
                            left: 20,
                            right: 20,
                        },
                    },
                    768: {
                        perPage: 2,
                        padding: {
                            left: 10,
                            right: 10,
                        },
                    },
                    600: {
                        perPage: 1,
                        padding: {
                            left: 0,
                            right: 0,
                        },
                    },
                },
            })
            .mount();
         "
        >

            <!--Splide Arrows-->
            <div class="splide__arrows">
                <div
                    class="splide__arrow--prev group absolute left-25 top-50 z-30 -translate-y-1/2 transform cursor-pointer rounded-full border border-grey-dark bg-grey shadow-md transition-all hover:bg-primary sm:left-35 md:left-0"
                >
                    <div class="flex h-12 w-12 items-center justify-center">
                        <i
                            class="bx bx-chevron-left text-3xl leading-none text-primary transition-colors group-hover:text-white"
                        ></i>
                    </div>
                </div>
                <div
                    class="splide__arrow--next group absolute right-25 top-50 z-30 -translate-y-1/2 transform cursor-pointer rounded-full border border-grey-dark bg-grey shadow-md transition-all hover:bg-primary sm:right-35 md:right-0"
                >
                    <div class="flex h-12 w-12 items-center justify-center">
                        <i
                            class="bx bx-chevron-right text-3xl leading-none text-primary transition-colors group-hover:text-white"
                        ></i>
                    </div>
                </div>
            </div>
            <!--Splide JS-->
            <div class="splide__track">
                <div class="splide__list relative pt-12">
                    @foreach($yoga_classes as $yoga_class)
                        @if (! $yoga_class->professionnel)
                            @continue
                        @endif
                        <x-carousel-slider :yoga_class="$yoga_class"/>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
