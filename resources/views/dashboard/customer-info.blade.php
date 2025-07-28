@extends('layouts.app')

@section('content')
    <div>
        <div class="container border-t border-grey-dark">
            <div class="flex flex-col items-center justify-between pt-10 pb-16 sm:pt-12 sm:pb-20 lg:flex-row lg:pb-24">
                <div class="lg:w-2/3 lg:pr-16 xl:pr-20">
                    <div class="flex flex-wrap items-center">
                        <a href="/cart/index"
                           class="transition-all border-b border-transparent hover:border-primary text-sm text-secondary hover:text-primary font-hk">
                            Cart
                        </a>
                        <i class="bx bx-chevron-right text-sm text-secondary px-2"></i>

                        <a href="/cart/customer-info"
                           class="transition-all border-b border-transparent hover:border-primary text-sm text-secondary hover:text-primary font-hk font-bold ">
                            Customer information
                        </a>
                        <i class="bx bx-chevron-right text-sm text-secondary px-2"></i>

                        <a href="/cart/shipping-method"
                           class="transition-all border-b border-transparent hover:border-primary text-sm text-secondary hover:text-primary font-hk">
                            Shipping method
                        </a>
                        <i class="bx bx-chevron-right text-sm text-secondary px-2"></i>

                        <a href="/cart/payment-method"
                           class="transition-all border-b border-transparent hover:border-primary text-sm text-secondary hover:text-primary font-hk">
                            Payment method
                        </a>
                        <i class="bx bx-chevron-right text-sm text-transparent px-2"></i>

                    </div>

                    <div class="pt-10 md:pt-12">
                        <div class="flex flex-col-reverse items-center justify-between sm:flex-row">
                            <h1 class="font-hk text-xl font-medium text-secondary md:text-2xl">
                                Contact information
                            </h1>
{{--                            <p class="font-hk text-secondary">--}}
{{--                                Already have an account?--}}
{{--                                <a href="/login" class="font-hk text-primary">Log in</a>--}}
{{--                            </p>--}}
                        </div>
                        <div class="pt-4 md:pt-5">
                            <input
                                type="email"
                                placeholder="Enter your email address"
                                class="form-input"
                                id="email"
                            />
                            <div class="flex items-center pt-4">
                                <input type="checkbox" class="form-checkbox" id="offers" />
                                <p class="pl-3 font-hk text-sm text-secondary">
                                    Keep me up to date on news and exclusive offers
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="pt-4 pb-10">
                        <h4
                            class="text-center font-hk text-xl font-medium text-secondary sm:text-left md:text-2xl"
                        >
                            Shipping address
                        </h4>
                        <div class="pt-4 md:pt-5">
                            <div class="flex justify-between">
                                <input
                                    type="text"
                                    placeholder="First Name"
                                    class="form-input mb-4 mr-2 sm:mb-5"
                                    id="first_name"
                                />
                                <input
                                    type="text"
                                    placeholder="Last Name"
                                    class="form-input mb-4 ml-1 sm:mb-5"
                                    id="last_name"
                                />
                            </div>

                            <input
                                type="text"
                                placeholder="You address"
                                class="form-input mb-4 sm:mb-5"
                                id="address"
                            />

                            <input
                                type="text"
                                placeholder="Apartment, Suite, etc"
                                class="form-input mb-4 sm:mb-5"
                                id="address2"
                            />
                            <input
                                type="text"
                                placeholder="City"
                                class="form-input mb-4 sm:mb-5"
                                id="city"
                            />
                            <div class="flex justify-between">
                                <input
                                    type="text"
                                    placeholder="Country/Region"
                                    class="form-input mb-4 mr-2 sm:mb-5"
                                    id="country"
                                />
                                <input
                                    type="number"
                                    placeholder="Post code"
                                    class="form-input mb-4 ml-1 sm:mb-5"
                                    id="post_code"
                                />
                            </div>
                            <div class="flex items-center pt-2">
                                <input type="checkbox" class="form-checkbox" id="save_info" />
                                <p class="pl-3 font-hk text-sm text-secondary">
                                    Save this information for next time
                                </p>
                            </div>
                        </div>
                        <div
                            class="flex flex-col items-center justify-between pt-8 sm:flex-row sm:pt-12"
                        >
                            <a
                                href="/cart"
                                class="group mb-3 flex items-center font-hk text-sm text-secondary transition-all hover:text-primary group-hover:font-bold sm:mb-0"
                            >
                                <i
                                    class="bx bx-chevron-left -mb-1 pr-2 text-2xl text-secondary transition-colors group-hover:text-primary"
                                ></i>
                                Return to Cart
                            </a>
                            <a href="/cart/shipping-method" class="btn btn-primary"
                            >Continue to shipping method</a
                            >
                        </div>
                    </div>
                </div>
                {{--  Here is the items info--}}
            </div>
        </div>
        <x-login-module></x-login-module>
    </div>
@endsection
