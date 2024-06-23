<div class="bg-cover bg-center bg-no-repeat"
     style="background-image: url(/assets/img/bg-footer.png)">
    <div class="container py-16 sm:py-20 md:py-24">
        <div
            class="mx-auto flex w-5/6 flex-col items-center justify-between lg:flex-row"
        >
            <div class="text-center lg:text-left">
                <h4 class="pb-8 font-hk text-xl font-bold text-white">Contact</h4>
                <ul class="list-reset">

                    <li class="block pb-2">
                        <a
                            href="mailto:contact@samadhi-lyon.fr"
                            class="font-hk text-base tracking-wide text-white transition-colors hover:text-primary"
                        >
                            contact@samadhi-lyon.fr
                        </a>
                    </li>
                    <li class="block pb-2">
                        <a
                            href="tel:+33{{ \App\Models\Setting::first()->tel_princ }}"
                            class="font-hk text-base tracking-wide text-white transition-colors hover:text-primary"
                        >{{ \App\Models\Setting::first()->tel_princ }}</a
                        >
                    </li>
                    <li class="block pb-2">
                        <a
                            href="tel:+33{{ \App\Models\Setting::first()->tel_sec }}"
                            class="font-hk text-base tracking-wide text-white transition-colors hover:text-primary"
                        >{{ \App\Models\Setting::first()->tel_sec }}</a
                        >
                    </li>
                    <li class="block pb-2">
                        <a
                            href="#"
                            class="font-hk text-base tracking-wide text-white transition-colors hover:text-primary"
                        >Samadhi Lyon</a
                        >
                    </li>

                </ul>
            </div>
            <div class="py-16 text-center lg:py-0">
                <a
                    href="/"
                    class="font-butler text-4xl uppercase tracking-wider text-white"
                >Samadhi</a
                >
                <div class="flex items-center justify-center pt-5">
                    @if(\App\Models\Setting::first()->facebook)
                        <a href="{{ \App\Models\Setting::first()->facebook }}" target="_blank" class="group">
                            <div
                                class="mr-5 flex items-center rounded-full bg-white px-2 py-2 transition-colors group-hover:bg-primary"
                            >
                                <i
                                    class="bx bxl-facebook text-secondary transition-colors group-hover:text-white"
                                ></i>
                            </div>
                        </a>
                    @endif

                    @if(\App\Models\Setting::first()->instagram)
                        <a href="{{ \App\Models\Setting::first()->instagram }}" class="group">
                            <div
                                class="mr-5 flex items-center rounded-full bg-white px-2 py-2 transition-colors group-hover:bg-primary"
                            >
                                <i
                                    class="bx bxl-instagram text-secondary transition-colors group-hover:text-white"
                                ></i>
                            </div>
                        </a>
                    @endif

                    @if(\App\Models\Setting::first()->linkedin)
                        <a href="{{ \App\Models\Setting::first()->linkedin }}" target="_blank" class="group">
                            <div
                                class="mr-5 flex items-center rounded-full bg-white px-2 py-2 transition-colors group-hover:bg-primary"
                            >
                                <i
                                    class="bx bxl-linkedin text-secondary transition-colors group-hover:text-white"
                                ></i>
                            </div>
                        </a>
                    @endif

                    {{--<a href="https://www.google.com" class="group">
                        <div
                            class="mr-5 flex items-center rounded-full bg-white px-2 py-2 transition-colors group-hover:bg-primary"
                        >
                            <i
                                class="bx bxl-pinterest text-secondary transition-colors group-hover:text-white"
                            ></i>
                        </div>
                    </a>--}}

                </div>
            </div>
            <div class="text-center lg:text-left">
                <h4 class="pb-8 font-hk text-xl font-bold text-white">
                    {{ __('Adresse') }}
                </h4>
                <ul class="list-reset">

                    <li class="block pb-2">
                        <span
                            class="font-hk text-base tracking-wide text-white transition-colors hover:text-primary"
                        >
                            {{ \App\Models\Setting::first()->address }}
                        </span>
                    </li>

                    <li class="block pb-2">
                        <span
                            class="font-hk text-base tracking-wide text-white transition-colors hover:text-primary"
                        >
                            {{ \App\Models\Setting::first()->city }}
                        </span>
                    </li>

                    <li class="block pb-2">
                        <span
                            class="font-hk text-base tracking-wide text-white transition-colors hover:text-primary"
                        >
                            {{ \App\Models\Setting::first()->postcode }}
                        </span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
