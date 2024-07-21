@extends('layouts.app')

@section('title', $user->name)

@section('content')
    <div><!-- unibeautify:enable -->
        <div class="container" x-data="{ activeTab: '{{ request()->get('selected_tab') ?: 'schedule' }}' }">
            <div class="relative flex">
                <div
                    class="ml-auto h-56 w-3/4 bg-cover bg-center bg-no-repeat lg:h-68"
                    @if($user->avatar_url)
                        style="background-image:url({{ env('MANAGER_URL') .'/storage/'. $user->avatar_url}})"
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
                            {{ $user->name }}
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
                            <span class="font-hk text-base text-white">{{ $user->name }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="-mx-5 flex flex-col justify-between pt-16 pb-24 lg:flex-row">
                <div class="flex flex-col-reverse justify-between px-5 sm:flex-row-reverse lg:w-1/2 lg:flex-row"
                     @if($user->avatar_url)
                         x-data="{ selectedImage: '{{ env('MANAGER_URL') .'/storage/'. $user->avatar_url}}' }"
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
                                    alt="{{ $user->title }}"
                                    src="{{ $user->avatar_url ? env('MANAGER_URL') .'/storage/'. $user->avatar_url : '/assets/img/banner-8.webp' }}"
                                />
                            </div>
                        </div>
                    </div>
                    <div class="relative w-full pb-5 sm:pb-0">
                        <div
                            class="aspect-w-1 aspect-h-1 relative flex items-center justify-center rounded border border-grey bg-v-pink"
                        >
                            <img class="object-cover" alt="{{ $user->name }}" :src="selectedImage"/>
                        </div>
                    </div>
                </div>

                <div class="px-5 pt-8 lg:w-1/2 lg:pt-0">
                    <div class="mb-8 border-b border-grey-dark">
                        <div class="flex items-center">
                            <h2 class="font-butler text-3xl md:text-4xl lg:text-4.5xl">
                                {{ $user->name }}
                            </h2>
                        </div>
                        <ul class="align-self-center mb-2">
                            @if($user->tel)
                                <li>
                                    <a href="tel:+33{{ $user->tel }}">
                                    <span class="text-primary">
                                        +33 {{ $user->tel }}
                                    </span>
                                    </a>
                                </li>
                            @endif
                            @if($user->email)
                                <li>
                                    <a href="mailto:{{ $user->email }}" target="blank">
                                    <span class="text-primary">
                                        {{ $user->email }}
                                    </span>
                                    </a>
                                </li>
                            @endif
                            @if($user->website)
                                <li>
                                    <a href="https://{{ $user->website }}" target="blank">
                                    <span class="text-primary">
                                        {{ $user->website }}
                                    </span>
                                    </a>
                                </li>
                            @endif
                        </ul>
                        <div class="flex">
                            @if($user->instagram_link)
                                <a
                                    href="https://{{ $user->instagram_link }}"
                                    target="_blank"
                                    class="mr-3 flex h-12 w-12 items-center justify-center rounded-full bg-white text-xl text-v-blue-dark transition-colors hover:text-primary"
                                >
                                    <i class="bx bxl-instagram"></i>
                                </a>
                            @endif
                            @if($user->linkedin_link)
                                <a
                                    href="https://{{ $user->linkedin_link }}"
                                    target="_blank"
                                    class="mr-3 flex h-12 w-12 items-center justify-center rounded-full bg-white text-xl text-v-blue-dark transition-colors hover:text-primary"
                                >
                                    <i class="bx bxl-linkedin"></i>
                                </a>
                            @endif
                            @if($user->facebook_link)
                                <a
                                    href="https://{{ $user->facebook_link }}"
                                    target="_blank"
                                    class="flex h-12 w-12 items-center justify-center rounded-full bg-white text-xl text-v-blue-dark transition-colors hover:text-primary"
                                >
                                    <i class="bx bxl-facebook-square"></i>
                                </a>
                            @endif
                        </div>
                        <div class="flex items-center pt-3 font-hk text-secondary">
                            <div class="w-4/5">
                                {!! $user->description !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{--<x-frontend.disciplines.discipline-tab-display :discipline="$user"/>--}}

            <div class="pb-20 md:pb-32">
                <div class="mb-12 text-center">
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
        </div>
    </div>

    <!-- Splide's CDN  -->
    <script
        src="https://cdn.jsdelivr.net/npm/@splidejs/splide@3.6.12/dist/js/splide.min.js"
        crossorigin="anonymous">
    </script>
@endsection
