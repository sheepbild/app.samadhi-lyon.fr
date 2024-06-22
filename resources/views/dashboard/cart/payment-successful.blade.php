@extends('layouts.app')

@section('title', 'Paiement effectué avec succès!')

@section('content')
    <div>
        <div class="container border-t border-grey-dark pt-10 sm:pt-12">
            <div
                class="flex flex-col-reverse justify-between pb-16 sm:pb-20 lg:flex-row lg:pb-24"
            >
                <div class="w-full">
                    <div class="pt-10 ml-8">
                        <h1
                            class="font-hkbold pb-3 text-center text-2xl text-secondary sm:text-left"
                        >
                            {{ __('Paiement effectué avec succès !') }}
                        </h1>
                        <p class="mb-8">Récapitulatif des carnets d'offre achetés :</p>
                        <div class="hidden sm:block">
                            <div class="flex justify-between pb-3">
                                <div class="w-1/6 pl-4">
                                    <span class="font-hkbold text-sm uppercase text-secondary"
                                    >{{ __('Product Name') }}</span
                                    >
                                </div>
                                <div class="w-1/6 pl-4">
                                    <span class="font-hkbold text-sm uppercase text-secondary"
                                    >{{ __('Payment method') }}</span
                                    >
                                </div>
                                <div class="w-1/6 pl-4">
                                    <span class="font-hkbold text-sm uppercase text-secondary">
                                        {{ __("Date d'achat") }}
                                    </span>
                                </div>
                                <div class="w-1/6 pl-4">
                                    <span class="font-hkbold text-sm uppercase text-secondary"
                                    >{{ __('Price') }}</span
                                    >
                                </div>
                                <div class="w-1/6 pl-4">
                                    <span class="font-hkbold text-sm uppercase text-secondary"
                                    >{{ __('Restant') }}</span
                                    >
                                </div>
                                <div class="w-1/6 pl-4">
                                    <span class="font-hkbold text-sm uppercase text-secondary"
                                    >{{ __('Facture') }}</span
                                    >
                                </div>
                            </div>
                        </div>
                        @foreach(auth()->user()->user_booklets->where('session_id', $session_id) as $user_booklet)
                            <div
                                class="mb-3 flex flex-col items-center justify-between rounded bg-white py-5 shadow sm:flex-row sm:py-4"
                            >
                                <div
                                    class="pl-4 flex w-full flex-col border-b border-grey-dark text-left pb-4 md:w-1/6w-1/2 sm:border-b-0 sm:pb-0 md:flex-row md:items-center"
                                >
                                    <p
                                        class="font-hkbold block py-2 text-sm uppercase text-secondary sm:hidden"
                                    >
                                        {{ __('Product Name') }}
                                    </p>
                                    <span class="mt-2 font-hk text-base text-secondary"
                                    >#{{ sprintf('%06d', $user_booklet->id) }} - {{ $user_booklet->booklet->title }}</span
                                    >
                                </div>
                                <div
                                    class="pl-4 flex w-full flex-col border-b border-grey-dark text-left pb-4 md:w-1/6w-1/2 sm:border-b-0 sm:pb-0 md:flex-row md:items-center"
                                >
                                    <p
                                        class="font-hkbold block py-2 text-sm uppercase text-secondary sm:hidden"
                                    >
                                        {{ __('Payment method') }}
                                    </p>
                                    <span class="mt-2 font-hk text-base text-secondary">
                                        {{ $user_booklet->payment_mode->title }}
                                    </span>
                                </div>
                                <div
                                    class="pl-4 flex w-full flex-col border-b border-grey-dark text-left pb-4 md:w-1/6w-1/2 sm:border-b-0 sm:pb-0 md:flex-row md:items-center"
                                >
                                    <p
                                        class="font-hkbold block py-2 text-sm uppercase text-secondary sm:hidden"
                                    >
                                        {{ __("Date d'achat") }}
                                    </p>
                                    <span class="mt-2 font-hk text-base text-secondary">
                                        {{ \Carbon\Carbon::parse($user_booklet->paid_at)->format('d/m/Y') }}
                                    </span>
                                </div>
                                <div
                                    class="pl-4 flex w-full flex-col border-b border-grey-dark text-left pb-4 md:w-1/6w-1/2 sm:border-b-0 sm:pb-0 md:flex-row md:items-center"
                                >
                                    <p
                                        class="font-hkbold block py-2 text-sm uppercase text-secondary sm:hidden"
                                    >
                                        {{ __('Price') }}
                                    </p>
                                    <span class="mt-2 font-hk text-base text-secondary">
                                        {{ number_format($user_booklet->price_ttc, 2, ',', ' ') }}€
                                    </span>
                                </div>
                                <div
                                    class="pl-4 flex w-full flex-col border-b border-grey-dark text-left pb-4 md:w-1/6w-1/2 sm:border-b-0 sm:pb-0 md:flex-row md:items-center"
                                >
                                    <p
                                        class="font-hkbold block py-2 text-sm uppercase text-secondary sm:hidden"
                                    >
                                        {{ __('Status') }}
                                    </p>
                                    @if($user_booklet->sessions_left > 0)
                                        <span
                                            class="bg-primary-lightest border border-primary-light px-4 py-3 inline-block rounded font-hk text-primary"
                                        >
                                            {{ $user_booklet->sessions_left }} / {{ $user_booklet->sessions_total }}
                                        </span>
                                    @else
                                        <span
                                            class="bg-primary-lightest border border-primary-light px-4 py-3 inline-block rounded font-hk text-primary"
                                        >
                                            {{ $user_booklet->sessions_used }} / {{ $user_booklet->sessions_total }}
                                        </span>
                                    @endif
                                </div>
                                <div
                                    class="pl-4 flex w-full flex-col border-b border-grey-dark text-left pb-4 md:w-1/6w-1/2 sm:border-b-0 sm:pb-0 md:flex-row md:items-center"
                                >
                                    <p
                                        class="font-hkbold block py-2 text-sm uppercase text-secondary sm:hidden"
                                    >
                                        {{ __('Action') }}
                                    </p>
                                    @if($user_booklet->billing_link)
                                        <a title="{{ __('Invoice') }}" class="mt-2 font-hk text-secondary" target="_blank" href="{{ 'https://manager.samadhi-lyon.fr/storage/billing/'. $user_booklet->billing_link }}">
                                            <img
                                                src="/assets/img/icons/hero-arrow-down-tray-o.svg"
                                                class="h-6 w-6 mx-auto"
                                                alt="{{ __('Invoice') }}"
                                            />
                                        </a>
                                    @else
                                        <span class="mt-2 font-hk text-secondary">
                                            {{ __('Coming soon') }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div
                        class="flex flex-col pt-8 sm:flex-row sm:items-center sm:justify-between sm:pt-12"
                    >
                        <a href="/" class="btn btn-outline">{{ __('Continue Shopping') }}</a>
                        {{--<a href="/" class="btn btn-primary mt-5 sm:mt-0">Update Cart </a>--}}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
