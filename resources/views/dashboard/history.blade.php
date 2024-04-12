@extends('layouts.app')

@section('content')
    <div><!-- unibeautify:enable -->

        <div class="container border-t border-grey-dark">
            <div
                class="flex flex-col justify-between pt-10 pb-16 sm:pt-12 sm:pb-20 lg:flex-row lg:pb-24"
            >
                <x-dashboard.menu></x-dashboard.menu>

                <div class="mt-12 lg:mt-0 lg:w-3/4">
                    <div class="bg-grey-light py-8 px-5 md:px-8">
                        <h1
                            class="font-hkbold pb-6 text-center text-2xl text-secondary sm:text-left"
                        >
                            {{ __('My History') }}
                        </h1>
                        <div class="hidden sm:block">
                            <div class="flex justify-between pb-3">
                                <div class="w-1/3 pl-4 md:w-2/5">
              <span class="font-hkbold text-sm uppercase text-secondary"
              >{{ __('Product Name') }}</span
              >
                                </div>
                                <div class="w-1/4 text-center xl:w-1/5">
              <span class="font-hkbold text-sm uppercase text-secondary"
              >Date</span
              >
                                </div>
                                <div class="mr-3 w-1/6 text-center md:w-1/5">
              <span class="font-hkbold text-sm uppercase text-secondary"
              >Price</span
              >
                                </div>
                                <div class="w-3/10 text-center md:w-1/5">
              <span
                  class="font-hkbold pr-8 text-sm uppercase text-secondary md:pr-16 xl:pr-8"
              >Action</span
              >
                                </div>
                            </div>
                        </div>
                        @foreach([] as $event)
                            <div
                                class="mb-3 flex flex-col items-center justify-between rounded bg-white px-4 py-5 shadow sm:flex-row sm:py-4"
                            >
                                <div
                                    class="flex w-full flex-col border-b border-grey-dark pb-4 text-center sm:w-1/3 sm:border-b-0 sm:pb-0 sm:text-left md:w-2/5 md:flex-row md:items-center"
                                >
            <span
                class="font-hkbold block pb-2 text-center text-sm uppercase text-secondary sm:hidden"
            >Product Name</span
            >
                                    <div class="relative mx-auto w-20 sm:mx-0 sm:mr-3 sm:pr-0">
                                        <div class="flex h-20 items-center justify-center rounded">
                                            <div class="aspect-w-1 aspect-h-1 w-full">
                                                <img
                                                    src="https://source.unsplash.com/1000x640/?ack-1"
                                                    alt="product image"
                                                    class="object-cover"
                                                />
                                            </div>
                                        </div>
                                    </div>
                                    <span class="mt-2 font-hk text-base text-secondary"
                                    >Black Blake</span
                                    >
                                </div>
                                <div
                                    class="w-full border-b border-grey-dark pb-4 text-center sm:w-1/5 sm:border-b-0 sm:pb-0"
                                >
            <span
                class="font-hkbold block pt-3 pb-2 text-center text-sm uppercase text-secondary sm:hidden"
            >Quantity</span
            >
                                    <span class="font-hk text-secondary">4</span>
                                </div>
                                <div
                                    class="w-full pb-4 text-center sm:w-1/6 sm:pr-6 sm:pb-0 sm:text-right xl:w-1/5 xl:pr-16"
                                >
            <span
                class="font-hkbold block pt-3 pb-2 text-center text-sm uppercase text-secondary sm:hidden"
            >Price</span
            >
                                    <span class="font-hk text-secondary">$1045</span>
                                </div>
                                <a href="/collection-grid" class="btn btn-primary whitespace-nowrap"
                                >Buy Again</a
                                >
                            </div>
                        @endforeach

                        <div class="flex justify-center pt-6 md:justify-end">
          <span
              class="cursor-pointer pr-5 font-hk font-semibold text-grey-darkest transition-colors hover:text-black"
          >Previous</span
          >
                            <span
                                class="mr-3 flex h-6 w-6 cursor-pointer items-center justify-center rounded-full font-hk text-sm font-semibold text-black transition-colors hover:bg-primary hover:text-white"
                            >1</span
                            >
                            <span
                                class="mr-3 flex h-6 w-6 cursor-pointer items-center justify-center rounded-full font-hk text-sm font-semibold text-black transition-colors hover:bg-primary hover:text-white"
                            >2</span
                            >
                            <span
                                class="mr-3 flex h-6 w-6 cursor-pointer items-center justify-center rounded-full font-hk text-sm font-semibold text-black transition-colors hover:bg-primary hover:text-white"
                            >3</span
                            >
                            <span
                                class="cursor-pointer pl-2 font-hk font-semibold text-grey-darkest transition-colors hover:text-black"
                            >Next</span
                            >

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <x-layouts.login-module></x-layouts.login-module>
    </div>
@endsection
