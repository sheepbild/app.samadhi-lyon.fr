@extends('layouts.app')

@section('title', 'Paiement effectué avec succès!')

@section('content')
    <div>
        <div class="container border-t border-grey-dark pt-10 sm:pt-12">
            <div class="bg-white">
                <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:pb-24">
                    <div class="max-w-xl">
                      <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Paiement effectué avec succès !</h1>
                      <p class="mt-2 text-sm text-gray-500">Récapitulatif de vos achats :</p>
                    </div>

                <div class="mt-16">
                  <h2 class="sr-only">Récapitulatif des achats</h2>

                  <div class="space-y-20">
                    <div>
                      <h3 class="sr-only">Order placed on <time datetime="2021-01-22">January 22, 2021</time></h3>

                      <div class="rounded-lg bg-gray-50 px-4 py-6 sm:flex sm:items-center sm:justify-between sm:space-x-6 sm:px-6 lg:space-x-8">
                        <dl class="flex-auto space-y-6 divide-y divide-gray-200 text-sm text-gray-600 sm:grid sm:grid-cols-3 sm:gap-x-6 sm:space-y-0 sm:divide-y-0 lg:w-1/2 lg:flex-none lg:gap-x-8">
                          <div class="flex justify-between sm:block">
                            <dt class="font-medium text-gray-900">Date placed</dt>
                            <dd class="sm:mt-1">
                              <time datetime="2021-01-22">January 22, 2021</time>
                            </dd>
                          </div>
                          <div class="flex justify-between pt-6 sm:block sm:pt-0">
                            <dt class="font-medium text-gray-900">Numéro de facture</dt>
                            <dd class="sm:mt-1">{{ auth()->user()->user_booklets->where('session_id', $session_id)->first()->id }}</dd>
                          </div>
                          <div class="flex justify-between pt-6 font-medium text-gray-900 sm:block sm:pt-0">
                            <dt>Total amount</dt>
                            <dd class="sm:mt-1">{{ auth()->user()->user_booklets->where('session_id', $session_id)->first()->total_ttc }}</dd>
                          </div>
                        </dl>
                        <a href="#" class="mt-6 flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:mt-0 sm:w-auto">
                          View Invoice
                          <span class="sr-only">for order WU88191111</span>
                        </a>
                      </div>

                      <table class="mt-4 w-full text-gray-500 sm:mt-6">
                        <caption class="sr-only">
                          Products
                        </caption>
                        <thead class="sr-only text-left text-sm text-gray-500 sm:not-sr-only">
                          <tr>
                            <th scope="col" class="py-3 pr-8 font-normal sm:w-2/5 lg:w-1/3">Produit</th>
                            <th scope="col" class="hidden w-1/5 py-3 pr-8 font-normal sm:table-cell">Prix</th>
                            <th scope="col" class="hidden py-3 pr-8 font-normal sm:table-cell">Statut</th>
                            <th scope="col" class="w-0 py-3 text-right font-normal">Info</th>
                          </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 border-b border-gray-200 text-sm sm:border-t">
                            @foreach(auth()->user()->user_booklets->where('session_id', $session_id) as $user_booklet)
                              <tr>
                                <td class="py-6 pr-8">
                                  <div class="flex items-center">
                                    <img src="{{ asset('assets/img/logo/SVG/short.svg') }}" alt="{{ $user_booklet->booklet->title }}" class="mr-6 h-14 w-16 rounded object-cover object-center">
                                    <div>
                                      <div class="font-medium text-gray-900">#{{ sprintf('%06d', $user_booklet->billing_nb) }} - {{ $user_booklet->booklet->title }}</div>
                                      <div class="mt-1 sm:hidden">{{ number_format($user_booklet->price_ttc, 2, ',', ' ') }}€</div>
                                    </div>
                                  </div>
                                </td>
                                <td class="hidden py-6 pr-8 sm:table-cell">{{ number_format($user_booklet->price_ttc, 2, ',', ' ') }}€</td>
                                <td class="hidden py-6 pr-8 sm:table-cell">Delivered Jan 25, 2021</td>
                                <td class="whitespace-nowrap py-6 text-right font-medium">
                                  <a href="#" class="text-indigo-600">View<span class="hidden lg:inline"> Product</span><span class="sr-only">, Machined Pen and Pencil Set</span></a>
                                </td>
                              </tr>
                          @endforeach

                          <!-- More products... -->
                        </tbody>
                      </table>
                    </div>

                      <!-- More orders... -->
                  </div>
                </div>
              </div>
            </div>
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
                                        <a title="{{ __('Invoice') }}" class="mt-2 font-hk text-secondary" target="_blank" href="{{ env('MANAGER_URL') .'/storage/billing/'. $user_booklet->billing_link }}">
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
