@props(['therapie_category'])
<div class="relative h-56 bg-cover bg-left bg-no-repeat sm:h-80 sm:bg-center lg:h-68"
     style="background-image:url({{ $therapie_category->image }}); background-position:{{ $therapie_category->bg_position }};">
    <div class="absolute inset-0 px-6 py-14 md:w-2/3 md:px-10">
        <h3
            class="font-hk text-xl font-semibold text-secondary sm:text-2xl md:text-3xl"
        >
            {{ $therapie_category->title }}
        </h3>
        <a href="/collection-list" class="group flex items-center pt-5">
            <div
                class="flex h-8 w-8 items-center justify-center rounded-full bg-white p-2"
            >
                <i
                    class="bx bx-chevron-right text-xl text-primary transition-colors group-hover:text-v-red"
                ></i>
            </div>
            <p
                class="-mt-1 pl-3 font-hk font-semibold leading-none text-primary transition-colors group-hover:text-v-red sm:pl-5 sm:text-lg"
            >
                {{ __('Learn More!') }}
            </p>
        </a>
    </div>
</div>

