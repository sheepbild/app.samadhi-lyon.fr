@extends('layouts.app')

@section('title', $event->discipline->title)

@section('content')
    <div><!-- unibeautify:enable -->
        <div class="container" x-data="{ activeTab: '{{ request()->get('selected_tab') ?: 'schedule' }}' }">
            <div class="relative flex">
                <div
                    class="ml-auto h-56 w-3/4 bg-cover bg-center bg-no-repeat lg:h-68"
                    @if($event->discipline->image)
                        style="background-image:url(https://manager.samadhi-lyon.fr/storage/{{$event->discipline->image}})"
                    @else
                        style="background-image:url(/assets/img/banner-8.jpg)"
                    @endif
                ></div>
                <div
                    class="c-hero-gradient-bg absolute top-0 left-0 h-56 w-full bg-cover bg-no-repeat lg:h-68"
                >
                    <div class="py-20 px-6 sm:px-12 lg:px-20">
                        <h1
                            class="font-butler text-2xl text-white sm:text-3xl md:text-4.5xl lg:text-5xl"
                        >
                            {{ __('Event for:') }} {{ $event->discipline->title }}
                        </h1>
                        <div class="flex pt-2">
                            <a
                                href="/"
                                class="font-hk text-base text-white transition-colors hover:text-primary"
                            >
                                {{ __('Home') }}
                            </a
                            >
                            <span class="px-2 font-hk text-base text-white">•</span>
                            <span class="font-hk text-base text-white">{{ $event->discipline->title }}</span>
                        </div>
                    </div>
                </div>
            </div>


            <div class="-mx-5 flex flex-col justify-between pt-16 pb-24 lg:flex-row">
                <div class="flex flex-col-reverse justify-between px-5 sm:flex-row-reverse lg:w-1/2 lg:flex-row"
                     @if($event->discipline->image)
                         x-data="{ selectedImage: 'https://manager.samadhi-lyon.fr/storage/{{ $event->discipline->image }}' }"
                     @else
                         x-data="{ selectedImage: 'https://app.samadhi-lyon.fr/assets/img/banner-8.jpg' }"
                    @endif
                >
                    <div
                        class="flex flex-row sm:flex-col sm:pl-5 md:pl-4 lg:pl-0 lg:pr-2 xl:pr-3"
                    >

                        <div class="relative mr-3 w-28 pb-5 sm:w-32 sm:pr-0 lg:w-24 xl:w-28">
                            <div
                                class="relative flex w-full items-center justify-center rounded border border-grey bg-v-pink"
                            >
                                <img
                                    class="cursor-pointer object-cover"
                                    @click="selectedImage = $event.target.src"
                                    alt="{{ $event->discipline->title }}"
                                    src="{{ $event->discipline->image ? 'https://manager.samadhi-lyon.fr/storage/'. $event->discipline->image : '/assets/img/banner-8.jpg' }}"
                                />
                            </div>
                        </div>
                    </div>
                    <div class="relative w-full pb-5 sm:pb-0">
                        <div
                            class="aspect-w-1 aspect-h-1 relative flex items-center justify-center rounded border border-grey bg-v-pink"
                        >
                            <img class="object-cover" alt="{{ $event->discipline->title }}" :src="selectedImage" />
                        </div>
                    </div>
                </div>

                <div class="px-5 pt-8 lg:w-1/2 lg:pt-0">
                    <div class="mb-8 border-b border-grey-dark">
                        <div class="flex items-center">
                            <h2 class="font-butler text-3xl md:text-4xl lg:text-4.5xl">
                                {{ $event->discipline->title }}
                            </h2>
                            {{--                            <p--}}
                            {{--                                class="ml-8 rounded-full bg-primary px-5 py-2 font-hk text-sm font-bold uppercase leading-none text-white"--}}
                            {{--                            >--}}
                            {{--                                20% off--}}
                            {{--                            </p>--}}
                        </div>
                        <div class="flex items-center pt-6 font-hk text-secondary">
                            <div class="w-4/5">
                                <h1 class="text-primary">{{ __('Event date: ') }} {{ $event->date }}</h1>
                            </div>
                        </div>
                        <div class="flex items-center pt-3 font-hk text-secondary">
                            <div class="w-4/5">
                                {{ __('From: ') }} {{ $event->start_time }} {{ __('to: ') }} {{ $event->end_time }}
                            </div>
                        </div>
                        <div class="flex items-center pt-3 pb-8">
                            <x-frontend.disciplines.discipline-rating :discipline="$event->discipline"/>
                        </div>
                    </div>
                    <div class="flex pb-5">
                        <p class="font-hk text-secondary">{{ __('Instructor:') }}</p>
                        <p class="font-hkbold pl-3 text-primary">
                            <a href="{{ route('professionnels.show', $event->discipline->prof->id) }}" target="_blank">
                                {{ $event->discipline->prof->name }}
                            </a>
                        </p>
                    </div>
                    <div class="flex pb-5">
                        <p class="font-hk text-secondary">{{ __('Duration:') }}</p>
                        <p class="font-hkbold pl-3 text-primary">
                            @if($event->discipline->duration)
                                {{ \App\Repositories\Utils::formatTime($event->discipline->duration) }}
                            @endif
                        </p>
                    </div>
                    <div class="group flex pb-8">
                        <button class="btn btn-primary mr-4 md:mr-6 anchor_button" @click="activeTab = 'report'">{{ __('CLASS REPORT') }}</button>
                        <button class="btn btn-outline mr-4 md:mr-6 anchor_button" @click="activeTab = 'professionnel-information'">{{ __('TEACHER') }}</button>
                    </div>
                </div>
            </div>

            {{--            <x-frontend.disciplines.discipline-tab-display :discipline="$event->discipline"/>--}}
        </div>
    </div>

    <!-- Splide's CDN  -->
    <script
        src="https://cdn.jsdelivr.net/npm/@splidejs/splide@3.6.12/dist/js/splide.min.js"
        crossorigin="anonymous">
    </script>
@endsection
