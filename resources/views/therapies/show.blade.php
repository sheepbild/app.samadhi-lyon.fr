@extends('layouts.app')

@section('title', 'Therapies •')

@section('content')

    <div><!-- unibeautify:enable -->

        <div class="container">
            <div class="relative flex">
                <div
                    class="ml-auto h-56 w-3/4 bg-cover bg-center bg-no-repeat lg:h-68"

                    style="background-image:url(https://source.unsplash.com/1000x640/?ge-04)"

                ></div>
                <div
                    class="c-hero-gradient-bg absolute top-0 left-0 h-56 w-full bg-cover bg-no-repeat lg:h-68"
                >
                    <div class="py-20 px-6 sm:px-12 lg:px-20">
                        <h1
                            class="font-butler text-2xl text-white sm:text-3xl md:text-4.5xl lg:text-5xl"
                        >
                            {{ $therapie->title }}
                        </h1>
                        <div class="flex pt-2">
                            <a
                                href="/"
                                class="font-hk text-base text-white transition-colors hover:text-primary"
                            >Home</a
                            >
                            <span class="px-2 font-hk text-base text-white">.</span>
                            <span class="font-hk text-base text-white">{{ $therapie->title }}</span>
                        </div>
                    </div>
                </div>
            </div>


            <div class="-mx-5 flex flex-col justify-between pt-16 pb-24 lg:flex-row">
                <div class="flex flex-col-reverse justify-between px-5 sm:flex-row-reverse lg:w-1/2 lg:flex-row"
                     x-data="{ selectedImage: 'https://source.unsplash.com/1000x640/?ack-2' }"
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
                                    alt="product image"
                                    src="https://source.unsplash.com/1000x640/?ack-2"
                                />
                            </div>
                        </div>

                        {{--                        <div class="relative mr-3 w-28 pb-5 sm:w-32 sm:pr-0 lg:w-24 xl:w-28">--}}
                        {{--                            <div--}}
                        {{--                                class="relative flex w-full items-center justify-center rounded border border-grey bg-v-pink"--}}
                        {{--                            >--}}
                        {{--                                <img--}}
                        {{--                                    class="cursor-pointer object-cover"--}}
                        {{--                                    @click="selectedImage = $event.target.src"--}}
                        {{--                                    alt="product image"--}}
                        {{--                                    src="https://source.unsplash.com/1000x640/?-03-1"--}}
                        {{--                                />--}}
                        {{--                            </div>--}}
                        {{--                        </div>--}}

                        {{--                        <div class="relative mr-3 w-28 pb-5 sm:w-32 sm:pr-0 lg:w-24 xl:w-28">--}}
                        {{--                            <div--}}
                        {{--                                class="relative flex w-full items-center justify-center rounded border border-grey bg-v-pink"--}}
                        {{--                            >--}}
                        {{--                                <img--}}
                        {{--                                    class="cursor-pointer object-cover"--}}
                        {{--                                    @click="selectedImage = $event.target.src"--}}
                        {{--                                    alt="product image"--}}
                        {{--                                    src="https://source.unsplash.com/1000x640/?-03-2"--}}
                        {{--                                />--}}
                        {{--                            </div>--}}
                        {{--                        </div>--}}

                    </div>
                    <div class="relative w-full pb-5 sm:pb-0">
                        <div
                            class="aspect-w-1 aspect-h-1 relative flex items-center justify-center rounded border border-grey bg-v-pink"
                        >
                            <img class="object-cover" alt="product image" :src="selectedImage" />
                        </div>
                    </div>
                </div>

                <div class="px-5 pt-8 lg:w-1/2 lg:pt-0">
                    <div class="mb-8 border-b border-grey-dark">
                        <div class="flex items-center">
                            <h2 class="font-butler text-3xl md:text-4xl lg:text-4.5xl">
                                {{ $therapie->title }}
                            </h2>
                            {{--                            <p--}}
                            {{--                                class="ml-8 rounded-full bg-primary px-5 py-2 font-hk text-sm font-bold uppercase leading-none text-white"--}}
                            {{--                            >--}}
                            {{--                                20% off--}}
                            {{--                            </p>--}}
                        </div>
                        <div class="flex items-center pt-3">
                              <span class="font-hk text-secondary">
                                {!! \Illuminate\Support\Str::limit($therapie->description, 200 , '...') !!}
                              </span>

                            {{--                            <span class="pl-5 font-hk text-xl text-grey-darker line-through"--}}
                            {{--                            >${{  $therapie->prix_seance_base  }}</span--}}
                            {{--                            >--}}
                        </div>
                        <div class="flex items-center pt-3 pb-8">
                            @if(count($therapie->reviews) == 0)
                                <span>No reviews, yet</span>
                            @else
                            <div class="flex items-center">
                                @for($i = 0; $i < round($therapie->reviews->avg('rating')); $i++)
                                    <i class="bx bxs-star text-primary"></i>
                                @endfor
                            </div>
                            <span class="ml-2 font-hk text-sm text-secondary">
                                ({{count($therapie->reviews)}})
                            </span>
                            @endif
                        </div>
                    </div>
                    <div class="flex pb-5">
                        <p class="font-hk text-secondary">Professionnel:</p>
                        <p class="font-hkbold pl-3 text-primary">
                            {{ $therapie->prof->name }}
                        </p>
                    </div>
                    <div class="flex pb-5">
                        <p class="font-hk text-secondary">Durée:</p>
                        <p class="font-hkbold pl-3 text-primary">
                            {{ $therapie->duree_seance }} hr
                        </p>
                    </div>
                    <div class="flex pb-5">
                        <p class="font-hk text-secondary">Cours suivant:</p>
                        <p class="font-hkbold pl-3 text-primary">
                            @if($event)
                                {{ $event->start }}
                            @else
                                No next course
                            @endif
                        </p>
                    </div>
                    <div class="flex pb-5">
                        <p class="font-hk text-secondary">
                            <span class="pr-2">Tags:</span>
                            @if(!$therapie->tag()->first())
                                <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">No Tags</span>
                            @else
                                @foreach($therapie->tag as $tag)
                                    <x-tags :tag="$tag"/>
                                @endforeach
                            @endif
                        </p>
                    </div>
                    <div class="group flex pb-8">
                        <a href="#" class="btn btn-primary">Planning</a>
                    </div>

                    <div id="calendar" class="lg:flex lg:h-full lg:flex-col">
                        <x-calendar/>
                    </div>
                </div>
            </div>

            <x-frontend.disciplines.discipline-tab-display :discipline="$therapie"/>

            <div class="pb-20 md:pb-32">
                <div class="mb-12 text-center">
                    <h2 class="font-butler text-3xl text-secondary md:text-4xl lg:text-4.5xl">
                        Related Products
                    </h2>
                    <p
                        class="pt-2 pb-6 font-hk text-lg text-secondary-lighter sm:pb-8 md:text-xl lg:pb-0"
                    >
                        Get the latest news & updates from Elyssi
                    </p>
                </div>
                <x-frontend.disciplines.discipline-carousel :disciplines="$therapies"/>
            </div>
        </div>


        <x-login-module></x-login-module>
    </div>

    <!-- Splide's CDN  -->
    <script
        src="https://cdn.jsdelivr.net/npm/@splidejs/splide@3.6.12/dist/js/splide.min.js"
        crossorigin="anonymous"
    ></script>

@endsection
