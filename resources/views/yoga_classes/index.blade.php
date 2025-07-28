@extends('layouts.app')

@section('title', __('All Yoga & Pilate Classes'))

@section('content')
    <div><!-- unibeautify:enable -->
        <div class="container pb-12 sm:pb-16">
            <div class="relative flex">
                <div
                    class="h-56 w-full bg-cover bg-center bg-no-repeat lg:h-68"
                    style="background-image:url({{ optional(\App\Models\Banner::where('model', 'yoga')->first())->image }}); background-size:cover; background-position:87% 87%"
                ></div>
                <div
                    class="absolute top-0 left-0 h-56 w-full bg-cover bg-no-repeat lg:h-68"
                >
                    <div class="py-20 px-6 sm:px-12 lg:px-20">
                        <h1
                            class="font-butler text-2xl text-white sm:text-3xl md:text-4.5xl lg:text-5xl"
                        >
                            {{ __('Cours de yoga & pilates') }}
                        </h1>
                        <div class="flex pt-2">
                            <a
                                href="{{ route('home') }}"
                                class="font-hk text-base text-white transition-colors hover:text-primary"
                            >
                                {{ __('Home') }}
                            </a>
                            <span class="px-2 font-hk text-base text-white">•</span>
                            <span class="font-hk text-base text-white">{{ __('Cours de yoga & pilates') }}</span>
                        </div>
                    </div>
                </div>
            </div>
            {{--<div class="flex flex-col justify-between py-10 sm:flex-row">
                <div class="flex items-center justify-start">
                    <i class="bx bxs-filter-alt text-xl text-primary"></i>
                    <p class="block px-2 font-hk leading-none text-secondary md:text-lg">
                        {{ __('Filter') }}
                    </p>
                    <div class="flex items-center rounded border border-grey-darker p-2">
                        <a href="/collection-list"
                        ><i
                                class="bx bx-menu block text-xl leading-none text-grey-darker transition-colors hover:text-secondary-light"
                            ></i
                            ></a>
                        <div class="mx-2 h-4 w-px bg-grey-darker"></div>
                        <a href="/collection-grid"
                        ><i
                                class="bx bxs-grid block text-xl leading-none text-grey-darker transition-colors hover:text-secondary-light"
                            ></i
                            ></a>
                    </div>
                </div>
                <div class="mt-6 flex w-80 items-center justify-start sm:mt-0 sm:justify-end">
    <span class="mr-2 -mt-2 inline-block font-hk text-secondary md:text-lg"
    >{{ __('Sort by:') }}</span
    >
                    <select class="form-select w-2/3">
                        <option value="0">{{ __('Best Match') }}</option>
                        <option value="1">{{ __('Senority : Old - New') }}</option>
                        <option value="2">{{ __('Price: High - Low') }}</option>
                    </select>
                </div>
            </div>--}}

            <div class="text-left py-5">
                <h1
                    class="font-hk text-xl font-medium text-secondary md:text-2xl"
                >
                    Notre planning
                </h1>
                <p class="pt-2 font-hk text-secondary">
                    Nos cours de yoga
                </p>
            </div>
            <div class="w-full mx-auto" id="cal_div">
                <x-calendar discipline_type="yoga" company="samadhi"/>
            </div>
            <div class="md:flex space-x-4">
                <div class="text-left w-full md:w-1/2 pt-5">
                    <h1
                        class="font-hk text-xl font-medium text-secondary sm:text-left md:text-2xl"
                    >
                    Nos différents cours
                    </h1>
                    <p class="pt-2 font-hk text-secondary">
                        Cliquez pour en savoir plus
                    </p>
                    <ul role="list" class="divide-y divide-gray-100 mt-6 rounded border border-grey-darker">
                        @foreach($yogas as $object)
                            <a
                                class="bg-white hover:bg-grey-light"
                                href="
                                    @if(str_contains(url()->current(), 'yoga'))
                                        {{ route('yoga_classes.show', ['yoga_class' => $object]) }}
                                    @elseif(str_contains(url()->current(), 'therapie'))
                                        {{ route('therapies.show', ['therapie' => $object]) }}
                                    @elseif(str_contains(url()->current(), 'training'))
                                        {{ route('trainings.show',  ['training' => $object]) }}
                                    @elseif(str_contains(url()->current(), 'workshop'))
                                        {{  route('workshops.show',  ['workshop' => $object]) }}
                                    @endif
                                "
                            >
                                <li class="flex gap-x-4 py-5 px-4">
                                <img class="h-12 w-12 flex-none rounded-full bg-gray-50"
                                     @if($object->image)
                                         src="{{ env('MANAGER_URL') .'/storage/'. $object->image }}"
                                     @else
                                         src="/assets/img/banner-8.webp"
                                     @endif alt=""
                                >
                                <div class="flex-auto">
                                  <div class="flex items-baseline justify-between gap-x-4">
                                    <p class="text-sm font-semibold leading-6 text-gray-900">{{ $object->title }}</p>
                                    <p class="flex-none text-xs text-gray-600">
                                      {{ __('With:') }} {{ $object->prof->first_name }}
                                    </p>
                                  </div>
                                  <p class="mt-1 line-clamp-2 text-sm leading-6 text-gray-600">
                                    {{ strip_tags($object->short_description) }}
                                  </p>
                                </div>
                            </li>
                            </a>
                        @endforeach
                    </ul>
                </div>
                <div class="text-left w-full md:w-1/2 pt-5" id="booklet_anchor">
                    <div class="flex">
                        <div class="mr-auto">
                            <h1
                                class="font-hk text-xl font-medium text-secondary sm:text-left md:text-2xl"
                            >
                                Nos carnets d'offre
                            </h1>
                            <p class="pt-2 font-hk text-secondary">
                                Sélectionnez un ou plusieurs carnet d'offre
                            </p>
                        </div>
                        <div class="my-4">
                            <a href="{{ route('subscriptions.company', 'samadhi') }}"
                               class="inline-flex items-center rounded-md bg-primary px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-light transition-all font-hk">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-4 w-4 mr-2">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 2.994v2.25m10.5-2.25v2.25m-14.252 13.5V7.491a2.25 2.25 0 0 1 2.25-2.25h13.5a2.25 2.25 0 0 1 2.25 2.25v11.251m-18 0a2.25 2.25 0 0 0 2.25 2.25h13.5a2.25 2.25 0 0 0 2.25-2.25m-18 0v-7.5a2.25 2.25 0 0 1 2.25-2.25h13.5a2.25 2.25 0 0 1 2.25 2.25v7.5m-6.75-6h2.25m-9 2.25h4.5m.002-2.25h.005v.006H12v-.006Zm-.001 4.5h.006v.006h-.006v-.005Zm-2.25.001h.005v.006H9.75v-.006Zm-2.25 0h.005v.005h-.006v-.005Zm6.75-2.247h.005v.005h-.005v-.005Zm0 2.247h.006v.006h-.006v-.006Zm2.25-2.248h.006V15H16.5v-.005Z" />
                                </svg>
                                Vous préférez un abonnement?
                            </a>
                        </div>
                    </div>
                    <x-dashboard.payment-form :mode="0" :booklet_active="$booklet_active"/>
                </div>
            </div>
        </div>
@endsection
