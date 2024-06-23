@extends('layouts.app')

@section('content')
    <div class="container border-t border-grey-dark">
        <div class="flex flex-col items-center justify-between pt-10 pb-16 sm:pt-12 sm:pb-20 lg:flex-row lg:pb-24">
            <form action="{{ route('cart.update_customer_info') }}" method="POST" class="lg:w-2/3 lg:pr-16 xl:pr-20">
                @csrf
                <x-dashboard.cart-breadcrumb />
                <div class="pt-10 md:pt-12">
                    <div class="flex flex-col-reverse items-center justify-between sm:flex-row">
                        <h1 class="font-hk text-xl font-medium text-secondary md:text-2xl">
                            {{ __('Contact information') }}
                        </h1>
{{--                            <p class="font-hk text-secondary">--}}
{{--                                Already have an account?--}}
{{--                                <a href="/login" class="font-hk text-primary">Log in</a>--}}
{{--                            </p>--}}
                    </div>
                    <div class="pt-4 md:pt-5">
                        <input
                            type="email"
                            placeholder="{{ __('Enter your email address') }}"
                            value="{{ auth()->user()->email }}"
                            name="email"
                            class="form-input bg-grey"
                            disabled
                            id="email"
                        />
{{--                            <div class="flex items-center pt-4">--}}
{{--                                <input type="checkbox" class="form-checkbox" id="offers" />--}}
{{--                                <p class="pl-3 font-hk text-sm text-secondary">--}}
{{--                                    Keep me up to date on news and exclusive offers--}}
{{--                                </p>--}}
{{--                            </div>--}}
                    </div>
                </div>
                <div class="pt-4 pb-10">
                    <h4 class="text-center font-hk text-xl font-medium text-secondary sm:text-left md:text-2xl">
                        {{ __('Billing Address') }}
                    </h4>
                    <div class="pt-4 md:pt-5">
                        <div class="flex justify-between">
                            <input
                                type="text"
                                placeholder="{{ __('First Name') }}"
                                value="{{ auth()->user()->first_name }}"
                                class="form-input mb-4 mr-2 sm:mb-5 bg-grey"
                                disabled
                                id="first_name"
                            />
                            <input
                                type="text"
                                placeholder="{{ __('Last Name') }}"
                                value="{{ auth()->user()->last_name }}"
                                class="form-input mb-4 ml-1 sm:mb-5 bg-grey"
                                disabled
                                id="last_name"
                            />
                        </div>
                        <input
                            type="text"
                            placeholder="{{ __('Address') }}"
                            name="street"
                            value="{{ auth()->user()->street }}"
                            class="form-input mb-4 sm:mb-5"
                            id="address"
                        />
                        <input
                            type="text"
                            placeholder="{{ __('City') }}"
                            value="{{ auth()->user()->city }}"
                            class="form-input mb-4 sm:mb-5"
                            name="city"
                            id="city"
                        />
                        <div class="flex justify-between">
                            <input
                                type="text"
                                placeholder="{{ __('Country') }}"
                                value="{{ auth()->user()->country }}"
                                class="form-input mb-4 sm:mb-5"
                                name="country"
                                id="country"
                            />
                            <input
                                type="number"
                                placeholder="{{ __('Zip Code') }}"
                                value="{{ auth()->user()->zip_code }}"
                                class="form-input mb-4 ml-1 sm:mb-5"
                                name="zip_code"
                                id="zip_code"
                            />
                        </div>
                    </div>
                    <div class="flex flex-col items-center justify-between pt-8 sm:flex-row sm:pt-12">
                        <a
                            href="/cart"
                            class="group mb-3 flex items-center font-hk text-sm text-secondary transition-all hover:text-primary group-hover:font-bold sm:mb-0"
                        >
                            <i class="bx bx-chevron-left -mb-1 pr-2 text-2xl text-secondary transition-colors group-hover:text-primary"></i>
                            {{ __('Return to Cart') }}
                        </a>
                        <button class="btn btn-primary">
                            {{ __('Continue to payment') }}
                        </button>
                    </div>
                </div>
            </form>
                {{--  Here is the items info--}}
            <x-dashboard.item-side-bar :items="auth()->user()->pendingCarts "/>
        </div>
        <x-login-module></x-login-module>
    </div>
@endsection
