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
                            {{ __('My Family') }}
                        </h1>
                        <div class="hidden sm:block">
                            <div class="flex justify-between pb-3">
                                <div class="w-1/3 pl-4 md:w-2/5">
                                    <span class="font-hkbold text-sm uppercase text-secondary"
                                    >{{ __('Name') }}</span
                                    >
                                </div>
                                <div class="w-1/4 text-center xl:w-1/5">
                                    <span class="font-hkbold text-sm uppercase text-secondary"
                                    >{{ __('Age') }}</span
                                    >
                                </div>
                                <div class="mr-3 w-1/6 text-center md:w-1/5">
                                    <span class="font-hkbold text-sm uppercase text-secondary"
                                    >{{ __('Status') }}</span
                                    >
                                </div>
                            </div>
                        </div>
                        @foreach(auth()->user()->family as $member)
                            <div
                                class="mb-3 flex flex-col items-center justify-between rounded bg-white px-4 py-5 shadow sm:flex-row sm:py-4"
                            >
                                <div
                                    class="flex w-full flex-col border-b border-grey-dark pb-4 text-center sm:w-1/3 sm:border-b-0 sm:pb-0 sm:text-left md:w-2/5 md:flex-row md:items-center"
                                >
                                    <span
                                        class="font-hkbold block pb-2 text-center text-sm uppercase text-secondary sm:hidden"
                                    >{{ __('Product Name') }}</span
                                    >
                                    <span class="mt-2 font-hk text-base text-secondary"
                                    >{{ $member->name }}</span
                                    >
                                </div>
                                <div
                                    class="w-full border-b border-grey-dark pb-4 text-center sm:w-1/5 sm:border-b-0 sm:pb-0"
                                >
                                    <span
                                        class="font-hkbold block pt-3 pb-2 text-center text-sm uppercase text-secondary sm:hidden"
                                    >
                                        {{ __('Date') }}
                                    </span>
                                    <span class="mt-2 font-hk text-base text-secondary"
                                    >{{ $member->age }} {{ __('years old') }}</span
                                    >
                                </div>
                                <div class="pt-3 sm:pt-0">
                                    <p
                                        class="font-hkbold block pb-2 text-center text-sm uppercase text-secondary sm:hidden"
                                    >
                                        {{ __('Status') }}
                                    </p>
                                    <span class="mt-2 font-hk text-base text-secondary">
                                        {{ $member->pivot->relation }}
                                    </span>
                                </div>
                                @if($member->start > now())
                                    <a href="/collection-grid" class="btn btn-primary whitespace-nowrap">
                                        {{ __('Cancel') }}
                                    </a>
                                {{--@else
                                    <a href="/collection-grid" class="btn btn-primary whitespace-nowrap">
                                        {{ __('') }}
                                    </a>--}}
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <x-login-module></x-login-module>
    </div>
@endsection
