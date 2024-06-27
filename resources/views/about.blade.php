@extends('layouts.app')

@section('content')
    <div><!-- unibeautify:enable -->
        <div class="container">
            <div class="relative flex">
                <div
                    class="ml-auto h-56 w-3/4 bg-cover bg-center bg-no-repeat lg:h-68"
                    style="background-image:url(https://manager.samadhi-lyon.fr/storage/{{ App\Models\Setting::where('key', 'samadhi')->first()->banner_image }}); background-position:50% 46%;"

                ></div>
                <div
                    class="c-hero-gradient-bg absolute top-0 left-0 h-56 w-full bg-cover bg-no-repeat lg:h-68"
                >
                    <div class="py-20 px-6 sm:px-12 lg:px-20">
                        <h1
                            class="font-butler text-2xl text-white sm:text-3xl md:text-4.5xl lg:text-5xl"
                        >
                            {{ __('About Us') }}
                        </h1>
                        <div class="flex pt-2">
                            <a
                                href="/"
                                class="font-hk text-base text-white transition-colors hover:text-primary"
                            >{{ __('Home') }}</a>
                            <span class="px-2 font-hk text-base text-white">•</span>
                            <span class="font-hk text-base text-white">{{ __('About Us') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="py-20 lg:py-24">
    <span
        class="mb-3 block text-center font-hk text-sm uppercase text-secondary sm:text-base md:text-lg"
    >{{ __('Our Story') }}</span
    >
                <h1
                    class="text-center font-butler text-2xl text-secondary sm:text-3xl md:text-4.5xl lg:text-5xl"
                >
                    {{ __('Get To Know Us') }}
                </h1>
                <p
                    class="mx-auto mt-6 mb-12 text-center font-hk text-base text-secondary lg:mt-10 lg:w-3/4"
                >
                    Samadhi est un centre de yoga et de thérapies douces en plein cœur du pôle bien-être de
                    Sainte-Foy-lès-Lyon, à quelques pas de Calicéo.
                </p>
                <div
                    class="flex flex-col justify-between text-center sm:text-left md:flex-row"
                >
                    <div class="mt-12 md:mt-0 md:w-1/2">
                        <div
                            class="mx-auto w-full border border-grey-darker px-6 py-10 text-center shadow lg:mx-0 lg:py-8 lg:text-left xl:px-8"
                        >
                            <h2
                                class="border-b border-grey-dark pb-6 font-butler text-2xl text-secondary sm:text-3xl md:text-4xl"
                            >
                                Contact rapide
                            </h2>
                            <h4
                                class="pt-8 font-hk text-lg font-bold uppercase text-secondary sm:text-xl"
                            >
                                Email
                            </h4>
                            <p class="font-hk text-primary underline"><a href="tel:{{ $settings->email }}">{{ $settings->email }}</a></p>

                            <h4
                                class="pt-8 font-hk text-lg font-bold uppercase text-secondary sm:text-xl"
                            >
                                Téléphone
                            </h4>
                            <p class="font-hk">
                                Principal : <a class="underline text-primary" href="tel:{{ $settings->tel_princ }}">{{ $settings->tel_princ }}</a>
                                <br>
                                Secondaire : <a class="underline text-primary" href="tel:{{ $settings->tel_sec }}">{{ $settings->tel_sec }}</a>
                            </p>

                            <h4
                                class="pt-8 font-hk text-lg font-bold uppercase text-secondary sm:text-xl"
                            >
                                Le lieu
                            </h4>
                            <p class="pt-3 font-hk text-lg font-bold text-secondary">
                                Adresse
                            </p>
                            <p class="font-hk text-secondary">
                                <a href="https://www.google.fr/maps/place/Sam%C4%81dhi/@45.731295,4.7853158,17z/data=!3m1!4b1!4m6!3m5!1s0x47f4eb56a21f8903:0x40799e3ed300202!8m2!3d45.7312913!4d4.7878907!16s%2Fg%2F11lqnrxd19?entry=ttu" class="text-primary underline">{{ $settings->address }} {{ $settings->city }} {{ $settings->postcode }}</a>
                            </p>

                            <p class="pt-3 font-hk text-lg font-bold text-secondary">
                                Horaires d'ouvertures
                            </p>
                            <p class="font-hk text-secondary">
                                <span class="text-primary"></span>Lun - Sam : 09h00 - 21h00
                            </p>


                            <div class="pt-8">
                                <h4
                                    class="font-hk text-lg font-bold uppercase text-secondary sm:text-xl"
                                >
                                    Follow Us
                                </h4>
                                <div class="flex justify-center pt-3 lg:justify-start">
                                    @if($settings->facebook)
                                        <a
                                            href="{{ $settings->facebook }}"
                                            class="mr-2 flex items-center rounded-full bg-secondary-lighter p-3 text-xl transition-colors hover:bg-primary"
                                        >
                                            <i class="bx bxl-facebook text-white"></i>
                                        </a>
                                    @endif
                                    @if($settings->instagram)
                                        <a
                                            href="{{ $settings->instagram }}"
                                            class="mr-2 flex items-center rounded-full bg-secondary-lighter p-3 text-xl transition-colors hover:bg-primary"
                                        >
                                            <i class="bx bxl-instagram text-white"></i
                                        >
                                        </a>
                                    @endif
                                    @if($settings->linkedin)
                                        <a
                                            href="{{ $settings->linkedin }}"
                                            class="flex items-center rounded-full bg-secondary-lighter p-3 text-xl transition-colors hover:bg-primary">
                                            <i class="bx bxl-linkedin text-white"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="md:w-1/2 mt-3">
                        <div class="px-4">
                            <div class="aspect-w-16 aspect-h-11">
                                <img
                                    src="https://manager.samadhi-lyon.fr/samadhi-assets/images/yoga3.jpg"
                                    alt="chamanisme"
                                    class="object-cover"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-16 text-center md:mt-5 md:mb-20 lg:mb-24">
                <div class="mx-auto h-56 w-56 overflow-hidden rounded-full">
                    <div class="aspect-w-1 aspect-h-1">
                        <img
                            src="{{ asset('assets/img/fenet.jpg') }}"
                            alt="Valérie Fenet"
                            class="object-cover"
                        />
                    </div>
                </div>
                <h3
                    class="mx-auto mt-12 px-6 text-center font-butler text-2xl leading-tight text-secondary sm:px-16 sm:text-3xl md:text-4xl xl:text-5xl"
                >
                    Samadhi est l'état de complétude, celui que l'on atteint lorsque le physique, l'émotionnel et
                    l'énergétique sont en parfaite harmonie
                </h3>
                <p class="font-hkbold mt-8 text-lg text-secondary md:mt-12">
                    Valérie Fenet
                </p>
                <p class="mt-1 font-hk text-secondary md:text-lg">
                    Fondatrice
                </p>
            </div>

            <div
                class="mb-16 w-full bg-cover bg-center bg-no-repeat sm:mb-20 lg:mb-24"
                style="background-image: url(/assets/img/bg-mission.png)"
            >
                <div
                    class="mx-auto flex w-5/6 flex-col justify-between py-16 text-center sm:w-3/4 sm:text-left md:w-5/6 md:flex-row md:py-20"
                >
                    <div class="md:w-1/2">
                        <div class="px-4">
                            <h4 class="font-butler text-3xl font-medium text-white">
                                La semaine
                            </h4>
                            <p class="pt-6 font-hk text-base text-white md:pt-8">
                                Chaque jour, des cours de Hatha Yoga, Vinyasa, Viniyoga, Yin Yoga, Sophro-Yoga, Yoga
                                Prénatal, Yoga Ado, Méditation et Qi-gong vous sont proposés dans une atmosphère légère
                                et détendue.
                            </p>
                        </div>
                    </div>
                    <div class="pt-12 md:w-1/2 md:pt-0">
                        <div class="px-4">
                            <h4 class="font-butler text-3xl font-medium text-white">
                                Les week-end
                            </h4>
                            <p class="pt-6 font-hk text-base text-white md:pt-8">
                                Les week-ends sont rythmés par des ateliers en tous genres autour du bien-être, de la
                                santé au naturel, de la spiritualité et du développement personnel.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-16 text-center sm:mb-20 lg:mb-24">
                <div class="mx-auto w-full sm:w-3/4">
                    <h3
                        class="mx-auto text-center font-butler text-2xl text-secondary sm:text-3xl sm:leading-tight md:text-4.5xl lg:text-5xl"
                    >
                        Découvrir le lieu
                    </h3>
                    <p
                        class="mx-auto mt-8 mb-12 font-hk text-secondary sm:mt-10 md:text-lg lg:pb-5"
                    >
                        Un cocon chaleureux organisé autour d’un concept de recyclage des meubles à la déco!
                    </p>
                    <div class="aspect-w-16 aspect-h-8">
                        <img
                            src="https://manager.samadhi-lyon.fr/samadhi-assets/images/e63b432a-ca4b-420c-9b07-b9aab0e5f5aejpeg-x-large.webp"
                            alt="chamanisme"
                            class="object-cover"
                        />
                    </div>
                </div>
            </div>

            <x-frontend.about.team></x-frontend.about.team>
        </div>

        <x-login-module></x-login-module>

    </div>
@endsection('content')
