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
                        <div class="mt-6 rounded border border-grey-darker px-4 py-3 sm:px-5">
                            @if(!$booklets)
                                <form action="">
                                    <p class="font-hkbold text-sm text-secondary">{{ __('Credit card info') }}</p>
                                    <div class="pt-4">
                                        <div class="grid grid-cols-2 gap-5">
                                            <div class="w-full">
                                                <input
                                                    type="number"
                                                    placeholder="Card Number"
                                                    class="form-input"
                                                    id="card"
                                                />
                                            </div>
                                            <div class="w-full">
                                                <input
                                                    type="text"
                                                    placeholder="Name on Card"
                                                    class="form-input"
                                                    id="name"
                                                />
                                            </div>
                                            <div class="w-full">
                                                <input
                                                    type="number"
                                                    placeholder="Expiration date (MM/YY)"
                                                    class="form-input"
                                                    id="expiration_date"
                                                />
                                            </div>
                                            <div class="w-full">
                                                <input
                                                    type="number"
                                                    placeholder="Security code"
                                                    class="form-input"
                                                    id="code"
                                                />
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                @else
                                <form action="">
                                    <p class="font-hkbold text-sm text-secondary">{{ __('Booklets') }}</p>
                                    <div class="pt-4">
                                        @foreach($booklets as $booklet)
                                            <div class="flex justify-between border-b border-grey-dark py-2">
                                                <div class="flex items-center ">
                                                     <input
                                                         type="radio"
                                                         class="form-radio"
                                                         id="{{$booklet->id}}"
                                                         name="booklet"
                                                     />
                                                     <p class="ml-3 font-hk text-secondary">
    {{--                                                     TO DO: GET SESSIONS LEFT FROM RELATIONSHIP TABLE--}}
                                                         {{ $booklet->title}} ({{__('Sessions left')}}: )
                                                     </p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </form>
                            @endif
                        </div>
                    </div>
                    <div
                        class="flex flex-col items-center justify-between pt-8 sm:flex-row sm:pt-12"
                    >
                        <a
                            href="/cart"
                            class="group mb-3 flex items-center font-hk text-sm text-secondary transition-colors hover:text-primary group-hover:font-bold sm:mb-0"
                        >
                            <i
                                class="bx bx-chevron-left -mb-1 pr-2 text-2xl text-secondary transition-colors group-hover:text-primary"
                            ></i>
                            Return to Cart
                        </a>
                        <a href="/" class="btn btn-primary">Pay Now</a>
                    </div>
                </div>
                <x-dashboard.item-side-bar :items="auth()->user()->pendingCarts"/>
            </div>
        </div>
        <x-login-module></x-login-module>
    </div>
@endsection


