@extends('layouts.app')

@section('content')
    <div><!-- unibeautify:enable -->

        <div class="container border-t border-grey-dark">
            <div
                class="flex flex-col items-center justify-between pt-10 pb-16 sm:pt-12 sm:pb-20 lg:flex-row lg:pb-24 items-start"
            >
                <div class="lg:w-2/3 lg:pr-8 xl:pr-16">
                    <x-dashboard.cart.customer-reminder></x-dashboard.cart.customer-reminder>
                    <div class="pt-8 md:pt-10">
                        <h1
                            class="text-center font-hk text-xl font-medium text-secondary sm:text-left md:text-2xl"
                        >
                            {{ __('Select one or multiple booklet collections') }}
                        </h1>
                        <p class="pt-2 font-hk text-secondary">
                            {{ __('All transactions are secure and encrypted') }}
                        </p>
                        <x-dashboard.payment-form :mode="$mode" :booklet_active="$booklet_active"/>
                    </div>
                </div>
                @if($mode)
                    <x-dashboard.item-side-bar :items="auth()->user()->pendingCarts"/>
                @endif
            </div>
        </div>
        <x-login-module></x-login-module>
    </div>
@endsection
