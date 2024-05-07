@extends('layouts.app')

@section('content')
    <div><!-- unibeautify:enable -->

        <div class="container border-t border-grey-dark">
            <div
                class="flex flex-col items-center justify-between pt-10 pb-16 sm:pt-12 sm:pb-20 lg:flex-row lg:pb-24"
            >
                <div class="lg:w-2/3 lg:pr-16 xl:pr-20">
                    <x-dashboard.cart-breadcrumb />
                    <div
                        class="mt-10 rounded border border-grey-darker px-4 py-3 sm:px-5 md:mt-12"
                    >
                        <div class="flex border-b border-grey-dark pb-2">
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
                        <div class="flex border-b border-grey-dark pt-2 pb-2">
                            <div class="w-1/5">
                                <p class="font-hk text-secondary">{{ __('Ship to') }}</p>
                            </div>
                            <div class="w-3/5">
                                <p class="font-hk text-secondary">{{ auth()->user()->adresse_rue }}, {{ auth()->user()->adresse_ville }} {{ auth()->user()->adresse_cp }} {{ auth()->user()->adresse_pays }}</p>
                            </div>
                            <div class="w-1/5 text-right">
                                <a href="/cart/customer-info" class="font-hk text-primary underline">
                                    {{__('Change')}}
                                </a>
                            </div>
                        </div>
                        <div class="flex pt-2">
                            <div class="w-1/5">
                                <p class="font-hk text-secondary">{{__('Method')}}</p>
                            </div>
                            <p class="font-hk text-secondary">{{__('International Shipping · $20.00') }}</p>
                        </div>
                    </div>
                    <div class="pt-8 md:pt-10">
                        <h1
                            class="text-center font-hk text-xl font-medium text-secondary sm:text-left md:text-2xl"
                        >
                            {{ __('Payment method') }}
                        </h1>
                        <p class="pt-2 font-hk text-secondary">
                            {{ __('All transactions are secure and encrypted') }}
                        </p>
                        @if(!$paymentMode)
                            <x-dashboard.reservation-form :booklets="$booklets"/>
                        @else
                            <x-dashboard.payment-form :paymentMode="$paymentMode"/>
                        @endif
                    </div>
                </div>
                <x-dashboard.item-side-bar :items="auth()->user()->pendingCarts"/>
            </div>
        </div>
        <x-login-module></x-login-module>
    </div>
@endsection


