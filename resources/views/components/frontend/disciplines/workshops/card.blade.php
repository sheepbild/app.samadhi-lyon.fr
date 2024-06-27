@props(['obj'])
<div class="relative h-56 bg-cover bg-left bg-no-repeat sm:h-80 sm:bg-center lg:h-68"
     style="background-image:url({{ $obj->image ? 'https://manager.samadhi-lyon.fr/storage/'. $obj->image : '/assets/img/banner-2.jpg' }}); background-position:{{ $obj->bg_position }};">
    <div class="absolute inset-0 px-6 py-14 md:px-10" style="background-color:rgba(255,255,255,0.3)">
        <h3
            class="font-hk text-xl font-semibold text-primary sm:text-2xl md:text-3xl"
        >
            {{ $obj->title }}
        </h3>
        <p
            class="font-hk text-sm font-semibold text-primary sm:text-lg md:text-xl"
        >
            @if($obj->is_for_children && $obj->is_for_adults)
                {{ __('For children and adults') }}
            @elseif($obj->is_for_children)
                {{ __('For children only') }}
            @elseif($obj->is_for_adults)
                {{ __('For adults only') }}
            @endif
        </p>
        <a href="{{ route('workshops.show', $obj->id) }}" class="group flex items-center pt-5">
            <div
                class="flex h-8 w-8 items-center justify-center rounded-full bg-white p-2"
            >
                <i
                    class="bx bx-chevron-right text-xl text-primary transition-colors group-hover:text-primary-light"
                ></i>
            </div>
            <p
                class="-mt-1 pl-3 font-hk font-semibold leading-none text-primary transition-colors group-hover:text-primary-light sm:pl-5 sm:text-lg"
            >
                {{ __('Learn More!') }}
            </p>
        </a>
    </div>
</div>

