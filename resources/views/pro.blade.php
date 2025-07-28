@extends('layouts.app')

@section('content')
    <div><!-- unibeautify:enable -->
        <div class="container">
            <div class="relative flex">
                <div
                    class="ml-auto h-56 w-3/4 bg-cover bg-center bg-no-repeat lg:h-68"
                    style="background-image:url({{ env('MANAGER_URL') .'/storage/'. App\Models\Setting::where('key', 'samadhi')->first()->banner_image }}); background-position:50% 46%;"

                ></div>
                <div
                    class="c-hero-gradient-bg absolute top-0 left-0 h-56 w-full bg-cover bg-no-repeat lg:h-68"
                >
                    <div class="py-20 px-6 sm:px-12 lg:px-20">
                        <h1
                            class="font-butler text-2xl text-white sm:text-3xl md:text-4.5xl lg:text-5xl"
                        >
                            {{ __('Pour les pros') }}
                        </h1>
                        <div class="flex pt-2">
                            <a
                                href="/"
                                class="font-hk text-base text-white transition-colors hover:text-primary"
                            >{{ __('Home') }}</a>
                            <span class="px-2 font-hk text-base text-white">•</span>
                            <span class="font-hk text-base text-white">{{ __('Pour les pros') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="py-20 lg:py-24">
                <p
                    class="mx-auto mt-6 mb-12 text-center font-hk text-base text-secondary lg:mt-10 lg:w-3/4"
                >
                    @if($settings->pro_page)
                        {{ $settings->pro_page }}
                    @else
                        A venir
                    @endif
                </p>
            </div>
        </div>
        <x-login-module></x-login-module>

    </div>
@endsection('content')
