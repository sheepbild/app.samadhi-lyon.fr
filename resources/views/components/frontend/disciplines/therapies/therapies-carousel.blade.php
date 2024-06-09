@props(['therapies', 'category'])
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
                    2000: {
                        perPage: 3,
                        padding: {
                            left: 20,
                            right: 20,
                        },
                    },
                    1535: {
                        perPage: 2,
                        padding: {
                            left: 10,
                            right: 10,
                        },
                    },
                    625: {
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
        <div class="splide__list">
            @foreach($therapies as $therapie)
                @if(!($category->id == $therapie->categorie_id && $therapie->prof))
                    @continue
                @endif
                <x-frontend.disciplines.carousel-slider :discipline="$therapie"/>
            @endforeach
        </div>
    </div>
</div>
