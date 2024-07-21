<div class="mb-16 text-center sm:mb-20 lg:mb-24">
    <h3
        class="text-center font-butler text-2xl leading-tight text-secondary sm:text-3xl md:text-4.5xl lg:text-5xl"
    >
        Nos thérapeutes
    </h3>
    <p class="pt-3 pb-12 font-hk text-secondary sm:pt-5 sm:pb-16 md:text-lg">
        Notre équipe de thérapeutes sont présents pour vous accompagner sur le chemin de l'équilibre et du développement personnel.
    </p>
    <div class="flex flex-wrap justify-between sm:-mx-5 lg:-mx-3 xl:-mx-4">
        @foreach(\App\Models\Therapie::whereNull('desactivated_at')->get()->pluck('prof_id')->unique()->shuffle() as $user)
            @if($user = \App\Models\User::find($user))
                <div
                    class="mb-3 group relative mx-auto w-5/6 pb-10 sm:mx-0 sm:w-1/2 sm:px-5 lg:w-1/4 lg:px-3 lg:pb-0 xl:px-4"
                >
                    <div
                        class="relative h-80 rounded bg-cover bg-center bg-no-repeat md:h-88 lg:h-68"
                        style="background-image:url({{ $user->avatar_url ? env('MANAGER_URL') .'/storage/' .$user->avatar_url : '/assets/img/banner-8.webp' }})"
                    >
                        <div
                            class="bg-gradient-t-team group absolute inset-x-0 bottom-0 z-30 flex items-center justify-center bg-opacity-75 py-12 opacity-0 transition-opacity group-hover:opacity-100"
                        >
                            <a
                                href="{{ route('professionnels.show', $user->id) }}"
                                class="mr-3 flex h-12 w-12 items-center justify-center rounded-full bg-white text-xl text-v-blue-dark transition-colors hover:text-primary"
                            >
                                <img
                                    src="/assets/img/icons/hero-eye-o.svg"
                                    class="h-5 w-5"
                                    alt="icon cart"
                                />
                            </a>
                            @if($user->instagram_link)
                            <a
                                href="https://{{ $user->instagram_link }}"
                                class="mr-3 flex h-12 w-12 items-center justify-center rounded-full bg-white text-xl text-v-blue-dark transition-colors hover:text-primary"
                            >
                                <i class="bx bxl-instagram"></i>
                            </a>
                            @endif
                            @if($user->linkedin_link)
                                <a
                                    href="https://{{ $user->linkedin_link }}"
                                class="mr-3 flex h-12 w-12 items-center justify-center rounded-full bg-white text-xl text-v-blue-dark transition-colors hover:text-primary"
                            >
                                <i class="bx bxl-linkedin"></i>
                            </a>
                            @endif
                            @if($user->facebook_link)
                            <a
                                href="https://{{ $user->facebook_link }}"
                                class="flex h-12 w-12 items-center justify-center rounded-full bg-white text-xl text-v-blue-dark transition-colors hover:text-primary"
                            >
                                <i class="bx bxl-facebook-square"></i>
                            </a>
                            @endif
                        </div>
                    </div>
                    <div class="mt-6">
                        <h4
                            class="font-hk text-xl font-medium text-secondary transition-colors group-hover:text-primary md:text-2xl"
                        >
                            {{ $user->name }}
                        </h4>
                        <p class="mt-1 font-hk text-base text-secondary">
                            @if($user->yogas->count() && $user->therapies->count())
                                Professeur de yoga et thérapeute
                            @elseif($user->yogas->count())
                                Professeur de yoga
                            @elseif($user->therapies->count())
                                Thérapeute
                            @else
                                Intervenant
                            @endif
                        </p>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
</div>
<div class="mb-16 text-center sm:mb-20 lg:mb-24">
    <h3
        class="text-center font-butler text-2xl leading-tight text-secondary sm:text-3xl md:text-4.5xl lg:text-5xl"
    >
        Nos professeurs de yoga
    </h3>
    <p class="pt-3 pb-12 font-hk text-secondary sm:pt-5 sm:pb-16 md:text-lg">
        Notre équipe de professeurs et thérapeutes sont présents pour vous accompagner sur le chemin de l'équilibre et du développement personnel.
    </p>
    <div class="flex flex-wrap justify-between sm:-mx-5 lg:-mx-3 xl:-mx-4">
        @foreach(\App\Models\Yoga::whereNull('desactivated_at')->get()->pluck('prof_id')->unique()->shuffle() as $user)
            @if($user = \App\Models\User::find($user))
                <div
                    class="mb-3 group relative mx-auto w-5/6 pb-10 sm:mx-0 sm:w-1/2 sm:px-5 lg:w-1/4 lg:px-3 lg:pb-0 xl:px-4"
                >
                    <div
                        class="relative h-80 rounded bg-cover bg-center bg-no-repeat md:h-88 lg:h-68"
                        style="background-image:url({{ $user->avatar_url ? env('MANAGER_URL') .'/storage/' .$user->avatar_url : '/assets/img/banner-8.webp' }})"
                    >
                        <div
                            class="bg-gradient-t-team group absolute inset-x-0 bottom-0 z-30 flex items-center justify-center bg-opacity-75 py-12 opacity-0 transition-opacity group-hover:opacity-100"
                        >
                            @if($user->instagram_link)
                                <a
                                    href="https://{{ $user->instagram_link }}"
                                    class="mr-3 flex h-12 w-12 items-center justify-center rounded-full bg-white text-xl text-v-blue-dark transition-colors hover:text-primary"
                                >
                                    <i class="bx bxl-instagram"></i>
                                </a>
                            @endif
                            @if($user->linkedin_link)
                                <a
                                    href="https://{{ $user->linkedin_link }}"
                                    class="mr-3 flex h-12 w-12 items-center justify-center rounded-full bg-white text-xl text-v-blue-dark transition-colors hover:text-primary"
                                >
                                    <i class="bx bxl-linkedin"></i>
                                </a>
                            @endif
                            @if($user->facebook_link)
                                <a
                                    href="https://{{ $user->facebook_link }}"
                                    class="flex h-12 w-12 items-center justify-center rounded-full bg-white text-xl text-v-blue-dark transition-colors hover:text-primary"
                                >
                                    <i class="bx bxl-facebook-square"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="mt-6">
                        <h4
                            class="font-hk text-xl font-medium text-secondary transition-colors group-hover:text-primary md:text-2xl"
                        >
                            {{ $user->name }}
                        </h4>
                        <p class="mt-1 font-hk text-base text-secondary">
                            @if($user->yogas->count() && $user->therapies->count())
                                Professeur de yoga et thérapeute
                            @elseif($user->yogas->count())
                                Professeur de yoga
                            @elseif($user->therapies->count())
                                Thérapeute
                            @else
                                Intervenant
                            @endif
                        </p>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
</div>
