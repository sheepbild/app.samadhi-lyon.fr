@extends('layouts.app')

@section('content')
    <div>
        <div class="container border-t border-grey-dark pt-10 sm:pt-12">
            <x-dashboard.cart-breadcrumb />
            <div
                class="flex flex-col-reverse justify-between pb-16 sm:pb-20 lg:flex-row lg:pb-24"
            >
                <div class="lg:w-3/5">
                    <div class="pt-10">
                        <h1
                            class="font-hkbold pb-3 text-center text-2xl text-secondary sm:text-left"
                        >
                            {{ __('Events added to cart') }}
                        </h1>
                        @if(auth()->user()->pendingCarts->count())
                            <div class="pt-8">
                                <div class="hidden sm:block">
                                    <div class="flex justify-between border-b border-grey-darker">
                                        <div class="w-1/2 pl-8 pb-2 sm:pl-12 lg:w-3/5 xl:w-1/2">
                                        <span class="font-hkbold text-sm uppercase text-secondary"
                                        >{{ __('Product Name') }}</span
                                        >
                                        </div>
                                        <div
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
                                        </div>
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
                                                            src="https://manager.samadhi-lyon.fr/storage/{{ $cart->event->discipline->image }}"
                                                            alt="product image"
                                                            class="object-cover"
                                                        />
                                                    </div>
                                                </div>
                                            </div>
                                            <span class="mt-2 ml-4 font-hk text-base text-secondary"
                                            >
                                            {{ $cart->event->discipline->title }}
                                            ({{ __('In') }} {{ \App\Repositories\Utils::delay($cart->event->start) }})
                                        </span
                                        >
                                        </div>
                                        <div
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
                                        </div>
                                        <div class="w-1/4 pr-10 py-4 text-right lg:w-1/5 xl:w-1/4 xl:pr-10">
                                            <span class="font-hk text-secondary">1 {{ __('Yoga Booklet') }}</span>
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
                        {{--<a href="/" class="btn btn-primary mt-5 sm:mt-0">Update Cart </a>--}}
                    </div>
                </div>
                <div class="mx-auto mt-16 sm:w-2/3 md:w-full lg:mx-0 lg:mt-0 lg:w-1/3">
                    <div class="bg-grey-light py-8 px-8">
                        <h4
                            class="font-hkbold pb-3 text-center text-2xl text-secondary sm:text-left"
                        >
                            {{ __('Cart Total') }}
                        </h4>
<<<<<<< HEAD
=======
                        <div>
                            {{--<p class="font-hkbold pt-1 pb-2 text-secondary">{{ __('Cart Note') }}</p>
                            <p class="pb-4 font-hk text-sm text-secondary">
                                {{ __('Special instructions for us') }}.
                            </p>
                            <label for="cart_note" class="relative block h-0 w-0 overflow-hidden">
                                {{ __('Cart Note') }}
                            </label>
                            <textarea
                                rows="5"
                                placeholder="{{ __('Enter your text') }}"
                                class="form-textarea"
                                id="cart_note"
                            ></textarea>--}}
                        </div>
                        <div class="pt-4">
                            {{--                            <p class="font-hkbold pt-1 pb-4 text-secondary">{{ __('Add Coupon') }}</p>--}}
                            {{--                            <div class="flex justify-between">--}}
                            {{--                                <label--}}
                            {{--                                    for="discount_code"--}}
                            {{--                                    class="relative block h-0 w-0 overflow-hidden"--}}
                            {{--                                >{{ __('Discount Code') }}</label--}}
                            {{--                                >--}}
                            {{--                                <input--}}
                            {{--                                    type="text"--}}
                            {{--                                    placeholder="{{ __('Discount Code') }}"--}}
                            {{--                                    class="form-input w-3/5 xl:w-2/3"--}}
                            {{--                                    id="discount_code"--}}
                            {{--                                />--}}
                            {{--                                <button--}}
                            {{--                                    class="btn btn-outline btn-sm ml-4 w-2/5 lg:ml-2 xl:ml-4 xl:w-1/3"--}}
                            {{--                                    aria-label="Apply button"--}}
                            {{--                                >--}}
                            {{--                                    {{ __('Apply') }}--}}
                            {{--                                </button>--}}
                            {{--                            </div>--}}
                        </div>
>>>>>>> 612810e76967dd8a1a1ccccdf0947a3afcd7471c
                        <div class="mb-12 pt-4">
                            <p class="font-hkbold pt-1 pb-2 text-secondary">{{ __('Cart Total') }}</p>
                            <div class="flex justify-between border-b border-grey-darker pb-1">
                                <span class="font-hk text-secondary">{{ __('Subtotal') }}</span>
                                <span class="font-hk text-secondary">{{ \App\Repositories\CartRepository::getCartBookletNeeded()['yoga'] }} {{ __('Yoga Booklet') }}</span>
                            </div>
                            @if(isset($coupon))
                                <div
                                    class="flex justify-between border-b border-grey-darker pt-2 pb-1"
                                >
                                    <span class="font-hk text-secondary">{{ __('Coupon applied') }}</span>
                                    <span class="font-hk text-secondary">{{ \App\Repositories\CartRepository::getCartBookletNeeded()['yoga'] }} {{ __('Yoga Booklet') }}</span>
                                </div>
                            @endif
                            {{--
                            <div
                                class="flex justify-between border-b border-grey-darker pt-2 pb-1"
                            >
                                <span class="font-hk text-secondary">{{ __('Active booklets') }}</span>
                                <span class="font-hk text-secondary">{{ \App\Models\Booklet::orderByDesc('title')->first()->title }}</span>
                            </div>
                            --}}
                            <div class="flex justify-between pt-3">
                                <span class="font-hkbold text-secondary">Total</span>
                                <span class="font-hkbold text-secondary">{{ \App\Repositories\CartRepository::getCartBookletNeeded()['yoga'] }} {{ __('Yoga Booklet') }}</span>
                            </div>
                        </div>
                        @if(auth()->user()->pendingCarts->count())
                            <a href="/cart/customer-info" class="btn btn-primary w-full">
                                {{ __('Proceed to checkout') }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <x-login-module></x-login-module>
    </div>
@endsection
