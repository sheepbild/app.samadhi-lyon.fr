@extends('layouts.app')

@section('content')

    <div><!-- unibeautify:enable -->
        <div class="container border-t border-grey-dark">
            <div
                class="flex flex-col justify-between pt-10 pb-16 sm:pt-12 sm:pb-20 lg:flex-row lg:pb-24"
            >
                <div class="lg:w-2/3 lg:pr-16 xl:pr-20">
                    <x-dashboard.cart-breadcrumb />
                    <div
                        class="mt-10 rounded border border-grey-darker px-4 sm:px-5 md:mt-12"
                    >
                        <div class="flex justify-between border-b border-grey-dark py-2">
                            <div class="w-1/5">
                                <p class="font-hk text-secondary">{{ __('Contact') }}</p>
                            </div>
                            <div class="w-3/5">
                                <p class="font-hk text-secondary">{{ auth()->user()->email }}</p>
                            </div>
                            <div class="w-1/5 text-right">
                                <a href="/cart/customer-info" class="font-hk text-primary underline">
                                    {{__('Change')}}
                                </a>
                            </div>
                        </div>
                        <div class="flex justify-between py-2">
                            <div class="w-1/5">
                                <p class="font-hk text-secondary">{{ __('Billing address') }}</p>
                            </div>
                            <div class="w-3/5">
                                <p class="font-hk text-secondary">{{ auth()->user()->street }}, {{ auth()->user()->city }} {{ auth()->user()->zip_code }} {{ auth()->user()->country }}</p>
                            </div>
                            <div class="w-1/5 text-right">
                                <a href="/cart/customer-info" class="font-hk text-primary underline">
                                    {{__('Change')}}
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="pt-8 md:pt-10">
                        <h1 class="text-center font-hk text-xl font-medium text-secondary sm:text-left md:text-2xl">
                            {{ __('Choose a booklet') }}
                        </h1>
                        <form method="POST" action="/cart/payment-method">
                            @csrf
                            <div class="mt-5 rounded border border-grey-darker px-4 sm:px-5 md:mt-6">
                                <div class="form-group">
                                    <div class="flex justify-between border-b border-grey-dark py-2">
                                        <div class="flex items-center">
                                            <input
                                                type="radio"
                                                class="form-radio"
                                                name="option"
                                                id="buy_booklets"
                                                value="pay"
                                                checked
                                            />
                                            <label for="buy_booklets" class="ml-3 font-hk text-secondary">
                                                {{ __('Purchase new booklets') }}
                                            </label>
                                        </div>
                                    </div>
                                    @if(auth()->user()->booklets()->first())
                                        <div class="flex justify-between py-2">
                                            <div class="flex items-center">
                                                <input
                                                    type="radio"
                                                    class="form-radio"
                                                    name="option"
                                                    id="consume_booklets"
                                                    value="use"
                                                />
                                                <p class="ml-3 font-hk text-secondary">
                                                    {{ __('Consume one of your booklets') }}
                                                </p>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="flex flex-col-reverse items-center justify-between pt-8 sm:flex-row sm:pt-12">
                                <a
                                    href="/cart"
                                    class="group flex items-center font-hk text-sm text-secondary transition-colors hover:text-primary group-hover:font-bold"
                                >
                                    <i
                                        class="bx bx-chevron-left pr-2 text-xl text-secondary transition-colors group-hover:text-primary"
                                    ></i>
                                    {{ __('Return to Cart') }}
                                </a>
                                <button type="submit"  class="btn btn-primary mb-3 sm:mb-0">{{ __('Select') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
                <x-dashboard.item-side-bar :items="auth()->user()->pendingCarts"/>
            </div>
        </div>
        <x-login-module></x-login-module>
    </div>
@endsection
