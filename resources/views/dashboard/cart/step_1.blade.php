@extends('layouts.app')

@section('content')
    <div>
        <div class="container border-t border-grey-dark pt-10 sm:pt-12">
            <x-dashboard.cart-breadcrumb />
            <p class="text-v-red flex sm:hidden block">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-6 w-6 mt-1">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                </svg> &nbsp;
                <span>
                    <strong>Attention :</strong> les évènements listé ci-dessous on été ajoutés au panier, mais votre réservation n'a pas encore été confirmée.
                    <br><br>
                    Cliquez dès maintenant sur <strong>"Procéder à la réservation"</strong> et suivez attentivement les 3 étapes.
                </span>
            </p>
            <div
                class="flex flex-col-reverse justify-between pb-16 sm:pb-20 lg:flex-row lg:pb-24"
            >
                <div class="lg:w-3/5">
                    <div class="pt-10 hidden sm:block">
                        <h1
                            class="font-hkbold pb-3 text-center text-2xl text-secondary sm:text-left"
                        >
                            {{ __('Events added to cart') }}
                        </h1>
                        <p class="text-v-red flex">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5 mt-1">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                            </svg> &nbsp;
                            <span>
                                <strong>Attention :</strong> les évènements listé ci-dessous on été ajoutés au panier, mais votre réservation n'a pas encore été confirmée.
                                <br><br>
                                Cliquez dès maintenant sur <strong>"Procéder à la réservation"</strong> et suivez attentivement les 3 étapes.
                            </span>
                        </p>
                        @if(auth()->user()->pendingCarts->count())
                            <div class="pt-8">
                                <div>
                                    <div class="flex justify-between border-b border-grey-darker">
                                        <div class="">
                                        <span class="font-hkbold text-sm uppercase text-secondary"></span>
                                        </div>
                                        <div class="w-1/2 pl-8 pb-2 sm:pl-12 lg:w-3/5 xl:w-1/2">
                                        <span class="font-hkbold text-sm uppercase text-secondary"
                                        >{{ __('Product Name') }}</span
                                        >
                                        </div>
                                        <div class="w-1/4 pl-8 pb-2 sm:pl-12 lg:w-3/5 xl:w-1/4">
                                        <span class="font-hkbold text-sm uppercase text-secondary"
                                        >{{ __('Carnet d\'offre') }}</span
                                        >
                                        </div>
                                        {{--<div
                                            class="w-1/4 pb-2 text-right sm:mr-2 sm:w-1/6 md:mr-18 lg:mr-12 lg:w-1/5 xl:mr-18 xl:w-1/4"
                                        >
                    <span class="font-hkbold text-sm uppercase text-secondary"
                    >{{ __('Quantity') }}</span
                    >
                                        </div>
                                        <div class="w-1/4 pb-2 text-right md:pr-10 lg:w-1/5 xl:w-1/4">
                                        <span class="font-hkbold text-sm uppercase text-secondary"
                                        >{{ __('Price') }}</span
                                        >
                                        </div>--}}
                                    </div>
                                </div>

                                @foreach(auth()->user()->pendingCarts as $cart)
                                    @if($cart->status == 'cancel')
                                        @continue
                                    @endif
                                    <div
                                        class="mb-0 hidden flex-row items-center justify-between border-b border-grey-dark py-3 md:flex"
                                    >
                                        <form method="POST" action="/cart/{{$cart->id}}/cancel">
                                            @csrf
                                            <input
                                                type="hidden"
                                                name="cart_id"
                                                value="{{$cart->id}}"
                                            />
                                            <button type="submit">
                                                <i
                                                    class="bx bx-x mr-6 cursor-pointer text-2xl text-grey-darkest sm:text-3xl"
                                                ></i>
                                            </button>
                                        </form>
                                        <div
                                            class="flex w-1/2 flex-row items-center border-b-0 border-grey-dark pt-0 pb-0 text-left lg:w-3/5 xl:w-1/2"
                                        >
                                            <div class="relative mx-0 w-20 pr-0">
                                                <div class="flex h-20 items-center justify-center rounded">
                                                    <div class="aspect-w-1 aspect-h-1 w-full">
                                                        <img
                                                            @if($cart->event->discipline && $cart->event->discipline->image)
                                                                src="{{ env('MANAGER_URL') .'/storage/'. $cart->event->discipline->image }}"
                                                            @else
                                                                src="/assets/img/banner-8.webp"
                                                            @endif
                                                            alt="Aucune image"
                                                            class="object-cover"
                                                        />
                                                    </div>
                                                </div>
                                            </div>
                                            <span class="mt-2 ml-4 font-hk text-base text-secondary"
                                            >
                                            {{ $cart->event->discipline->title }}
                                            ({{ \Carbon\Carbon::parse($cart->event->start)->since() }})
                                        </span
                                        >
                                        </div>
                                        {{--<div
                                            class="w-full border-b-0 border-grey-dark pb-0 text-center sm:w-1/5 xl:w-1/4"
                                        >
                                            <small>Vous souhaitez inviter des amis ?</small>
                                            <div class="mx-auto mr-8 xl:mr-4 mt-2">
                                                <div
                                                    class="flex justify-center"
                                                    x-data="{ productQuantity: 1 }"
                                                >
                                                    <input
                                                        type="number"
                                                        id="quantity-form-desktop"
                                                        class="form-quantity form-input w-16 rounded-r-none py-0 px-2 text-center"
                                                        x-model="productQuantity"
                                                        min="1"
                                                    />
                                                    <div class="flex flex-col">
                                                    <span
                                                        class="flex-1 cursor-pointer rounded-tr border border-l-0 border-grey-darker bg-white px-1"
                                                        @click="productQuantity++"
                                                    ><i
                                                            class="bx bxs-up-arrow pointer-events-none text-xs text-primary"
                                                        ></i
                                                        ></span>
                                                        <span
                                                            class="flex-1 cursor-pointer rounded-br border border-t-0 border-l-0 border-grey-darker bg-white px-1"
                                                            @click="productQuantity > 1 ? productQuantity-- : productQuanity = 1"
                                                        ><i
                                                                class="bx bxs-down-arrow pointer-events-none text-xs text-primary"
                                                            ></i
                                                            ></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>--}}
                                        <div class="w-1/4 pr-5 py-4 text-right lg:w-1/5 xl:w-1/4">
                                            @if($cart->event->discipline_type == 'yoga')
                                                @if($cart->event->discipline->booklets->first())
                                                    <span class="font-hk text-secondary">1 Carnet {{ $cart->event->discipline->title }}</span>
                                                @else
                                                    <span class="font-hk text-secondary">1 {{ __('Yoga Booklet') }}</span>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="pt-8">
                                <p>{{ __('No items in your cart.') }}</p>
                            </div>
                        @endif
                    </div>

                    <div
                        class="flex flex-col pt-8 sm:flex-row sm:items-center sm:justify-between sm:pt-12"
                    >
                        <a href="/" class="btn btn-outline">{{ __('Continue Shopping') }}</a>
                        @if(!auth()->user()->pendingCarts->count())
                            <a
                                class="font-hk text-primary underline mt-5 sm:mt-0"
                                href="{{ route('cart.buy_booklets') }}"
                            >
                                Acheter un nouveau carnet d'offre
                            </a>
                        @endif
                        {{--<a href="/" class="btn btn-primary mt-5 sm:mt-0">Update Cart </a>--}}
                    </div>
                </div>
                <x-dashboard.item-side-bar></x-dashboard.item-side-bar>
            </div>
        </div>
        <x-login-module></x-login-module>
    </div>
@endsection
