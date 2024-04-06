@props(['therapies', 'category'])
<div class="flex flex-col-reverse items-center py-16 lg:flex-row">
    <div class="relative mt-8 ml-6 w-full bg-white px-4 pt-8 pb-6 sm:ml-10 lg:mt-0 lg:ml-0 lg:w-3/5 2xl:w-3/4">
        <div class="collection-slider">
            <div class="splide__track">
                <div class="splide__list">
                    @foreach($therapies as $therapie)
                        @if(!($category->id == $therapie->categorie_id && $therapie->prof))
                            @continue
                        @endif
                            <x-therapies-slider :therapie="$therapie"/>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="ml-6 w-full sm:ml-10 lg:ml-0 lg:w-1/3 lg:pl-6 xl:pl-8 2xl:w-1/4">
        <div class="text-center lg:text-right">
            <h2
                class="font-hkbold text-2xl tracking-wide text-white lg:text-xl xl:text-2xl 2xl:text-3xl"
            >
                {{ $category->title }}
            </h2>
            <p class="pt-1 font-hk text-lg text-secondary-lighter">
                Prenez rendez-vous en ligne
            </p>
            <div class="block lg:hidden">
                <a
                    href="/"
                    class="mt-4 inline-block rounded bg-primary px-5 py-4 font-hk text-sm font-semibold uppercase tracking-wide text-white transition-colors hover:bg-primary-light focus:outline-none md:px-8 md:py-5"
                >
                    Voir tout
                </a>
            </div>
        </div>
        <div class="group relative hidden lg:block">
            <div
                class="ml-auto mb-auto mt-8 h-56 bg-cover bg-center bg-no-repeat xl:mt-10 xl:h-68 2xl:mt-14 2xl:h-88"
                style="background-image:url({{ $category->image }}); background-position:right;"
            ></div>
            <div
                class="pointer-events-none absolute inset-0 overflow-hidden bg-secondary opacity-0 transition-all"
            ></div>
        </div>
    </div>
</div>
