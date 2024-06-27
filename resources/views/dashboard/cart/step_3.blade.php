@extends('layouts.app')

@section('content')
    <div><!-- unibeautify:enable -->
        <div class="container border-t border-grey-dark">
            <div
                class="flex flex-col justify-between pt-10 pb-16 sm:pt-12 sm:pb-20 lg:flex-row lg:pb-24 items-start"
            >
                <div class="lg:w-2/3 lg:pr-8 xl:pr-16" style="align-items: flex-start;">
                    <x-dashboard.cart-breadcrumb />
                    <x-dashboard.cart.customer-reminder></x-dashboard.cart.customer-reminder>
                    <div class="pt-8 md:pt-10">
                        <x-dashboard.cart.choose-booklet :booklets_needed="$booklets_needed" :booklets_active="$booklets_active"></x-dashboard.cart.choose-booklet>
                    </div>
                </div>
                <x-dashboard.item-side-bar :items="auth()->user()->pendingCarts"/>
            </div>
        </div>
        <x-login-module></x-login-module>
    </div>
@endsection
