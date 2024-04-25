@props(['discipline'])
<div class="splide__slide group relative pt-16 md:pt-0">
    <div class="sm:px-5 lg:px-4">
        <div class="relative flex items-center justify-center">
            <div class="aspect-w-1 aspect-h-1 w-full">
                <img
                    @if($discipline->image)
                        src="https://manager.samadhi-lyon.fr/storage/{{$discipline->image}}"
                    @else
                        src="/assets/img/banner-8.jpg"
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
                    @if(! $discipline->categorie_id)
                        href="{{ route('yoga_classes.show', ['yoga_class' => $discipline]) }}"
                    @else
                        href="{{ route('therapies.show', ['therapie' => $discipline]) }}"
                    @endif
                    class="mr-3 flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                >
                    <img
                        src="/assets/img/icons/icon-search.svg"
                        class="h-6 w-6"
                        alt="icon cart"
                    />
                </a>
                {{-- book a class --}}
                <a
                    @if(! $discipline->categorie_id)
                        href="{{ route('calendar', ['yoga_class' => $discipline]) }}"
                    @else
                        href="#"
                    @endif
                    class="mr-3 flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                >
                    <img
                        src="/assets/img/icons/icon-support.svg"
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
        <a href="#" class="flex items-center justify-between pt-6">
            <div>
                <h3 class="font-hk text-base text-secondary">
                    {{ $discipline->title }}
                </h3>
                <div class="flex items-center">
                    <div class="flex items-center">
                        <i class="bx bxs-star text-primary"></i>
                        <i class="bx bxs-star text-primary"></i>
                        <i class="bx bxs-star text-primary"></i>
                        <i class="bx bxs-star text-primary"></i>
                        <i class="bx bxs-star text-primary"></i>
                    </div>
                    <span class="ml-2 font-hk text-sm text-secondary">
                        avec: {{ $discipline->prof->nom }}
                    </span>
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
