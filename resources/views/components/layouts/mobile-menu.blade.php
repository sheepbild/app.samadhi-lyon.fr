<div
    class="pointer-events-none fixed inset-x-0 z-50 pt-20 opacity-0 transition-all md:top-28" style="height:60vh; overflow-y: scroll;"
    :class="{ 'opacity-100 pointer-events-auto': mobileMenu }"
>
    <div
        class="absolute left-0 top-0 z-40 w-full bg-grey-light px-6 shadow-sm sm:w-1/2"
    >
        <a
            href="/"
            class="block w-full cursor-pointer border-b border-grey-dark py-3 font-hk font-medium text-secondary"
        >
            {{ __('Home') }}
        </a>
        <a
            href="{{ route('yoga_classes.index') }}"
            class="block w-full cursor-pointer border-b border-grey-dark py-3 font-hk font-medium text-secondary"
        >
            {{ __('Yoga & Pilates') }}
        </a>
        <a
            href="{{ route('pilates.index') }}"
            class="block w-full cursor-pointer border-b border-grey-dark py-3 font-hk font-medium text-secondary"
        >
            {{ __('Pilates Reformer') }}
        </a>
        <a
            href="{{ route('therapies.index', 'therapy') }}"
            class="block w-full cursor-pointer border-b border-grey-dark py-3 font-hk font-medium text-secondary"
        >
            {{ __('Thérapies douces') }}
        </a>
        <a
            href="{{ route('therapies.index', 'massage') }}"
            class="block w-full cursor-pointer border-b border-grey-dark py-3 font-hk font-medium text-secondary"
        >
            {{ __('Massages') }}
        </a>
        <a
            href="{{ route('trainings.index') }}"
            class="block w-full cursor-pointer border-b border-grey-dark py-3 font-hk font-medium text-secondary"
        >
            {{ __('Formations') }}
        </a>
        <a
            href="{{ route('workshops.index') }}"
            class="block w-full cursor-pointer border-b border-grey-dark py-3 font-hk font-medium text-secondary"
        >
            {{ __('Evènements') }}
        </a>
        <a
            href="{{ route('about') }}"
            class="block w-full cursor-pointer border-b border-grey-dark py-3 font-hk font-medium text-secondary"
        >
            {{ __('Contact') }}
        </a>
        <div class="my-8">
            <a
                href="/login"
                class="btn btn-primary mb-4 w-full"
                aria-label="Login button"
            >{{ __('Connexion') }}</a
            >

            <a
                href="/register"
                class="block pl-3 text-center font-hk text-secondary underline md:text-lg"
            >
                {{ __('Nouveau compte') }}
            </a>
        </div>
    </div>
</div>

{{--<div
    class="pointer-events-none absolute inset-x-0 top-20 z-50 opacity-0 lg:top-28"
    :class="{ 'opacity-100 pointer-events-auto': mobileSearch }"
>
    <div class="container">
        <div class="z-10 w-full rounded bg-white shadow-sm sm:w-1/2 lg:w-1/4">
            <form
                action="/search"
                class="flex items-center rounded-md border border-grey-dark px-4 py-3"
            >
                <input
                    type="text"
                    name="search"
                    class="w-full border-grey-dark font-hk font-medium text-secondary placeholder-grey-darkest outline-none focus:border-primary focus:outline-none focus:ring focus:ring-primary"
                    placeholder="Search for a product"
                />
                <button
                    class="flex items-center focus:border-transparent focus:outline-none"
                >
                    <i class="bx bx-search ml-4 text-xl text-primary"></i>
                </button>
            </form>
        </div>
    </div>
</div>--}}
