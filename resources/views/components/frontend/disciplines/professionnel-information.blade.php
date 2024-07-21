@props(['prof'])
    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-x-8 gap-y-20 px-6 lg:px-8 xl:grid-cols-5 px-0">
        <div class="max-w-2xl xl:col-span-2">
            <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">{{ __('Professionnel Information') }}</h2>
        </div>
        <ul role="list" class="-mt-12 space-y-12 divide-y divide-gray-200 xl:col-span-3">
            <li class="flex flex-col gap-10 pt-12 sm:flex-row">
                <img
                    class="aspect-[4/5] w-52 flex-none rounded-2xl object-cover mx-auto"
                    @if($prof->avatar_url)
                        src="{{ env('MANAGER_URL') .'/storage/'. $prof->avatar_url }}"
                    @else
                        src="/assets/img/banner-8.webp"
                    @endif
                    alt="">
                <div class="max-w-xl flex-auto">
                    <h3 class="text-lg font-semibold leading-8 tracking-tight text-primary">
                        <a href="{{ route('professionnels.show', $prof->id) }}">{{ $prof->name }}</a>
                    </h3>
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
                    </ul>
                    <div class="flex">
                        @if($prof->instagram_link)
                            <a
                                href="https://{{ $prof->instagram_link }}"
                                target="_blank"
                                class="mr-3 flex h-12 w-12 items-center justify-center rounded-full bg-white text-xl text-v-blue-dark transition-colors hover:text-primary"
                            >
                                <i class="bx bxl-instagram"></i>
                            </a>
                        @endif
                        @if($prof->linkedin_link)
                            <a
                                href="https://{{ $prof->linkedin_link }}"
                                target="_blank"
                                class="mr-3 flex h-12 w-12 items-center justify-center rounded-full bg-white text-xl text-v-blue-dark transition-colors hover:text-primary"
                            >
                                <i class="bx bxl-linkedin"></i>
                            </a>
                        @endif
                        @if($prof->facebook_link)
                            <a
                                href="https://{{ $prof->facebook_link }}"
                                target="_blank"
                                class="flex h-12 w-12 items-center justify-center rounded-full bg-white text-xl text-v-blue-dark transition-colors hover:text-primary"
                            >
                                <i class="bx bxl-facebook-square"></i>
                            </a>
                        @endif
                    </div>
                    <p class="mt-6 text-base leading-7 text-gray-600">
                        @if($prof->description)
                            {!! $prof->description !!}
                        @endif
                    </p>
                </div>
            </li>

            <!-- More people... -->
        </ul>
    </div>
