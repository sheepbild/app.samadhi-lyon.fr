@props(['therapie'])
<div class="splide__slide  group relative pt-16 md:pt-0">
    <div class="sm:px-5 lg:px-4">
        <div class="relative flex items-center justify-center">
            <div class="aspect-w-1 aspect-h-1 w-full">
                <img
                    @if($therapie->image)
                        src="https://manager.samadhi-lyon.fr/storage/{{$therapie->image}}"
                    @else
                        src="/assets/img/banner-8.jpg"
                    @endif
                    alt=""
                    class="object-cover"
                />
            </div>
            <div
                class="absolute inset-0 flex items-center justify-center bg-secondary bg-opacity-85 opacity-0 transition-opacity group-hover:opacity-100"
            >
                <a
                    href="/therapies/{{ $therapie->id }}"
                    class="mr-3 flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                >
                    <img
                        src="/assets/img/icons/icon-search.svg"
                        class="h-6 w-6"
                        alt="icon search"
                    />
                </a>
                <a
                    href="#"
                    class="flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                >
                    <img
                        src="/assets/img/icons/icon-support.svg"
                        class="h-6 w-6"
                        alt="icon heart"
                    />
                </a>
            </div>
        </div>
        <div class="flex items-center justify-between pt-6">
            <div>
                <p class="font-hk text-base text-secondary">
                    {{ $therapie->title }}
                </p>
                <div class="flex items-center">
                    <div class="flex items-center">
                        <i class="bx bxs-star text-primary"></i>
                    </div>
                    <p class="ml-2 font-hk text-sm text-secondary">
                        avec: {{ $therapie->prof->nom }}
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>

