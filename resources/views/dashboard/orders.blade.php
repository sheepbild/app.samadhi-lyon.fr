@extends('layouts.app')

@section('content')
    <div><!-- unibeautify:enable -->
        <div class="container border-t border-grey-dark">
            <div
                class="flex flex-col justify-between pt-10 pb-16 sm:pt-12 sm:pb-20 lg:flex-row lg:pb-24"
            >
                <x-dashboard.menu></x-dashboard.menu>

                <div class="mt-12 lg:mt-0 lg:w-3/4">
                    <div class="bg-grey-light py-8 px-5 md:px-8">
                        <div class="flex-row justify-between mb-6">
                            <div class="pb-8">
                                <a
                                    class="tab-item cursor-pointer border-t-2 border-transparent bg-primary px-5 py-4 text-center font-hk font-bold text-white transition-colors sm:text-left"
                                    href="{{ route('cart.buy_booklets') }}"
                                    target="_blank"
                                >
                                    Acheter un nouveau carnet d'offre
                                </a>
                            </div>
                            <h1
                                class="font-hkbold pb-4 text-center text-2xl text-secondary sm:text-left"
                            >
                                {{ __('My Booklets') }}
                            </h1>
                        </div>
                        @if(auth()->user()->user_booklets->whereNotNull('paid_at')->count())
                            <div class="hidden sm:block">
                                <div class="flex justify-between pb-3">
                                    <div class="w-1/5 pl-4">
                                        <span class="font-hkbold text-sm uppercase text-secondary"
                                        >{{ __('Product Name') }}</span
                                        >
                                    </div>
                                    <div class="w-1/5 pl-4">
                                        <span class="font-hkbold text-sm uppercase text-secondary"
                                        >{{ __('Achat') }}</span
                                        >
                                    </div>
                                    <div class="w-1/5 pl-4">
                                        <span class="font-hkbold text-sm uppercase text-secondary"
                                        >{{ __('Price') }}</span
                                        >
                                    </div>
                                    <div class="w-1/5 pl-4">
                                        <span class="font-hkbold text-sm uppercase text-secondary"
                                        >{{ __('Restant') }}</span
                                        >
                                    </div>
                                    <div class="w-1/5 pl-4">
                                        <span class="font-hkbold text-sm uppercase text-secondary"
                                        >{{ __('Facture') }}</span
                                        >
                                    </div>
                                </div>
                            </div>
                            @foreach(auth()->user()->user_booklets->whereNotNull('paid_at')->sortByDesc('paid_at') as $user_booklet)
                                <div
                                    class="mb-3 flex flex-col items-center justify-between rounded bg-white py-5 shadow sm:flex-row sm:py-4"
                                >
                                    <div
                                        class="pl-4 flex w-full flex-col border-b border-grey-dark text-left pb-4 md:w-1/5 w-2/3 sm:border-b-0 sm:pb-0 md:flex-row md:items-center"
                                    >
                                        <p
                                            class="font-hkbold block py-2 text-sm uppercase text-secondary sm:hidden"
                                        >
                                            {{ __('Product Name') }}
                                        </p>
                                        <span class="mt-2 font-hk text-base text-secondary"
                                        >{{ $user_booklet->booklet->title }}</span
                                        >
                                    </div>
                                    <div
                                        class="pl-4 flex w-full flex-col border-b border-grey-dark text-left pb-4 md:w-1/5 w-2/3 sm:border-b-0 sm:pb-0 md:flex-row md:items-center"
                                    >
                                        <p
                                            class="font-hkbold block py-2 text-sm uppercase text-secondary sm:hidden"
                                        >
                                            {{ __('Achat') }}
                                        </p>
                                        <span class="mt-2 font-hk text-base text-secondary w-1/2 text-center flex">
                                            {{ \Carbon\Carbon::parse($user_booklet->paid_at)->format('d/m/Y') }}
                                            @if($user_booklet->expired_at < now())
                                                <span class="description ml-1" data-tippy-content="Ce carnet est expiré.">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5 text-red-600">
                                                      <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                                    </svg>
                                                </span>
                                            @endif
                                        </span>
                                    </div>
                                    <div
                                        class="pl-4 flex w-full flex-col border-b border-grey-dark text-left pb-4 md:w-1/5 w-2/3 sm:border-b-0 sm:pb-0 md:flex-row md:items-center"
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
                                        class="pl-4 flex w-full flex-col border-b border-grey-dark text-left pb-4 md:w-1/5 w-2/3 sm:border-b-0 sm:pb-0 md:flex-row md:items-center"
                                    >
                                        <p
                                            class="font-hkbold block py-2 text-sm uppercase text-secondary sm:hidden"
                                        >
                                            {{ __('Restant') }}
                                        </p>
                                        <span
                                            class="{{ $user_booklet->sessions_left > 0 ? 'bg-v-green-light border-v-green text-v-green' : 'bg-primary-lightest border-primary-light text-primary' }} border px-4 py-3 inline-block rounded font-hk"
                                        >
                                            {{ $user_booklet->sessions_left }} / {{ $user_booklet->sessions_total }}
                                        </span>
                                    </div>
                                    <div
                                        class="pl-4 flex w-full flex-col border-b border-grey-dark text-left pb-4 md:w-1/5 w-2/3 sm:border-b-0 sm:pb-0 md:flex-row md:items-center"
                                    >
                                        <p
                                            class="font-hkbold block py-2 text-sm uppercase text-secondary sm:hidden"
                                        >
                                            {{ __('Facture') }}
                                        </p>
                                        @if($user_booklet->billing_link)
                                            <a title="{{ __('Invoice') }}" class="mt-2 font-hk text-secondary" target="_blank" href="{{ env('MANAGER_URL') .'/storage/billing/'. $user_booklet->billing_link }}">
                                                <img
                                                    src="/assets/img/icons/hero-arrow-down-tray-o.svg"
                                                    class="h-6 w-6 mx-auto"
                                                    alt="{{ __('Invoice') }}"
                                                />
                                            </a>
                                        @elseif($user_booklet->session_id == 'eversport')
                                            <span class="mt-2 font-hk text-secondary">
                                                (Eversports)
                                            </span>
                                        @else
                                            <span class="mt-2 font-hk text-secondary">
                                                {{ __('Coming soon') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p>Aucun carnet d'offre.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <x-login-module></x-login-module>
    </div>
@endsection
