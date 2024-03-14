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
                            Woodie Blake
                        </h1>
                        <div class="flex pt-2">
                            <a
                                href="/"
                                class="font-hk text-base text-white transition-colors hover:text-primary"
                            >Home</a
                            >
                            <span class="px-2 font-hk text-base text-white">.</span>
                            <span class="font-hk text-base text-white">Woodie Blake</span>
                        </div>
                    </div>
                </div>
            </div>


            <div class="-mx-5 flex flex-col justify-between pt-16 pb-24 lg:flex-row">
                <div
                    class="flex flex-col-reverse justify-between px-5 sm:flex-row-reverse lg:w-1/2 lg:flex-row"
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

                        <div class="relative mr-3 w-28 pb-5 sm:w-32 sm:pr-0 lg:w-24 xl:w-28">
                            <div
                                class="relative flex w-full items-center justify-center rounded border border-grey bg-v-pink"
                            >
                                <img
                                    class="cursor-pointer object-cover"
                                    @click="selectedImage = $event.target.src"
                                    alt="product image"
                                    src="https://source.unsplash.com/1000x640/?-03-1"
                                />
                            </div>
                        </div>

                        <div class="relative mr-3 w-28 pb-5 sm:w-32 sm:pr-0 lg:w-24 xl:w-28">
                            <div
                                class="relative flex w-full items-center justify-center rounded border border-grey bg-v-pink"
                            >
                                <img
                                    class="cursor-pointer object-cover"
                                    @click="selectedImage = $event.target.src"
                                    alt="product image"
                                    src="https://source.unsplash.com/1000x640/?-03-2"
                                />
                            </div>
                        </div>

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
                                Woodie Blake
                            </h2>
                            <p
                                class="ml-8 rounded-full bg-primary px-5 py-2 font-hk text-sm font-bold uppercase leading-none text-white"
                            >
                                20% off
                            </p>
                        </div>
                        <div class="flex items-center pt-3">
          <span class="font-hk text-2xl text-secondary"
          >$110.0</span
          >
                            <span class="pl-5 font-hk text-xl text-grey-darker line-through"
                            >$35.0</span
                            >
                        </div>
                        <div class="flex items-center pt-3 pb-8">
                            <div class="flex items-center">
                                <i class="bx bxs-star text-primary"></i>
                                <i class="bx bxs-star text-primary"></i>
                                <i class="bx bxs-star text-primary"></i>
                                <i class="bx bxs-star text-primary"></i>
                                <i class="bx bxs-star text-primary"></i>
                            </div>
                            <span class="ml-2 font-hk text-sm text-secondary"
                            >(45)</span
                            >
                        </div>
                    </div>
                    <div class="flex pb-5">
                        <p class="font-hk text-secondary">Availability:</p>
                        <p class="font-hkbold pl-3 text-v-green">
                            In Stock
                        </p>
                    </div>
                    <p class="pb-5 font-hk text-secondary">Versatile, comfortable, and chic! Three words that describe Blake by Elyssi.</p>
                    <div class="flex justify-between pb-4">
                        <div class="w-1/3 sm:w-1/5">
                            <p class="font-hk text-secondary">Color</p>
                        </div>
                        <div class="flex w-2/3 items-center sm:w-5/6">
                            <div
                                class="mr-2 cursor-pointer rounded-full border-2 border-transparent bg-primary px-2 py-2 transition-colors hover:border-black"
                            ></div>
                            <div
                                class="mr-2 cursor-pointer rounded-full border-2 border-transparent bg-secondary-light px-2 py-2 transition-colors hover:border-black"
                            ></div>
                            <div
                                class="mr-2 cursor-pointer rounded-full border-2 border-transparent bg-v-green px-2 py-2 transition-colors hover:border-black"
                            ></div>
                            <div
                                class="cursor-pointer rounded-full border-2 border-transparent bg-v-blue px-2 py-2 transition-colors hover:border-black"
                            ></div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between pb-4">
                        <div class="w-1/3 sm:w-1/5">
                            <p class="font-hk text-secondary">Size</p>
                        </div>
                        <div class="w-2/3 sm:w-5/6">
                            <select class="form-select w-2/3">
                                <option value="0">Small</option>
                                <option value="1">Medium</option>
                                <option value="2">Large</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex items-center justify-between pb-8">
                        <div class="w-1/3 sm:w-1/5">
                            <p class="font-hk text-secondary">Quantity</p>
                        </div>
                        <div class="flex w-2/3 sm:w-5/6" x-data="{ productQuantity: 1 }">
                            <label
                                for="quantity-form"
                                class="relative block h-0 w-0 overflow-hidden"
                            >Quantity form</label
                            >
                            <input
                                type="number"
                                id="quantity-form"
                                class="form-quantity form-input w-16 rounded-r-none py-0 px-2 text-center"
                                x-model="productQuantity"
                                min="1"
                            />
                            <div class="flex flex-col">
            <span
                class="flex-1 cursor-pointer rounded-tr border border-l-0 border-grey-darker bg-white px-1"
                @click="productQuantity++"
            >
              <i
                  class="bx bxs-up-arrow pointer-events-none text-xs text-primary"
              ></i>
            </span>
                                <span
                                    class="flex-1 cursor-pointer rounded-br border border-t-0 border-l-0 border-grey-darker bg-white px-1"
                                    @click="productQuantity > 1 ? productQuantity-- : productQuantity = 1"
                                >
              <i
                  class="bx bxs-down-arrow pointer-events-none text-xs text-primary"
              ></i>
            </span>
                            </div>
                        </div>
                    </div>
                    <div class="group flex pb-8">
                        <a href="/cart" class="btn btn-outline mr-4 md:mr-6">Add to cart</a>
                        <a href="/cart" class="btn btn-primary">BUY NOW</a>
                    </div>
                    <div class="flex pb-2">
                        <p class="font-hk text-secondary">SKU:</p>
                        <p class="font-hkbold pl-3 text-secondary">
                            KH12345
                        </p>
                    </div>
                    <p class="font-hk text-secondary">
                        <span class="pr-2">Categories:</span>Bag, Hand bag, Travel bag, Black
                    </p>
                </div>
            </div>

            <div class="pb-16 sm:pb-20 md:pb-24" x-data="{ activeTab: 'description' }">
                <div class="tabs flex flex-col sm:flex-row" role="tablist">

      <span
          @click="activeTab = 'description'"
          class="tab-item cursor-pointer border-t-2 border-transparent bg-white px-10 py-5 text-center font-hk font-bold text-secondary transition-colors hover:bg-grey-light sm:text-left"
          :class="{ 'active': activeTab === 'description' }"
      >
        Description
      </span>

                    <span
                        @click="activeTab = 'additional-information'"
                        class="tab-item cursor-pointer border-t-2 border-transparent bg-white px-10 py-5 text-center font-hk font-bold text-secondary transition-colors hover:bg-grey-light sm:text-left"
                        :class="{ 'active': activeTab === 'additional-information' }"
                    >
        Additional Information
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
                                Versatile, comfortable, and chic! Three words that describe Blake by Elyssi. This backpack purse is A durable leather backpack with two large compartments and 2 smaller compartments on the front and back of it so you can carry all your belongings.

                            </div>
                        </div>
                    </div>
                    <div
                        :class="{ 'active': activeTab === 'additional-information' }"
                        class="tab-pane bg-grey-light py-10 transition-opacity md:py-16"
                        role="tabpanel"
                    >
                        <div class="mx-auto w-5/6">
                            <div class="font-hk text-base text-secondary">
                                On the main compartment has multiple pockets available for your tools, chargers, make up, keys, etc. <br /><br />  Size::13.4”Lx 6.5”W x 15.4”H. <br /> Weight: 1.57pounds. <br /> Color: light brown.

                            </div>
                        </div>
                    </div>
                    <div
                        :class="{ 'active': activeTab === 'reviews' }"
                        class="tab-pane bg-grey-light py-10 transition-opacity md:py-16"
                        role="tabpanel"
                    >

                        <div
                            class="w-5/6 mx-auto border-b border-grey-darker pb-8 text-center sm:text-left"
                        >
                            <div
                                class="flex items-center justify-center pt-3 sm:justify-start xl:pt-5"
                            >
                                <i class="bx bxs-star text-primary"></i>
                                <i class="bx bxs-star text-primary"></i>
                                <i class="bx bxs-star text-primary"></i>
                                <i class="bx bxs-star text-primary"></i>
                                <i class="bx bxs-star text-primary"></i>
                            </div>
                            <p class="font-hkbold pt-3 text-lg text-secondary">
                                Perfect for everyday use
                            </p>
                            <p class="pt-4 font-hk text-secondary lg:w-5/6 xl:w-2/3">
                                I loooveeeee this product!!! It feels so soft and smells like real leather!!! I ordered this fancy backpack looking for something that can be used at work and, at the same time, after work; and I found it.  Honestly.. Amazing!!
                            </p>
                            <div class="flex items-center justify-center pt-3 sm:justify-start">
                                <p class="font-hk text-sm text-grey-darkest">
                                    <span>By</span> Melanie Ashwood
                                </p>
                                <span class="block px-4 font-hk text-sm text-grey-darkest">.</span>
                                <p class="font-hk text-sm text-grey-darkest">6 days ago</p>
                            </div>
                        </div>

                        <div
                            class="w-5/6 mx-auto border-b border-transparent pb-8 text-center sm:text-left"
                        >
                            <div
                                class="flex items-center justify-center pt-3 sm:justify-start xl:pt-5"
                            >
                                <i class="bx bxs-star text-primary"></i>
                                <i class="bx bxs-star text-primary"></i>
                                <i class="bx bxs-star text-primary"></i>
                                <i class="bx bxs-star text-primary"></i>
                                <i class="bx bxs-star text-primary"></i>
                            </div>
                            <p class="font-hkbold pt-3 text-lg text-secondary">
                                Gift for my girlfriend
                            </p>
                            <p class="pt-4 font-hk text-secondary lg:w-5/6 xl:w-2/3">
                                I paid this thing thinking about my girlfriend’s birthday present, however I had my doubts cuz’ she is kind of picky. But Seriously, from now on, Elyssi is my best friend! She loved it!! She’s crazy about it!  DISCLAIMER: It is smaller than it appears.
                            </p>
                            <div class="flex items-center justify-center pt-3 sm:justify-start">
                                <p class="font-hk text-sm text-grey-darkest">
                                    <span>By</span> Jake Houston
                                </p>
                                <span class="block px-4 font-hk text-sm text-grey-darkest">.</span>
                                <p class="font-hk text-sm text-grey-darkest">4 days ago</p>
                            </div>
                        </div>

                        <form class="mx-auto w-5/6">
                            <div class="grid grid-cols-1 gap-x-10 gap-y-5 pt-10 sm:grid-cols-2">
                                <div class="w-full">
                                    <label
                                        class="mb-2 block font-hk text-sm text-secondary"
                                        for="name"
                                    >Name</label
                                    >
                                    <input
                                        type="text"
                                        placeholder="Enter your Name"
                                        class="form-input"
                                        id="name"
                                    />
                                </div>
                                <div class="w-full pt-10 sm:pt-0">
                                    <label
                                        class="mb-2 block font-hk text-sm text-secondary"
                                        for="email"
                                    >Email address</label
                                    >
                                    <input
                                        type="email"
                                        placeholder="Enter your email"
                                        class="form-input"
                                        id="email"
                                    />
                                </div>
                            </div>
                            <div class="grid grid-cols-1 gap-x-10 gap-y-5 pt-10 sm:grid-cols-2">
                                <div class="w-full">
                                    <label
                                        class="mb-2 block font-hk text-sm text-secondary"
                                        for="review_title"
                                    >Review Title</label
                                    >
                                    <input
                                        type="text"
                                        placeholder="Enter your review title"
                                        class="form-input"
                                        id="review_title"
                                    />
                                </div>
                                <div class="w-full pt-10 sm:pt-0">
                                    <label class="mb-2 block font-hk text-sm text-secondary"
                                    >Rating</label
                                    >
                                    <div class="flex pt-4">
                                        <i class="bx bxs-star pr-1 text-xl text-grey-darker"></i>
                                        <i class="bx bxs-star pr-1 text-xl text-grey-darker"></i>
                                        <i class="bx bxs-star pr-1 text-xl text-grey-darker"></i>
                                        <i class="bx bxs-star pr-1 text-xl text-grey-darker"></i>
                                        <i class="bx bxs-star text-xl text-grey-darker"></i>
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
                                    id="message"
                                ></textarea>
                            </div>
                        </form>
                        <div class="mx-auto w-5/6 pt-8 pb-4 text-center sm:text-left md:pt-10">
                            <a href="/" class="btn btn-primary">Submit Review</a>
                        </div>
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
                <div
                    class="product-slider relative"
                    x-data
                    x-init="
        new Splide($el, {
            type: 'loop',
            start: 1,
            perPage: 4,
            gap: 0,
            perMove: 1,
            rewind: true,
            pagination: false,
            padding: {
                left: 50,
                right: 50,
            },
            breakpoints: {
                1024: {
                    perPage: 3,
                    padding: {
                        left: 20,
                        right: 20,
                    },
                },
                768: {
                    perPage: 2,
                    padding: {
                        left: 10,
                        right: 10,
                    },
                },
                600: {
                    perPage: 1,
                    padding: {
                        left: 0,
                        right: 0,
                    },
                },
            },
        })
        .mount();
     "
                >

                    <!--Splide Arrows-->
                    <div class="splide__arrows">
                        <div
                            class="splide__arrow--prev group absolute left-25 top-50 z-30 -translate-y-1/2 transform cursor-pointer rounded-full border border-grey-dark bg-grey shadow-md transition-all hover:bg-primary sm:left-35 md:left-0"
                        >
                            <div class="flex h-12 w-12 items-center justify-center">
                                <i
                                    class="bx bx-chevron-left text-3xl leading-none text-primary transition-colors group-hover:text-white"
                                ></i>
                            </div>
                        </div>
                        <div
                            class="splide__arrow--next group absolute right-25 top-50 z-30 -translate-y-1/2 transform cursor-pointer rounded-full border border-grey-dark bg-grey shadow-md transition-all hover:bg-primary sm:right-35 md:right-0"
                        >
                            <div class="flex h-12 w-12 items-center justify-center">
                                <i
                                    class="bx bx-chevron-right text-3xl leading-none text-primary transition-colors group-hover:text-white"
                                ></i>
                            </div>
                        </div>
                    </div>
                    <!--Splide JS-->
                    <div class="splide__track">
                        <div class="splide__list relative pt-12">

                            <div class="splide__slide group relative pt-16 md:pt-0">
                                <div class="sm:px-5 lg:px-4">
                                    <div class="relative flex items-center justify-center rounded">
                                        <div class="aspect-w-1 aspect-h-1 w-full">
                                            <img
                                                src="https://source.unsplash.com/1000x640/?ack-2"
                                                alt="product image"
                                                class="object-cover"
                                            />
                                        </div>
                                        <div
                                            class="absolute top-0 right-0 m-4 rounded-full bg-white px-5 py-1"
                                        >
                                            <p
                                                class="text-v-green font-hk font-bold text-sm uppercase tracking-wide"
                                            >
                                                New
                                            </p>
                                        </div>
                                        <div
                                            class="absolute inset-0 flex items-center justify-center bg-secondary bg-opacity-85 opacity-0 transition-opacity group-hover:opacity-100"
                                        >
                                            <a
                                                href="/cart"
                                                class="mr-3 flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                                            >
                                                <img
                                                    src="/assets/img/icons/icon-cart.svg "
                                                    class="h-6 w-6"
                                                    alt="icon cart"
                                                />
                                            </a>
                                            <a
                                                href="/product"
                                                class="mr-3 flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                                            >
                                                <img
                                                    src="/assets/img/icons/icon-search.svg"
                                                    class="h-6 w-6"
                                                    alt="icon search"
                                                />
                                            </a>
                                            <a
                                                href="/account/wishlist/"
                                                class="flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                                            >
                                                <img
                                                    src="/assets/img/icons/icon-heart.svg"
                                                    class="h-6 w-6"
                                                    alt="icon heart"
                                                />
                                            </a>
                                        </div>
                                    </div>
                                    <a href="/product" class="flex items-center justify-between pt-6">
                                        <div>
                                            <h3 class="font-hk text-base text-secondary">
                                                Woodie Blake
                                            </h3>
                                            <div class="flex items-center">
                                                <div class="flex items-center">
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                </div>
                                                <span class="ml-2 font-hk text-sm text-secondary"
                                                >45</span
                                                >
                                            </div>
                                        </div>
                                        <span class="font-hkbold text-xl text-primary"
                                        >$115.0</span
                                        >
                                    </a>
                                </div>
                            </div>

                            <div class="splide__slide group relative pt-16 md:pt-0">
                                <div class="sm:px-5 lg:px-4">
                                    <div class="relative flex items-center justify-center rounded">
                                        <div class="aspect-w-1 aspect-h-1 w-full">
                                            <img
                                                src="https://source.unsplash.com/1000x640/?rse-1"
                                                alt="product image"
                                                class="object-cover"
                                            />
                                        </div>
                                        <div
                                            class="absolute top-0 right-0 m-4 rounded-full bg-white px-5 py-1"
                                        >
                                            <p
                                                class="text-v-blue font-hk font-bold text-sm uppercase tracking-wide"
                                            >
                                                trend
                                            </p>
                                        </div>
                                        <div
                                            class="absolute inset-0 flex items-center justify-center bg-secondary bg-opacity-85 opacity-0 transition-opacity group-hover:opacity-100"
                                        >
                                            <a
                                                href="/cart"
                                                class="mr-3 flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                                            >
                                                <img
                                                    src="/assets/img/icons/icon-cart.svg "
                                                    class="h-6 w-6"
                                                    alt="icon cart"
                                                />
                                            </a>
                                            <a
                                                href="/product"
                                                class="mr-3 flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                                            >
                                                <img
                                                    src="/assets/img/icons/icon-search.svg"
                                                    class="h-6 w-6"
                                                    alt="icon search"
                                                />
                                            </a>
                                            <a
                                                href="/account/wishlist/"
                                                class="flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                                            >
                                                <img
                                                    src="/assets/img/icons/icon-heart.svg"
                                                    class="h-6 w-6"
                                                    alt="icon heart"
                                                />
                                            </a>
                                        </div>
                                    </div>
                                    <a href="/product" class="flex items-center justify-between pt-6">
                                        <div>
                                            <h3 class="font-hk text-base text-secondary">
                                                Beautiful Brown
                                            </h3>
                                            <div class="flex items-center">
                                                <div class="flex items-center">
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                </div>
                                                <span class="ml-2 font-hk text-sm text-secondary"
                                                >45</span
                                                >
                                            </div>
                                        </div>
                                        <span class="font-hkbold text-xl text-primary"
                                        >$55.0</span
                                        >
                                    </a>
                                </div>
                            </div>

                            <div class="splide__slide group relative pt-16 md:pt-0">
                                <div class="sm:px-5 lg:px-4">
                                    <div class="relative flex items-center justify-center rounded">
                                        <div class="aspect-w-1 aspect-h-1 w-full">
                                            <img
                                                src="https://source.unsplash.com/1000x640/?ass-3"
                                                alt="product image"
                                                class="object-cover"
                                            />
                                        </div>
                                        <div
                                            class="absolute top-0 right-0 m-4 rounded-full bg-white px-5 py-1"
                                        >
                                            <p
                                                class="text-primary-light font-hk font-bold text-sm uppercase tracking-wide"
                                            >
                                                20%
                                            </p>
                                        </div>
                                        <div
                                            class="absolute inset-0 flex items-center justify-center bg-secondary bg-opacity-85 opacity-0 transition-opacity group-hover:opacity-100"
                                        >
                                            <a
                                                href="/cart"
                                                class="mr-3 flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                                            >
                                                <img
                                                    src="/assets/img/icons/icon-cart.svg "
                                                    class="h-6 w-6"
                                                    alt="icon cart"
                                                />
                                            </a>
                                            <a
                                                href="/product"
                                                class="mr-3 flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                                            >
                                                <img
                                                    src="/assets/img/icons/icon-search.svg"
                                                    class="h-6 w-6"
                                                    alt="icon search"
                                                />
                                            </a>
                                            <a
                                                href="/account/wishlist/"
                                                class="flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                                            >
                                                <img
                                                    src="/assets/img/icons/icon-heart.svg"
                                                    class="h-6 w-6"
                                                    alt="icon heart"
                                                />
                                            </a>
                                        </div>
                                    </div>
                                    <a href="/product" class="flex items-center justify-between pt-6">
                                        <div>
                                            <h3 class="font-hk text-base text-secondary">
                                                Coffee Cream
                                            </h3>
                                            <div class="flex items-center">
                                                <div class="flex items-center">
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                </div>
                                                <span class="ml-2 font-hk text-sm text-secondary"
                                                >45</span
                                                >
                                            </div>
                                        </div>
                                        <span class="font-hkbold text-xl text-primary"
                                        >$65.0</span
                                        >
                                    </a>
                                </div>
                            </div>

                            <div class="splide__slide group relative pt-16 md:pt-0">
                                <div class="sm:px-5 lg:px-4">
                                    <div class="relative flex items-center justify-center rounded">
                                        <div class="aspect-w-1 aspect-h-1 w-full">
                                            <img
                                                src="https://source.unsplash.com/1000x640/?tch-1"
                                                alt="product image"
                                                class="object-cover"
                                            />
                                        </div>
                                        <div
                                            class="absolute top-0 right-0 m-4 rounded-full bg-white px-5 py-1"
                                        >
                                            <p
                                                class="text-v-red font-hk font-bold text-sm uppercase tracking-wide"
                                            >
                                                Hot
                                            </p>
                                        </div>
                                        <div
                                            class="absolute inset-0 flex items-center justify-center bg-secondary bg-opacity-85 opacity-0 transition-opacity group-hover:opacity-100"
                                        >
                                            <a
                                                href="/cart"
                                                class="mr-3 flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                                            >
                                                <img
                                                    src="/assets/img/icons/icon-cart.svg "
                                                    class="h-6 w-6"
                                                    alt="icon cart"
                                                />
                                            </a>
                                            <a
                                                href="/product"
                                                class="mr-3 flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                                            >
                                                <img
                                                    src="/assets/img/icons/icon-search.svg"
                                                    class="h-6 w-6"
                                                    alt="icon search"
                                                />
                                            </a>
                                            <a
                                                href="/account/wishlist/"
                                                class="flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                                            >
                                                <img
                                                    src="/assets/img/icons/icon-heart.svg"
                                                    class="h-6 w-6"
                                                    alt="icon heart"
                                                />
                                            </a>
                                        </div>
                                    </div>
                                    <a href="/product" class="flex items-center justify-between pt-6">
                                        <div>
                                            <h3 class="font-hk text-base text-secondary">
                                                Submarine Watch
                                            </h3>
                                            <div class="flex items-center">
                                                <div class="flex items-center">
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                </div>
                                                <span class="ml-2 font-hk text-sm text-secondary"
                                                >45</span
                                                >
                                            </div>
                                        </div>
                                        <span class="font-hkbold text-xl text-primary"
                                        >$120.0</span
                                        >
                                    </a>
                                </div>
                            </div>

                            <div class="splide__slide group relative pt-16 md:pt-0">
                                <div class="sm:px-5 lg:px-4">
                                    <div class="relative flex items-center justify-center rounded">
                                        <div class="aspect-w-1 aspect-h-1 w-full">
                                            <img
                                                src="https://source.unsplash.com/1000x640/?ack-2"
                                                alt="product image"
                                                class="object-cover"
                                            />
                                        </div>
                                        <div
                                            class="absolute top-0 right-0 m-4 rounded-full bg-white px-5 py-1"
                                        >
                                            <p
                                                class="text-v-green font-hk font-bold text-sm uppercase tracking-wide"
                                            >
                                                New
                                            </p>
                                        </div>
                                        <div
                                            class="absolute inset-0 flex items-center justify-center bg-secondary bg-opacity-85 opacity-0 transition-opacity group-hover:opacity-100"
                                        >
                                            <a
                                                href="/cart"
                                                class="mr-3 flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                                            >
                                                <img
                                                    src="/assets/img/icons/icon-cart.svg "
                                                    class="h-6 w-6"
                                                    alt="icon cart"
                                                />
                                            </a>
                                            <a
                                                href="/product"
                                                class="mr-3 flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                                            >
                                                <img
                                                    src="/assets/img/icons/icon-search.svg"
                                                    class="h-6 w-6"
                                                    alt="icon search"
                                                />
                                            </a>
                                            <a
                                                href="/account/wishlist/"
                                                class="flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                                            >
                                                <img
                                                    src="/assets/img/icons/icon-heart.svg"
                                                    class="h-6 w-6"
                                                    alt="icon heart"
                                                />
                                            </a>
                                        </div>
                                    </div>
                                    <a href="/product" class="flex items-center justify-between pt-6">
                                        <div>
                                            <h3 class="font-hk text-base text-secondary">
                                                Woodie Blake
                                            </h3>
                                            <div class="flex items-center">
                                                <div class="flex items-center">
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                </div>
                                                <span class="ml-2 font-hk text-sm text-secondary"
                                                >45</span
                                                >
                                            </div>
                                        </div>
                                        <span class="font-hkbold text-xl text-primary"
                                        >$115.0</span
                                        >
                                    </a>
                                </div>
                            </div>

                            <div class="splide__slide group relative pt-16 md:pt-0">
                                <div class="sm:px-5 lg:px-4">
                                    <div class="relative flex items-center justify-center rounded">
                                        <div class="aspect-w-1 aspect-h-1 w-full">
                                            <img
                                                src="https://source.unsplash.com/1000x640/?oes-1"
                                                alt="product image"
                                                class="object-cover"
                                            />
                                        </div>
                                        <div
                                            class="absolute top-0 right-0 m-4 rounded-full bg-white px-5 py-1"
                                        >
                                            <p
                                                class="text-v-blue font-hk font-bold text-sm uppercase tracking-wide"
                                            >
                                                trend
                                            </p>
                                        </div>
                                        <div
                                            class="absolute inset-0 flex items-center justify-center bg-secondary bg-opacity-85 opacity-0 transition-opacity group-hover:opacity-100"
                                        >
                                            <a
                                                href="/cart"
                                                class="mr-3 flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                                            >
                                                <img
                                                    src="/assets/img/icons/icon-cart.svg "
                                                    class="h-6 w-6"
                                                    alt="icon cart"
                                                />
                                            </a>
                                            <a
                                                href="/product"
                                                class="mr-3 flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                                            >
                                                <img
                                                    src="/assets/img/icons/icon-search.svg"
                                                    class="h-6 w-6"
                                                    alt="icon search"
                                                />
                                            </a>
                                            <a
                                                href="/account/wishlist/"
                                                class="flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                                            >
                                                <img
                                                    src="/assets/img/icons/icon-heart.svg"
                                                    class="h-6 w-6"
                                                    alt="icon heart"
                                                />
                                            </a>
                                        </div>
                                    </div>
                                    <a href="/product" class="flex items-center justify-between pt-6">
                                        <div>
                                            <h3 class="font-hk text-base text-secondary">
                                                Cocktail Vans
                                            </h3>
                                            <div class="flex items-center">
                                                <div class="flex items-center">
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                </div>
                                                <span class="ml-2 font-hk text-sm text-secondary"
                                                >45</span
                                                >
                                            </div>
                                        </div>
                                        <span class="font-hkbold text-xl text-primary"
                                        >$33.0</span
                                        >
                                    </a>
                                </div>
                            </div>

                            <div class="splide__slide group relative pt-16 md:pt-0">
                                <div class="sm:px-5 lg:px-4">
                                    <div class="relative flex items-center justify-center rounded">
                                        <div class="aspect-w-1 aspect-h-1 w-full">
                                            <img
                                                src="https://source.unsplash.com/1000x640/?oes-4"
                                                alt="product image"
                                                class="object-cover"
                                            />
                                        </div>
                                        <div
                                            class="absolute top-0 right-0 m-4 rounded-full bg-white px-5 py-1"
                                        >
                                            <p
                                                class="text-primary-light font-hk font-bold text-sm uppercase tracking-wide"
                                            >
                                                20%
                                            </p>
                                        </div>
                                        <div
                                            class="absolute inset-0 flex items-center justify-center bg-secondary bg-opacity-85 opacity-0 transition-opacity group-hover:opacity-100"
                                        >
                                            <a
                                                href="/cart"
                                                class="mr-3 flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                                            >
                                                <img
                                                    src="/assets/img/icons/icon-cart.svg "
                                                    class="h-6 w-6"
                                                    alt="icon cart"
                                                />
                                            </a>
                                            <a
                                                href="/product"
                                                class="mr-3 flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                                            >
                                                <img
                                                    src="/assets/img/icons/icon-search.svg"
                                                    class="h-6 w-6"
                                                    alt="icon search"
                                                />
                                            </a>
                                            <a
                                                href="/account/wishlist/"
                                                class="flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                                            >
                                                <img
                                                    src="/assets/img/icons/icon-heart.svg"
                                                    class="h-6 w-6"
                                                    alt="icon heart"
                                                />
                                            </a>
                                        </div>
                                    </div>
                                    <a href="/product" class="flex items-center justify-between pt-6">
                                        <div>
                                            <h3 class="font-hk text-base text-secondary">
                                                Siberian Boots
                                            </h3>
                                            <div class="flex items-center">
                                                <div class="flex items-center">
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                </div>
                                                <span class="ml-2 font-hk text-sm text-secondary"
                                                >45</span
                                                >
                                            </div>
                                        </div>
                                        <span class="font-hkbold text-xl text-primary"
                                        >$67.0</span
                                        >
                                    </a>
                                </div>
                            </div>

                            <div class="splide__slide group relative pt-16 md:pt-0">
                                <div class="sm:px-5 lg:px-4">
                                    <div class="relative flex items-center justify-center rounded">
                                        <div class="aspect-w-1 aspect-h-1 w-full">
                                            <img
                                                src="https://source.unsplash.com/1000x640/?tch-3"
                                                alt="product image"
                                                class="object-cover"
                                            />
                                        </div>
                                        <div
                                            class="absolute top-0 right-0 m-4 rounded-full bg-white px-5 py-1"
                                        >
                                            <p
                                                class="text-v-red font-hk font-bold text-sm uppercase tracking-wide"
                                            >
                                                Hot
                                            </p>
                                        </div>
                                        <div
                                            class="absolute inset-0 flex items-center justify-center bg-secondary bg-opacity-85 opacity-0 transition-opacity group-hover:opacity-100"
                                        >
                                            <a
                                                href="/cart"
                                                class="mr-3 flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                                            >
                                                <img
                                                    src="/assets/img/icons/icon-cart.svg "
                                                    class="h-6 w-6"
                                                    alt="icon cart"
                                                />
                                            </a>
                                            <a
                                                href="/product"
                                                class="mr-3 flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                                            >
                                                <img
                                                    src="/assets/img/icons/icon-search.svg"
                                                    class="h-6 w-6"
                                                    alt="icon search"
                                                />
                                            </a>
                                            <a
                                                href="/account/wishlist/"
                                                class="flex items-center rounded-full bg-white p-3 transition-all hover:bg-primary-light"
                                            >
                                                <img
                                                    src="/assets/img/icons/icon-heart.svg"
                                                    class="h-6 w-6"
                                                    alt="icon heart"
                                                />
                                            </a>
                                        </div>
                                    </div>
                                    <a href="/product" class="flex items-center justify-between pt-6">
                                        <div>
                                            <h3 class="font-hk text-base text-secondary">
                                                Silver One
                                            </h3>
                                            <div class="flex items-center">
                                                <div class="flex items-center">
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                    <i class="bx bxs-star text-primary"></i>
                                                </div>
                                                <span class="ml-2 font-hk text-sm text-secondary"
                                                >45</span
                                                >
                                            </div>
                                        </div>
                                        <span class="font-hkbold text-xl text-primary"
                                        >$137.0</span
                                        >
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>


                </div>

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
    <div
        class="bg-cover bg-center bg-no-repeat"
        style="background-image: url(/assets/img/bg-footer.png)"
    >
        <div class="container py-16 sm:py-20 md:py-24">
            <div
                class="mx-auto flex w-5/6 flex-col items-center justify-between lg:flex-row"
            >
                <div class="text-center lg:text-left">
                    <h4 class="pb-8 font-hk text-xl font-bold text-white">Contact</h4>
                    <ul class="list-reset">

                        <li class="block pb-2">
                            <a
                                href="mailto:test.email0123@elyssi.com"
                                class="font-hk text-base tracking-wide text-white transition-colors hover:text-primary"
                            >test.email0123@elyssi.com</a
                            >
                        </li>

                        <li class="block pb-2">
                            <a
                                href="tel:0123234222"
                                class="font-hk text-base tracking-wide text-white transition-colors hover:text-primary"
                            >0123 234 222</a
                            >
                        </li>

                        <li class="block pb-2">
                            <a
                                href="https://elyssi.tailwindmade.com"
                                class="font-hk text-base tracking-wide text-white transition-colors hover:text-primary"
                            >Elyssi</a
                            >
                        </li>

                    </ul>
                </div>
                <div class="py-16 text-center lg:py-0">
                    <a
                        href="/"
                        class="font-butler text-4xl uppercase tracking-wider text-white"
                    >Elyssi.</a
                    >
                    <div class="flex items-center justify-center pt-5">

                        <a href="https://www.google.com" class="group">
                            <div
                                class="mr-5 flex items-center rounded-full bg-white px-2 py-2 transition-colors group-hover:bg-primary"
                            >
                                <i
                                    class="bx bxl-facebook text-secondary transition-colors group-hover:text-white"
                                ></i>
                            </div>
                        </a>

                        <a href="https://www.google.com" class="group">
                            <div
                                class="mr-5 flex items-center rounded-full bg-white px-2 py-2 transition-colors group-hover:bg-primary"
                            >
                                <i
                                    class="bx bxl-twitter text-secondary transition-colors group-hover:text-white"
                                ></i>
                            </div>
                        </a>

                        <a href="https://www.google.com" class="group">
                            <div
                                class="mr-5 flex items-center rounded-full bg-white px-2 py-2 transition-colors group-hover:bg-primary"
                            >
                                <i
                                    class="bx bxl-instagram text-secondary transition-colors group-hover:text-white"
                                ></i>
                            </div>
                        </a>

                        <a href="https://www.google.com" class="group">
                            <div
                                class="mr-5 flex items-center rounded-full bg-white px-2 py-2 transition-colors group-hover:bg-primary"
                            >
                                <i
                                    class="bx bxl-pinterest text-secondary transition-colors group-hover:text-white"
                                ></i>
                            </div>
                        </a>

                    </div>
                </div>
                <div class="text-center lg:text-left">
                    <h4 class="pb-8 font-hk text-xl font-bold text-white">Link</h4>
                    <ul class="list-reset">

                        <li class="block pb-2">
                            <a
                                href="/collection-list"
                                class="font-hk text-base tracking-wide text-white transition-colors hover:text-primary"
                            >Shop</a
                            >
                        </li>

                        <li class="block pb-2">
                            <a
                                href="/contact"
                                class="font-hk text-base tracking-wide text-white transition-colors hover:text-primary"
                            >Contact Us</a
                            >
                        </li>

                        <li class="block pb-2">
                            <a
                                href="/single"
                                class="font-hk text-base tracking-wide text-white transition-colors hover:text-primary"
                            >Terms & Conditions</a
                            >
                        </li>

                    </ul>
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
