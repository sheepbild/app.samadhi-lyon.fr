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
                        <h1
                            class="font-hkbold pb-6 text-center text-2xl text-secondary sm:text-left"
                        >
                            {{ __('My appointments') }}
                        </h1>
                        @if(auth()->user()->reservations->count())
                            <div class="hidden sm:block">
                                <div class="flex justify-between pb-3">
                                    <div class="w-2/5 pl-4">
                                        <span class="font-hkbold text-sm uppercase text-secondary"
                                        >{{ __('Product Name') }}</span
                                        >
                                    </div>
                                    <div class="w-1/5 pl-4">
                                        <span class="font-hkbold text-sm uppercase text-secondary"
                                        >{{ __('Date') }}</span
                                        >
                                    </div>
                                    <div class="w-1/5 pl-4">
                                        <span class="font-hkbold text-sm uppercase text-secondary"
                                        >{{ __('Status') }}</span
                                        >
                                    </div>
                                    <div class="w-1/5 pl-4">
                                        <span class="font-hkbold text-sm uppercase text-secondary"
                                        >{{ __('Action') }}</span
                                        >
                                    </div>
                                </div>
                            </div>
                            @foreach(auth()->user()->reservations->sortByDesc('start') as $reservation)
                                <div
                                    class="mb-3 flex flex-col items-center justify-between rounded bg-white py-5 shadow sm:flex-row sm:py-4"
                                >
                                    <div
                                        class="pl-4 flex w-full flex-col border-b border-grey-dark text-left pb-4 md:w-2/5 w-2/3 sm:border-b-0 sm:pb-0 md:flex-row md:items-center"
                                    >
                                        <p
                                            class="font-hkbold block py-2 text-sm uppercase text-secondary sm:hidden"
                                        >
                                            {{ __('Product Name') }}
                                        </p>
                                        <div class="relative mx-auto w-20 sm:mx-0 sm:mr-3 sm:pr-0">
                                        <div class="flex h-20 items-center justify-center rounded">
                                            <div class="aspect-w-1 aspect-h-1 w-full">
                                                <img
                                                    @if($reservation->discipline->image)
                                                        src="{{ env('MANAGER_URL') .'/storage/'. $reservation->discipline->image }}"
                                                    @else
                                                        src="/assets/img/banner-8.webp"
                                                    @endif
                                                    alt="product image"
                                                    class="object-cover"
                                                />
                                            </div>
                                        </div>
                                    </div>
                                    <span class="mt-2 font-hk text-base text-secondary"
                                    >{{ $reservation->discipline->title }}</span
                                    >
                                    </div>
                                    <div
                                        class="pl-4 flex w-full flex-col border-b border-grey-dark text-left pb-4 md:w-1/5 w-2/3 sm:border-b-0 sm:pb-0 md:flex-row md:items-center"
                                    >
                                        <p
                                            class="font-hkbold block py-2 text-sm uppercase text-secondary sm:hidden"
                                        >
                                            {{ __('Date') }}
                                        </p>
                                        <span class="mt-2 font-hk text-base text-secondary">
                                        {{ \Carbon\Carbon::parse($reservation->start)->format('d/m/Y \à H\hi') }}
                                    </span>
                                    </div>
                                    <div
                                        class="pl-4 flex w-full flex-col border-b border-grey-dark text-left pb-4 md:w-1/5 w-2/3 sm:border-b-0 sm:pb-0 md:flex-row md:items-center"
                                    >
                                        <p
                                            class="font-hkbold block py-2 text-sm uppercase text-secondary sm:hidden"
                                        >
                                            {{ __('Status') }}
                                        </p>
                                        @if(!(\App\Models\Reservation::where('event_id', $reservation->id)->where('student_id', auth()->user()->id)->whereNull('cancelled_at')->first()))
                                        <span
                                            class="bg-v-pink border border-v-red px-4 py-3 inline-block rounded font-hk text-v-red w-3/5 text-center"
                                        >
                                            {{ __('Cancelled') }}
                                        </span>
                                    @elseif($reservation->start > now())
                                        <span
                                            class="bg-primary-lightest border border-primary-light px-4 py-3 inline-block rounded font-hk text-primary w-3/5 text-center"
                                        >
                                            {{ __('Coming soon') }}
                                        </span
                                        >
                                    @else
                                        <span
                                            class="bg-v-green-light border border-v-green px-4 py-3 inline-block rounded font-hk text-v-green w-3/5 text-center"
                                        >
                                            {{ __('Past') }}
                                        </span>
                                    @endif
                                    </div>
                                    <div
                                        class="pl-4 flex w-full flex-col border-b border-grey-dark text-left pb-4 md:w-1/5 w-2/3 sm:border-b-0 sm:pb-0 md:flex-row md:items-center"
                                    >
                                        <p
                                            class="font-hkbold block py-2 text-sm uppercase text-secondary sm:hidden"
                                        >
                                            {{ __('Action') }}
                                        </p>
                                        @if(\App\Repositories\EventRepository::time_difference($reservation->start) > 24 && !$reservation->pivot->cancelled_at)
                                            <div x-data="{ open: false }" x-on:click.outside="open = false" class="relative">
                                                <img
                                                    x-on:click="open = !open"
                                                    src="/assets/img/icons/hero-ellipsis-horizontal-o.svg"
                                                    class="h-6 w-6 mx-auto"
                                                    alt="{{ __('Voir plus') }}"
                                                />
                                                <div x-show="open" x-transition.opacity class="absolute left-0 z-10 mt-2 w-52 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1">
                                                    <!-- Active: "bg-gray-100", Not Active: "" -->
                                                    @if(\App\Repositories\EventRepository::time_difference($reservation->start) > 24 && !$reservation->pivot->cancelled_at)
                                                        <form method="POST" action="/dashboard/{{ $reservation->pivot['reservations.id'] }}/cancel">
                                                            @csrf
                                                            <input
                                                                type="hidden"
                                                                name="reservation_id"
                                                                value="{{$reservation->id}}"
                                                            />
                                                            <button class="block px-4 py-2 text-sm text-gray-700" role="menuitem" tabindex="-1" id="user-menu-item-0">
                                                                {{__('Cancel Reservation')}}
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p>Aucun rendez-vous passé ou à venir.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <x-login-module></x-login-module>
    </div>

@endsection

