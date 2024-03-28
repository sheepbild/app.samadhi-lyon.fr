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

            <div class="pb-16 sm:pb-20 md:pb-24" x-data="{ activeTab: 'description' }">
                <div class="tabs flex flex-col sm:flex-row" role="tablist">

                    <span
                        @click="activeTab = 'description'"
                        class="tab-item cursor-pointer border-t-2 border-transparent bg-white px-10 py-5 text-center font-hk font-bold text-secondary transition-colors hover:bg-grey-light sm:text-left"
                        :class="{ 'active': activeTab === 'description' }">
                        Description
                    </span>

                    <span
                        @click="activeTab = 'professionnel-information'"
                        class="tab-item cursor-pointer border-t-2 border-transparent bg-white px-10 py-5 text-center font-hk font-bold text-secondary transition-colors hover:bg-grey-light sm:text-left"
                        :class="{ 'active': activeTab === 'professionnel-information' }"
                    >
                        Professionnel Information
                    </span>

                    <span
                        @click="activeTab = 'reviews'"
                        class="tab-item cursor-pointer border-t-2 border-transparent bg-white px-10 py-5 text-center font-hk font-bold text-secondary transition-colors hover:bg-grey-light sm:text-left"
                        :class="{ 'active': activeTab === 'reviews' }"
                    >
                        Reviews
                    </span>

                </div>
                <div class="tab-content relative">
                    <div
                        :class="{ 'active': activeTab === 'description' }"
                        class="tab-pane bg-grey-light py-10 transition-opacity md:py-16"
                        role="tabpanel"
                    >
                        <div class="mx-auto w-5/6 text-center sm:text-left">
                            <div class="font-hk text-base text-secondary">
                                @if($therapie->description)
                                    {!! $therapie->description !!}
                                @else
                                    Le yoga est une pratique ancienne qui offre de nombreux bienfaits pour le corps et l'esprit. En plus d'améliorer la
                                    flexibilité et la force musculaire, il favorise la relaxation et la réduction du stress. Le yoga comprend également
                                    des techniques de respiration qui aident à améliorer la santé respiratoire et à augmenter la concentration. En outre,
                                    cette discipline peut contribuer à améliorer la posture et à soulager les tensions musculaires, ce qui peut être
                                    particulièrement bénéfique pour les personnes passant de longues heures assises. En résumé, le yoga est un moyen
                                    efficace d'améliorer la santé physique et mentale, en apportant équilibre et bien-être dans la vie quotidienne.
                                @endif
                            </div>
                        </div>
                    </div>
                    <div
                        :class="{ 'active': activeTab === 'professionnel-information' }"
                        class="tab-pane bg-grey-light py-10 transition-opacity md:py-16"
                        role="tabpanel">

                        <div class="mx-auto w-5/6 text-center sm:text-left">
                            <x-professionnel-information :prof="$therapie->prof"/>
                        </div>
                    </div>
                    <div
                        :class="{ 'active': activeTab === 'reviews' }"
                        class="tab-pane bg-grey-light py-10 transition-opacity md:py-16"
                        role="tabpanel">
                        @foreach($therapie->reviews as $review)
                            <x-discipline-review :review="$review"/>
                        @endforeach
                        <form method="POST" action="/therapies/{{ $therapie->id }}/reviews" class="mx-auto w-5/6">
                                @csrf
                                <div class="grid grid-cols-1 gap-x-10 gap-y-5 pt-10 sm:grid-cols-2">
                                    <div class="w-full">
                                        <label class="mb-2 block font-hk text-sm text-secondary"
                                               for="name">Name</label>
                                        <input
                                            type="text"
                                            placeholder="Enter your Name"
                                            class="form-input"
                                            name="name"
                                        />
                                        <input
                                            type="hidden"
                                            name="discipline"
                                            value="therapie"
                                        />
                                    </div>
                                    <div class="w-full pt-10 sm:pt-0">
                                        <label class="mb-2 block font-hk text-sm text-secondary">
                                            Rating
                                        </label>
                                        <div class="form-group required">
                                            <div class="col-sm-12">
                                                <input type="radio" id="star5" name="rating" value="1" /><label for="star1"></label>
                                                <input type="radio" id="star4" name="rating" value="2" /><label for="star2"></label>
                                                <input type="radio" id="star3" name="rating" value="3" /><label for="star3"></label>
                                                <input type="radio" id="star2" name="rating" value="4" /><label for="star4"></label>
                                                <input type="radio" id="star1" name="rating" value="5" /><label for="star5"></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="sm:w-12/25 pt-10">
                                    <label
                                        for="message"
                                        class="mb-2 block font-hk text-sm text-secondary"
                                    >Review Message</label
                                    >
                                    <textarea
                                        placeholder="Write your review here"
                                        class="form-textarea h-28"
                                        name="message"
                                    ></textarea>
                                </div>
                                <button type="submit" class="mt-10 btn btn-primary">Submit Review</button>

                            </form>
                    </div>
                </div>
            </div>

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
                <x-therapies-carousel :therapies="$therapies"/>
            </div>
        </div>

        <div class="container mb-20">
            <div
                class="bg-cover bg-center bg-no-repeat"
                style="background-image: url(/assets/img/bg-cta.png)"
            >
                <div class="py-16 text-center md:py-20">
                    <h3 class="font-butler text-3xl tracking-wide text-white sm:text-4xl">
                        Let's keep in touch
                    </h3>
                    <p class="px-6 pt-3 font-hk text-lg text-white sm:text-xl">
                        Join our list and save 15% off your first order.
                    </p>
                    <form class="pt-10 sm:pt-12">
                        <div
                            class="mx-auto flex w-5/6 flex-col items-center justify-center sm:w-3/4 sm:flex-row lg:w-3/5 xl:w-1/2"
                        >
                            <label for="cta_email" class="relative block h-0 w-0 overflow-hidden"
                            >Email</label
                            >
                            <input
                                type="email"
                                name="cta_email"
                                id="cta_email"
                                placeholder="ENTER YOUR EMAIL"
                                class="form-input border-white bg-transparent text-sm uppercase text-white placeholder-grey-dark"
                            />
                            <button
                                type="button"
                                class="btn btn-primary mt-4 w-full sm:ml-5 sm:mt-0 sm:w-auto"
                                aria-label="Subscribe button"
                            >
                                SUBSCRIBE
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Splide's CDN  -->
    <script
        src="https://cdn.jsdelivr.net/npm/@splidejs/splide@3.6.12/dist/js/splide.min.js"
        crossorigin="anonymous"
    ></script>

@endsection
