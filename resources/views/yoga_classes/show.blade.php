@extends('layouts.app')

@section('title', $yoga_class->title)

@section('content')
    <div><!-- unibeautify:enable -->
        <div class="container" x-data="{ activeTab: '{{ request()->get('selected_tab') ?: 'schedule' }}' }">
            <div class="relative flex">
                <div
                    class="ml-auto h-56 w-3/4 bg-cover bg-center bg-no-repeat lg:h-68"
                    @if($yoga_class->image)
                        style="background-image:url({{ env('MANAGER_URL') .'/storage/'. $yoga_class->image }})"
                    @else
                        style="background-image:url(/assets/img/banner-8.webp)"
                    @endif
                ></div>
                <div
                    class="c-hero-gradient-bg absolute top-0 left-0 h-56 w-full bg-cover bg-no-repeat lg:h-68"
                >
                    <div class="py-20 px-6 sm:px-12 lg:px-20">
                        <h1
                            class="font-butler text-2xl text-white sm:text-3xl md:text-4.5xl lg:text-5xl"
                        >
                            {{ $yoga_class->title }}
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
                            <span class="font-hk text-base text-white">{{ $yoga_class->title }}</span>
                        </div>
                    </div>
                </div>
            </div>


            <div class="-mx-5 flex flex-col justify-between pt-16 pb-24 lg:flex-row">
                <div class="flex flex-col-reverse justify-between px-5 sm:flex-row-reverse lg:w-1/2 lg:flex-row"
                     @if($yoga_class->image)
                         x-data="{ selectedImage: '{{ env('MANAGER_URL') .'/storage/'. $yoga_class->image }}' }"
                     @else
                         x-data="{ selectedImage: 'https://app.samadhi-lyon.fr/assets/img/banner-8.webp' }"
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
                                    alt="{{ $yoga_class->title }}"
                                    src="{{ $yoga_class->image ? env('MANAGER_URL') .'/storage/'. $yoga_class->image : '/assets/img/banner-8.webp' }}"
                                />
                            </div>
                        </div>
                    </div>
                    <div class="relative w-full pb-5 sm:pb-0">
                        <div
                            class="aspect-w-1 aspect-h-1 relative flex items-center justify-center rounded border border-grey bg-v-pink"
                        >
                            <img class="object-cover" alt="{{ $yoga_class->title }}" :src="selectedImage" />
                        </div>
                    </div>
                </div>

                <div class="px-5 pt-8 lg:w-1/2 lg:pt-0">
                    <div class="mb-8 border-b border-grey-dark">
                        <div class="flex items-center">
                            <h2 class="font-butler text-3xl md:text-4xl lg:text-4.5xl">
                                {{ $yoga_class->title }}
                            </h2>
{{--                            <p--}}
{{--                                class="ml-8 rounded-full bg-primary px-5 py-2 font-hk text-sm font-bold uppercase leading-none text-white"--}}
{{--                            >--}}
{{--                                20% off--}}
{{--                            </p>--}}
                        </div>
                        <div class="flex items-center pt-3 font-hk text-secondary">
                            <div class="w-4/5">
                                {!! str_replace('/storage/', env('MANAGER_URL') .'/storage/', $yoga_class->description) !!}
                            </div>
{{--                            <span class="pl-5 font-hk text-xl text-grey-darker line-through"--}}
{{--                            >${{  $yoga_class->prix_seance_base  }}</span--}}
{{--                            >--}}
                        </div>
                        <div class="flex items-center pt-3 pb-8">
                            <x-frontend.disciplines.discipline-rating :discipline="$yoga_class"/>
                        </div>
                    </div>
                    <div class="flex pb-5">
                        <p class="font-hk text-secondary">{{ __('Instructor:') }}</p>
                        <p class="font-hkbold pl-3 text-primary">
                            <a href="{{ route('professionnels.show', $yoga_class->prof->id) }}" target="_blank">
                                {{ $yoga_class->prof->name }}
                            </a>
                        </p>
                    </div>
                    <div class="flex pb-5">
                        <p class="font-hk text-secondary">{{ __('Duration:') }}</p>
                        <p class="font-hkbold pl-3 text-primary">
                            @if($yoga_class->duration)
                                {{ \App\Repositories\Utils::formatTime($yoga_class->duration) }}
                            @endif
                        </p>
                    </div>
                    @if($yoga_class->is_for_children || $yoga_class->is_for_adults)
                        <div class="flex pb-5">
                            <p class="font-hk text-secondary">
                                @if($yoga_class->is_for_children && $yoga_class->is_for_adults)
                                    {{ __('For children and adults') }}
                                @elseif($yoga_class->is_for_children)
                                    {{ __('For children only') }}
                                @elseif($yoga_class->is_for_adults)
                                    {{ __('For adults only') }}
                                @endif
                            </p>
                        </div>
                    @endif
                    <div class="flex pb-5">
                        <p class="font-hk text-secondary">{{ __('Next course:') }}</p>
                        <p class="font-hkbold pl-3 text-primary">
                            @if($event)
                                {{ \App\Repositories\Utils::formatDateTime($event->start) }}
                                ({{ \App\Repositories\Utils::delay($event->start) }})
                            @else
                                {{ __('No next course') }}
                            @endif
                        </p>
                    </div>
                    <div class="flex pb-5">
                        <p class="font-hk text-secondary">
                            <span class="pr-2">Tags:</span>
                            @if(!$yoga_class->tag()->first())
                                <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">
                                    {{ __('No tags') }}
                                </span>
                            @else
                                @foreach($yoga_class->tag as $tag)
                                    <x-frontend.disciplines.tags :tag="$tag"/>
                                @endforeach
                            @endif
                        </p>
                    </div>
                    <div class="group flex pb-8">
                        <button class="btn btn-primary mr-4 md:mr-6 anchor_button" @click="activeTab = 'schedule'">{{ __('CALENDAR') }}</button>
                        <button class="btn btn-outline mr-4 md:mr-6 anchor_button" @click="activeTab = 'professionnel-information'">{{ __('TEACHER') }}</button>
                        @if($yoga_class->reviews->count())
                            <button class="btn btn-primary anchor_button" @click="activeTab = 'reviews'">{{ __('REVIEWS') }}</button>
                        @endif
                    </div>
                </div>
            </div>

            <x-frontend.disciplines.discipline-tab-display :discipline="$yoga_class" :events="$events" :nextDate="$nextDate" discipline_type="yoga"/>

            <div class="pb-20 md:pb-32">
                <div class="mb-4 md-mb-12 text-center">
                    <h2 class="font-butler text-3xl text-secondary md:text-4xl lg:text-4.5xl">
                        {{ __('Related Disciplines') }}
                    </h2>
                    <p
                        class="pt-2 pb-6 font-hk text-lg text-secondary-lighter sm:pb-8 md:text-xl lg:pb-0"
                    >
                        {{ __('Discover other disciplines that may interest you') }}
                    </p>
                </div>
                <x-frontend.disciplines.discipline-carousel :disciplines="$yoga_classes"/>
            </div>
            {{--<div class="pb-20 md:pb-32">
                <div class="mb-12 text-center">
                    <h2 class="font-butler text-3xl text-secondary md:text-4xl lg:text-4.5xl">
                        {{ __('Therapies & massages') }}
                    </h2>
                    <p
                        class="pt-2 pb-6 font-hk text-lg text-secondary-lighter sm:pb-8 md:text-xl lg:pb-0"
                    >
                        {{ __('Discover therapies that may interest you') }}
                    </p>
                </div>
                <x-frontend.disciplines.discipline-carousel :disciplines="$therapies" />
            </div>--}}
        </div>
    </div>

<!-- Splide's CDN  -->
    <script
        src="https://cdn.jsdelivr.net/npm/@splidejs/splide@3.6.12/dist/js/splide.min.js"
        crossorigin="anonymous">
    </script>
@endsection
