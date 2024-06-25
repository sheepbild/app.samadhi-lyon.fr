@extends('layouts.app')

@section('title', 'Ma famille')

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
                            {{ __('My Family') }}
                        </h1>
                        @if(auth()->user()->family->count())
                            <div class="hidden sm:block">
                                <div class="flex justify-between pb-3">
                                    <div class="w-1/4 pl-4">
                                        <span class="font-hkbold text-sm uppercase text-secondary"
                                        >{{ __('Name') }}</span
                                        >
                                    </div>
                                    <div class="w-1/4 pl-4">
                                        <span class="font-hkbold text-sm uppercase text-secondary"
                                        >{{ __('Age') }}</span
                                        >
                                    </div>
                                    <div class="w-1/4 pl-4">
                                        <span class="font-hkbold text-sm uppercase text-secondary"
                                        >{{ __('Relation') }}</span
                                        >
                                    </div>
                                    <div class="w-1/4 pl-4">
                                        <span class="font-hkbold text-sm uppercase text-secondary"
                                        >{{ __('Action') }}</span
                                        >
                                    </div>
                                </div>
                            </div>
                            @foreach(auth()->user()->family as $member)
                                <div
                                    class="mb-3 flex flex-col items-center justify-between rounded bg-white py-5 shadow sm:flex-row sm:py-4"
                                >
                                    <div
                                        class="pl-4 flex w-full flex-col border-b border-grey-dark text-left pb-4 md:w-1/4 w-1/2 sm:border-b-0 sm:pb-0 md:flex-row md:items-center"
                                    >
                                        <p
                                            class="font-hkbold block py-2 text-sm uppercase text-secondary sm:hidden"
                                        >
                                            {{ __('Name') }}
                                        </p>
                                        <span class="mt-2 font-hk text-base text-secondary"
                                        >{{ $member->name }}</span
                                        >
                                    </div>
                                    <div
                                        class="pl-4 flex w-full flex-col border-b border-grey-dark text-left pb-4 md:w-1/4 w-1/2 sm:border-b-0 sm:pb-0 md:flex-row md:items-center"
                                    >
                                        <p
                                            class="font-hkbold block py-2 text-sm uppercase text-secondary sm:hidden"
                                        >
                                            {{ __('Age') }}
                                        </p>
                                        <span class="mt-2 font-hk text-base text-secondary">
                                            {{ $member->age }} {{ __('years old') }}
                                        </span>
                                    </div>
                                    <div
                                        class="pl-4 flex w-full flex-col border-b border-grey-dark text-left pb-4 md:w-1/4 w-1/2 sm:border-b-0 sm:pb-0 md:flex-row md:items-center"
                                    >
                                        <p
                                            class="font-hkbold block py-2 text-sm uppercase text-secondary sm:hidden"
                                        >
                                            {{ __('Relation') }}
                                        </p>
                                        <span class="mt-2 font-hk text-base text-secondary">
                                            {{ $member->pivot->relation }}
                                        </span>
                                    </div>
                                    <div
                                        class="pl-4 flex w-full flex-col border-b border-grey-dark text-left pb-4 md:w-1/4 w-1/2 sm:border-b-0 sm:pb-0 md:flex-row md:items-center"
                                    >
                                        <p
                                            class="font-hkbold block py-2 text-sm uppercase text-secondary sm:hidden"
                                        >
                                            {{ __('Action') }}
                                        </p>
                                        <a class="mt-2 font-hk text-secondary" href="#">
                                            <img
                                                src="/assets/img/icons/hero-calendar-days-o.svg"
                                                class="h-6 w-6 mx-auto"
                                                alt="icon search"
                                            />
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p>Aucun membre à votre famille.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <x-login-module></x-login-module>
    </div>
@endsection
