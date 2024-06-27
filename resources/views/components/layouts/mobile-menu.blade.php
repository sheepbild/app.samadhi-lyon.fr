<div
    class="pointer-events-none fixed inset-x-0 z-50 pt-20 opacity-0 transition-all md:top-28"
    :class="{ 'opacity-100 pointer-events-auto': mobileMenu }"
>
    <div
        class="absolute left-0 top-0 z-40 w-full bg-white px-6 shadow-sm sm:w-1/2"
    >
        <a
            href="/"
            class="block w-full cursor-pointer border-b border-grey-dark py-3 font-hk font-medium text-secondary"
        >
            {{ __('Home') }}
        </a>
        <a
            href="{{ route('about') }}"
            class="block w-full cursor-pointer border-b border-grey-dark py-3 font-hk font-medium text-secondary"
        >
            {{ __('Discover the place') }}
        </a>
        <div
            class="block w-full border-b border-grey-dark py-3"
            x-data="{
                isParentAccordion1Open: false
            }"
        >
            <div
                class="flex items-center justify-between"
                @click="isParentAccordion1Open = !isParentAccordion1Open"
            >
                <span
                    class="block font-hk font-medium transition-colors"
                    :class="isParentAccordion1Open ? 'text-primary' : 'text-secondary'"
                >
                    Yoga & Pilates
                </span>
                <i
                    class="bx text-xl text-secondary"
                    :class="isParentAccordion1Open ? 'bx-chevron-down' : 'bx-chevron-left'"
                ></i>
            </div>
            <div
                class="transition-all"
                :class="isParentAccordion1Open ? 'max-h-infinite' : 'max-h-0 overflow-hidden'"
            >
                <div
                    x-data="{
                    isAccordion1Open: false
                }"
                >
                    <div
                        class="flex items-center pt-3"
                        @click="isAccordion1Open = !isAccordion1Open"
                    >
                        <i
                            class="bx pr-3 text-xl transition-colors"
                            :class="isAccordion1Open ? 'bx-chevron-down text-secondary' : 'bx-chevron-right text-grey-darkest'"
                        ></i>
                        <a
                            href="{{ route('yoga_classes.index') }}"
                            class="font-hk font-medium transition-colors"
                            :class="isAccordion1Open ? 'text-primary' : 'text-grey-darkest'"
                        >{{ __('Current Classes') }}</a
                        >
                    </div>
                    <div
                        class="pl-12 transition-all"
                        :class="isAccordion1Open ? 'max-h-infinite' : 'max-h-0 overflow-hidden'"
                    >
                        @foreach(App\Models\Yoga::whereNull('desactivated_at')->get()->sortByDesc('auto_following_events') as $yoga)
                            <a
                                href="{{ route('yoga_classes.show', $yoga->id) }}"
                                class="mt-2 block font-hk font-medium text-secondary"
                            >
                                {{ $yoga->title }}
                                @if($yoga->auto_following_events)
                                    <span class="inline-flex items-center bg-white rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">
                                        {{ $yoga->auto_following_events }}
                                    </span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
                <div
                    x-data="{
                    isAccordion2Open: false
                }"
                >
                    <div
                        class="flex items-center pt-3"
                        @click="isAccordion2Open = !isAccordion2Open"
                    >
                        <i
                            class="bx pr-3 text-xl transition-colors"
                            :class="isAccordion2Open ? 'bx-chevron-down text-secondary' : 'bx-chevron-right text-grey-darkest'"
                        ></i>
                        <a
                            href="{{ route('yoga_classes.index') }}"
                            class="font-hk font-medium transition-colors"
                            :class="isAccordion2Open ? 'text-primary' : 'text-grey-darkest'"
                        >
                            <span style="color:#e5c74d;">
                                @svg('tabler-crown')
                            </span>&nbsp;
                            {{ __('Pilates reformer') }}
                        </a>
                    </div>
                    <div
                        class="pl-12 transition-all"
                        :class="isAccordion2Open ? 'max-h-infinite' : 'max-h-0 overflow-hidden'"
                    >
                        @foreach(App\Models\Yoga::whereNull('desactivated_at')->where('company', 'cp pilates')->get()->sortByDesc('auto_following_participants')->take('6') as $yoga)
                            <a
                                href="{{ route('yoga_classes.show', $yoga->id) }}"
                                class="mt-2 block font-hk font-medium text-secondary"
                            >
                                {{ $yoga->title }}
                                @if($yoga->auto_following_participants)
                                    <span class="inline-flex items-center bg-white rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">
                                        {{ $yoga->auto_following_participants }}
                                    </span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>


        <div
            class="block w-full border-b border-grey-dark py-3"
            x-data="{
                isParentAccordion2Open: false
            }"
        >
            <div
                class="flex items-center justify-between"
                @click="isParentAccordion2Open = !isParentAccordion2Open"
            >
        <span
            class="block font-hk font-medium transition-colors"
            :class="isParentAccordion2Open ? 'text-primary' : 'text-secondary'"
        >
            Thérapies
        </span
        >
                <i
                    class="bx text-xl text-secondary"
                    :class="isParentAccordion2Open ? 'bx-chevron-down' : 'bx-chevron-left'"
                ></i>
            </div>
            <div
                class="transition-all"
                :class="isParentAccordion2Open ? 'max-h-infinite' : 'max-h-0 overflow-hidden'"
            >
                @foreach(App\Models\TherapieCategorie::all() as $cat)
                    @if($cat->therapies->count())
                        <div
                            x-data="{
                            isAccordion{{ $cat->id }}Open: false
                        }"
                        >
                            <div
                                class="flex items-center pt-3"
                                @click="isAccordion{{ $cat->id }}Open = !isAccordion{{ $cat->id }}Open"
                            >
                                <i
                                    class="bx pr-3 text-xl transition-colors"
                                    :class="isAccordion{{ $cat->id }}Open ? 'bx-chevron-down text-secondary' : 'bx-chevron-right text-grey-darkest'"
                                ></i>
                                <a
                                    href="{{ route('yoga_classes.index') }}"
                                    class="font-hk font-medium transition-colors"
                                    :class="isAccordion{{ $cat->id }}Open ? 'text-primary' : 'text-grey-darkest'"
                                >{{ $cat->title }}</a
                                >
                            </div>
                            <div
                                class="pl-12 transition-all"
                                :class="isAccordion{{ $cat->id }}Open ? 'max-h-infinite' : 'max-h-0 overflow-hidden'"
                            >
                                @foreach($cat->therapies->whereNull('desactivated_at')->take(3) as $therapy)
                                    <a
                                        href="{{ route('therapies.show', $therapy->id) }}"
                                        class="mt-2 block font-hk font-medium text-secondary"
                                    >
                                        {{ $therapy->title }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
        <a
            href="{{ route('trainings.index') }}"
            class="block border-b-2 @if(session()->get('link') == 'trainings') border-primary text-primary font-bold @else border-white text-secondary @endif px-2 font-hk text-lg transition-all hover:border-primary hover:font-bold hover:text-primary"
        ></a
        >
        <a
            href="{{ route('trainings.index') }}"
            class="block w-full cursor-pointer border-b border-grey-dark py-3 font-hk font-medium text-secondary"
        >
            {{ __('Trainings') }}
        </a>
        <a
            href="{{ route('workshops.index') }}"
            class="block w-full cursor-pointer border-b border-grey-dark py-3 font-hk font-medium text-secondary"
        >
            {{ __('Workshops') }}
        </a>
        <div class="my-8">
            <a
                href="/login"
                class="btn btn-primary mb-4 w-full"
                aria-label="Login button"
            >{{ __('Login Account') }}</a
            >

            <a
                href="/register"
                class="block pl-3 text-center font-hk text-secondary underline md:text-lg"
            >
                {{ __('Create a new account') }}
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

<div
    class="pointer-events-none absolute inset-x-0 z-50 opacity-0"
    :class="{ 'opacity-100 pointer-events-auto': mobileCart }"
>
    <div
        class="absolute right-0 top-0 z-10 w-full rounded bg-white px-6 py-6 shadow-sm sm:w-1/2"
    >
        <div
            class="flex items-center justify-between border-b border-grey-dark pb-2"
        >
            <div class="flex items-center">
                <i
                    class="bx bx-x mr-2 cursor-pointer text-2xl text-grey-darkest sm:text-3xl"
                ></i>
                <div class="mx-0 flex h-20 w-20 items-center justify-center rounded">
                    <div
                        class="mx-auto h-16 w-16 bg-cover bg-center bg-no-repeat"
                        {{--style="background-image: url(/assets/img/unlicensed/backpack-1.png)"--}}
                    ></div>
                </div>
                <div class="pl-2">
          <span class="block font-hk text-base text-grey-darkest"
          >Winter Bag</span
          >
                    <span class="mt-2 font-hk text-base text-secondary">$19</span>
                </div>
            </div>
            <div class="flex items-center pl-3">
        <span
            class="flex h-6 w-6 items-center justify-center rounded-full border border-primary"
        ><i class="bx bx-minus text-primary"></i
            ></span>
                <span class="font-hkbold block px-2 text-lg text-primary">1</span>
                <span
                    class="flex h-6 w-6 items-center justify-center rounded-full border border-primary"
                ><i class="bx bx-plus text-primary"></i
                    ></span>
            </div>
        </div>
        <div
            class="flex items-center justify-between border-b border-grey-dark pb-2"
        >
            <div class="flex items-center">
                <i
                    class="bx bx-x mr-2 cursor-pointer text-2xl text-grey-darkest sm:text-3xl"
                ></i>
                <div class="mx-0 flex h-20 w-20 items-center justify-center rounded">
                    <div
                        class="mx-auto h-16 w-16 bg-cover bg-center bg-no-repeat"
                        {{--style="background-image: url(/assets/img/unlicensed/backpack-1.png)"--}}
                    ></div>
                </div>
                <div class="pl-2">
          <span class="block font-hk text-base text-grey-darkest"
          >Winter Bag</span
          >
                    <span class="mt-2 font-hk text-base text-secondary">$19</span>
                </div>
            </div>
            <div class="flex items-center pl-3">
        <span
            class="flex h-6 w-6 items-center justify-center rounded-full border border-primary"
        ><i class="bx bx-minus text-primary"></i
            ></span>
                <span class="font-hkbold block px-2 text-lg text-primary">1</span>
                <span
                    class="flex h-6 w-6 items-center justify-center rounded-full border border-primary"
                ><i class="bx bx-plus text-primary"></i
                    ></span>
            </div>
        </div>
        <div class="flex justify-between pt-4">
            <span class="font-hkbold text-lg text-secondary">Total</span>
            <span class="font-hkbold text-lg text-secondary">$38</span>
        </div>
        <button
            type="submit"
            class="btn btn-primary mt-5 w-full"
            aria-label="Login button"
        >
            Checkout
        </button>
        <a
            href="/cart"
            class="mt-4 block pl-3 text-center font-hk text-secondary underline md:text-lg"
        >Go to cart page</a
        >
    </div>
</div>
