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
                            {{ __('Order List') }}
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
              >{{ __('Quantity') }}</span
              >
                                </div>
                                <div class="mr-3 w-1/6 text-center md:w-1/5">
              <span class="font-hkbold text-sm uppercase text-secondary"
              >{{ __('Price') }}</span
              >
                                </div>
                                <div class="w-3/10 text-center md:w-1/5">
              <span
                  class="font-hkbold pr-8 text-sm uppercase text-secondary md:pr-16 xl:pr-8"
              >{{ __('Status') }}</span
              >
                                </div>
                            </div>
                        </div>
                        @foreach(auth()->user()->user_booklets as $user_booklet)
                            <div
                                class="mb-3 flex flex-col items-center justify-between rounded bg-white px-4 py-5 shadow sm:flex-row sm:py-4"
                            >
                                <div
                                    class="flex w-full flex-col border-b border-grey-dark pb-4 text-center sm:w-1/3 sm:border-b-0 sm:pb-0 sm:text-left md:w-2/5 md:flex-row md:items-center"
                                >
                <span
                    class="font-hkbold block pb-2 text-center text-sm uppercase text-secondary sm:hidden"
                >{{ $user_booklet->booklet->title }}</span
                >
                                    <div class="relative mx-auto w-20 sm:mx-0 sm:mr-3 sm:pr-0">
                                        <div class="aspect-w-1 aspect-h-1 w-full">
                                            <img
                                                src="https://source.unsplash.com/1000x640/?oes-3"
                                                alt="product image"
                                                class="object-cover"
                                            />
                                        </div>
                                    </div>
                                    <span class="mt-2 font-hk text-base text-secondary"
                                    >{{ $user_booklet->payment_mode->title }}</span
                                    >
                                </div>
                                <div
                                    class="w-full border-b border-grey-dark pb-4 text-center sm:w-1/5 sm:border-b-0 sm:pb-0"
                                >
                <span
                    class="font-hkbold block pt-3 pb-2 text-center text-sm uppercase text-secondary sm:hidden"
                >Quantity</span
                >
                                    <span class="font-hk text-secondary">11</span>
                                </div>
                                <div
                                    class="w-full border-b border-grey-dark pb-4 text-center sm:w-1/6 sm:border-b-0 sm:pr-6 sm:pb-0 sm:text-right xl:w-1/5 xl:pr-16"
                                >
                <span
                    class="font-hkbold block pt-3 pb-2 text-center text-sm uppercase text-secondary sm:hidden"
                >Price</span
                >
                                    <span class="font-hk text-secondary">$1045</span>
                                </div>
                                <div
                                    class="w-full text-center sm:w-3/10 sm:text-right md:w-1/4 xl:w-1/5"
                                >
                                    <div class="pt-3 sm:pt-0">
                                        <p
                                            class="font-hkbold block pb-2 text-center text-sm uppercase text-secondary sm:hidden"
                                        >
                                            Status
                                        </p>
                                        <span
                                            class="bg-primary-lightest border border-primary-light px-4 py-3 inline-block rounded font-hk text-primary"
                                        >In Progress</span
                                        >
                                    </div>
                                </div>
                            </div>
                        @endforeach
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
                                    <div class="aspect-w-1 aspect-h-1 w-full">
                                        <img
                                            src="https://source.unsplash.com/1000x640/?ack-3"
                                            alt="product image"
                                            class="object-cover"
                                        />
                                    </div>
                                </div>
                                <span class="mt-2 font-hk text-base text-secondary"
                                >Party Blake</span
                                >
                            </div>
                            <div
                                class="w-full border-b border-grey-dark pb-4 text-center sm:w-1/5 sm:border-b-0 sm:pb-0"
                            >
            <span
                class="font-hkbold block pt-3 pb-2 text-center text-sm uppercase text-secondary sm:hidden"
            >Quantity</span
            >
                                <span class="font-hk text-secondary">10</span>
                            </div>
                            <div
                                class="w-full border-b border-grey-dark pb-4 text-center sm:w-1/6 sm:border-b-0 sm:pr-6 sm:pb-0 sm:text-right xl:w-1/5 xl:pr-16"
                            >
            <span
                class="font-hkbold block pt-3 pb-2 text-center text-sm uppercase text-secondary sm:hidden"
            >Price</span
            >
                                <span class="font-hk text-secondary">$1045</span>
                            </div>
                            <div
                                class="w-full text-center sm:w-3/10 sm:text-right md:w-1/4 xl:w-1/5"
                            >
                                <div class="pt-3 sm:pt-0">
                                    <p
                                        class="font-hkbold block pb-2 text-center text-sm uppercase text-secondary sm:hidden"
                                    >
                                        Status
                                    </p>
                                    <span
                                        class="bg-v-green-light border border-v-green px-4 py-3 inline-block rounded font-hk text-v-green"
                                    >Order received</span
                                    >
                                </div>
                            </div>
                        </div>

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
                                    <div class="aspect-w-1 aspect-h-1 w-full">
                                        <img
                                            src="https://source.unsplash.com/1000x640/?oes-4"
                                            alt="product image"
                                            class="object-cover"
                                        />
                                    </div>
                                </div>
                                <span class="mt-2 font-hk text-base text-secondary"
                                >Siberian Boots</span
                                >
                            </div>
                            <div
                                class="w-full border-b border-grey-dark pb-4 text-center sm:w-1/5 sm:border-b-0 sm:pb-0"
                            >
            <span
                class="font-hkbold block pt-3 pb-2 text-center text-sm uppercase text-secondary sm:hidden"
            >Quantity</span
            >
                                <span class="font-hk text-secondary">7</span>
                            </div>
                            <div
                                class="w-full border-b border-grey-dark pb-4 text-center sm:w-1/6 sm:border-b-0 sm:pr-6 sm:pb-0 sm:text-right xl:w-1/5 xl:pr-16"
                            >
            <span
                class="font-hkbold block pt-3 pb-2 text-center text-sm uppercase text-secondary sm:hidden"
            >Price</span
            >
                                <span class="font-hk text-secondary">$1045</span>
                            </div>
                            <div
                                class="w-full text-center sm:w-3/10 sm:text-right md:w-1/4 xl:w-1/5"
                            >
                                <div class="pt-3 sm:pt-0">
                                    <p
                                        class="font-hkbold block pb-2 text-center text-sm uppercase text-secondary sm:hidden"
                                    >
                                        Status
                                    </p>
                                    <span
                                        class="bg-v-blue-light border border-v-blue px-4 py-3 inline-block rounded font-hk text-v-blue"
                                    >On the way</span
                                    >
                                </div>
                            </div>
                        </div>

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
                                    <div class="aspect-w-1 aspect-h-1 w-full">
                                        <img
                                            src="https://source.unsplash.com/1000x640/?ass-1"
                                            alt="product image"
                                            class="object-cover"
                                        />
                                    </div>
                                </div>
                                <span class="mt-2 font-hk text-base text-secondary"
                                >Cat eye</span
                                >
                            </div>
                            <div
                                class="w-full border-b border-grey-dark pb-4 text-center sm:w-1/5 sm:border-b-0 sm:pb-0"
                            >
            <span
                class="font-hkbold block pt-3 pb-2 text-center text-sm uppercase text-secondary sm:hidden"
            >Quantity</span
            >
                                <span class="font-hk text-secondary">12</span>
                            </div>
                            <div
                                class="w-full border-b border-grey-dark pb-4 text-center sm:w-1/6 sm:border-b-0 sm:pr-6 sm:pb-0 sm:text-right xl:w-1/5 xl:pr-16"
                            >
            <span
                class="font-hkbold block pt-3 pb-2 text-center text-sm uppercase text-secondary sm:hidden"
            >Price</span
            >
                                <span class="font-hk text-secondary">$1045</span>
                            </div>
                            <div
                                class="w-full text-center sm:w-3/10 sm:text-right md:w-1/4 xl:w-1/5"
                            >
                                <div class="pt-3 sm:pt-0">
                                    <p
                                        class="font-hkbold block pb-2 text-center text-sm uppercase text-secondary sm:hidden"
                                    >
                                        Status
                                    </p>
                                    <span
                                        class="bg-v-pink border border-v-red px-4 py-3 inline-block rounded font-hk text-v-red"
                                    >Delivery Failed</span
                                    >
                                </div>
                            </div>
                        </div>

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
                                    <div class="aspect-w-1 aspect-h-1 w-full">
                                        <img
                                            src="https://source.unsplash.com/1000x640/?tch-4"
                                            alt="product image"
                                            class="object-cover"
                                        />
                                    </div>
                                </div>
                                <span class="mt-2 font-hk text-base text-secondary"
                                >Princess</span
                                >
                            </div>
                            <div
                                class="w-full border-b border-grey-dark pb-4 text-center sm:w-1/5 sm:border-b-0 sm:pb-0"
                            >
            <span
                class="font-hkbold block pt-3 pb-2 text-center text-sm uppercase text-secondary sm:hidden"
            >Quantity</span
            >
                                <span class="font-hk text-secondary">3</span>
                            </div>
                            <div
                                class="w-full border-b border-grey-dark pb-4 text-center sm:w-1/6 sm:border-b-0 sm:pr-6 sm:pb-0 sm:text-right xl:w-1/5 xl:pr-16"
                            >
            <span
                class="font-hkbold block pt-3 pb-2 text-center text-sm uppercase text-secondary sm:hidden"
            >Price</span
            >
                                <span class="font-hk text-secondary">$1045</span>
                            </div>
                            <div
                                class="w-full text-center sm:w-3/10 sm:text-right md:w-1/4 xl:w-1/5"
                            >
                                <div class="pt-3 sm:pt-0">
                                    <p
                                        class="font-hkbold block pb-2 text-center text-sm uppercase text-secondary sm:hidden"
                                    >
                                        Status
                                    </p>
                                    <span
                                        class="bg-v-purple-light border border-v-purple px-4 py-3 inline-block rounded font-hk text-v-purple"
                                    >On Hold</span
                                    >
                                </div>
                            </div>
                        </div>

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
                                    <div class="aspect-w-1 aspect-h-1 w-full">
                                        <img
                                            src="https://source.unsplash.com/1000x640/?ack-1"
                                            alt="product image"
                                            class="object-cover"
                                        />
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
                                class="w-full border-b border-grey-dark pb-4 text-center sm:w-1/6 sm:border-b-0 sm:pr-6 sm:pb-0 sm:text-right xl:w-1/5 xl:pr-16"
                            >
            <span
                class="font-hkbold block pt-3 pb-2 text-center text-sm uppercase text-secondary sm:hidden"
            >Price</span
            >
                                <span class="font-hk text-secondary">$1045</span>
                            </div>
                            <div
                                class="w-full text-center sm:w-3/10 sm:text-right md:w-1/4 xl:w-1/5"
                            >
                                <div class="pt-3 sm:pt-0">
                                    <p
                                        class="font-hkbold block pb-2 text-center text-sm uppercase text-secondary sm:hidden"
                                    >
                                        Status
                                    </p>
                                    <span
                                        class="bg-primary-lightest border border-primary-light px-4 py-3 inline-block rounded font-hk text-primary"
                                    >In Progress</span
                                    >
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <x-login-module></x-login-module>
    </div>
@endsection
