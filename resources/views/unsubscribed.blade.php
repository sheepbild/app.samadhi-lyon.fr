@extends('layouts.app')

@section('content')
    <div><!-- unibeautify:enable -->
        <div class="container" style="margin-bottom:50px;">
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
                            class="font-butler text-2xl text-white sm:text-3xl md:text-4.5xl lg:text-5xl w-1/2"
                        >
                            Vous êtes désinscrit de la newsletter.
                        </h1>
                    </div>
                </div>
            </div>
        </div>

        <x-login-module></x-login-module>

    </div>
@endsection('content')
