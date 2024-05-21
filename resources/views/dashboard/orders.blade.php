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
                            {{ __('My Booklets') }}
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
                                    <span class="mt-2 font-hk text-base text-secondary"
                                    >{{ $user_booklet->booklet->title }}</span
                                    >
                                </div>
                                <div
                                    class="w-full border-b border-grey-dark pb-4 text-center sm:w-1/5 sm:border-b-0 sm:pb-0"
                                >
                <span
                    class="font-hkbold block pt-3 pb-2 text-center text-sm uppercase text-secondary sm:hidden"
                >Quantity</span
                >
                                    <span class="font-hk text-secondary">{{ $user_booklet->payment_mode->title }}</span>
                                </div>
                                <div
                                    class="w-full border-b border-grey-dark pb-4 text-center sm:w-1/6 sm:border-b-0 sm:pr-6 sm:pb-0 sm:text-right xl:w-1/5 xl:pr-16"
                                >
                <span
                    class="font-hkbold block pt-3 pb-2 text-center text-sm uppercase text-secondary sm:hidden"
                >Price</span
                >
                                    <span class="font-hk text-secondary">{{ number_format($user_booklet->price_ttc, 2, ',', ' ') }}€</span>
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
                                        @if($user_booklet->sessions_left > 0)
                                            <span
                                                class="bg-primary-lightest border border-primary-light px-4 py-3 inline-block rounded font-hk text-primary"
                                            >
                                                {{ $user_booklet->sessions_used }} / {{ $user_booklet->sessions_total }}
                                            </span>
                                        @else
                                            <span
                                                class="bg-primary-lightest border border-primary-light px-4 py-3 inline-block rounded font-hk text-primary"
                                            >
                                                {{ $user_booklet->sessions_used }} / {{ $user_booklet->sessions_total }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <x-login-module></x-login-module>
    </div>
@endsection
