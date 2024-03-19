@props(['prof'])
    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-x-8 gap-y-20 px-6 lg:px-8 xl:grid-cols-5">
        <div class="max-w-2xl xl:col-span-2">
            <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Professionnel Information</h2>
        </div>
        <ul role="list" class="-mt-12 space-y-12 divide-y divide-gray-200 xl:col-span-3">
            <li class="flex flex-col gap-10 pt-12 sm:flex-row">
                <img
                    class="aspect-[4/5] w-52 flex-none rounded-2xl object-cover"
                    @if($prof->avatar_url)
                        src="https://manager.samadhi-lyon.fr/storage/{{ $prof->avatar_url }}"
                    @else
                        src="/assets/img/banner-8.jpg"
                    @endif
                    alt="">
                <div class="max-w-xl flex-auto">
                    <h3 class="text-lg font-semibold leading-8 tracking-tight text-primary">{{ $prof->name }}</h3>
                    <p class="text-base leading-7 text-gray-600">Instructeur / Praticien</p>
                    <ul class="align-self-center mb-2">
                        @if($prof->tel)
                            <li>
                                <a href="tel:+33{{ $prof->tel }}">
                                    <span class="text-primary">
                                        +33 {{ $prof->tel }}
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if($prof->email)
                            <li>
                                <a href="mailto:{{ $prof->email }}" target="blank">
                                    <span class="text-primary">
                                        {{ $prof->email }}
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if($prof->website)
                            <li>
                                <a href="https://{{ $prof->website }}" target="blank">
                                    <span class="text-primary">
                                        {{ $prof->website }}
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if($prof->instagram)
                            <li><a href="https://www.instagram.com/{{ $prof->instagram }}" target="blank"><span>{{ $prof->instagram }}</span></a></li>
                        @endif
                    </ul>
                    <p class="mt-6 text-base leading-7 text-gray-600">
                        @if($prof->description)
                            {!! $prof->description !!}
                        @else
                            Je m'engage à devenir professeur de yoga pour partager les bienfaits transformateurs de cette pratique avec les autres. Enseigner
                            le yoga me permettra d'aider les gens à trouver l'harmonie entre leur corps, leur esprit et leur souffle, favorisant ainsi leur
                            bien-être global.
                        @endif
                    </p>
                </div>
            </li>

            <!-- More people... -->
        </ul>
    </div>

{{--<div class="flex items-baseline">--}}
{{--    <div class="mr-10">--}}
{{--        <img--}}
{{--            style="border-radius:100%; width:120px; height:120px;"--}}
{{--            src="https://manager.samadhi-lyon.fr/storage{{ asset($prof->image) }}"--}}
{{--            alt="{{ $prof->name }}"--}}
{{--            class="img-fluid mb-4 mr-3"--}}
{{--        >--}}
{{--        <div>--}}
{{--            <h3 class="mr-3">{{ $prof->name }}</h3>--}}
{{--            <ul class="align-self-center mb-2">--}}
{{--                @if($prof->tel)--}}
{{--                    <li><a href="tel:+33{{ $prof->tel }}"><span>+33 {{ $prof->tel }}</span></a></li>--}}
{{--                @endif--}}
{{--                @if($prof->email)--}}
{{--                    <li><a href="mailto:{{ $prof->email }}" target="blank"><span>{{ $prof->email }}</span></a></li>--}}
{{--                @endif--}}
{{--                @if($prof->website)--}}
{{--                    <li><a href="https://{{ $prof->website }}" target="blank"><span>{{ $prof->website }}</span></a></li>--}}
{{--                @endif--}}
{{--                @if($prof->instagram)--}}
{{--                    <li><a href="https://www.instagram.com/{{ $prof->instagram }}" target="blank"><span>{{ $prof->instagram }}</span></a></li>--}}
{{--                @endif--}}
{{--            </ul>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--    <div class="desc align-self-md-center">--}}
{{--        <p style="text-align:justify;">--}}
{{--            @if($prof->description)--}}
{{--                {!! $prof->description !!}--}}
{{--            @else--}}
{{--                Je m'engage à devenir professeur de yoga pour partager les bienfaits transformateurs de cette pratique avec les autres.--}}
{{--                Enseigner le yoga me permettra d'aider les gens à trouver l'harmonie entre leur corps, leur esprit et leur souffle,--}}
{{--                favorisant ainsi leur bien-être global.--}}
{{--            @endif--}}
{{--        </p>--}}
{{--    </div>--}}
{{--</div>--}}
