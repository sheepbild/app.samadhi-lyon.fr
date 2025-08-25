@extends('layouts.app')

@section('title', __('All Yoga & Pilate Classes'))

@section('content')
    <div><!-- unibeautify:enable -->
        <div class="container pb-12 sm:pb-16">
            <div class="relative flex">
                <div
                    class="h-56 w-full bg-cover bg-center bg-no-repeat lg:h-68"
                    style="background-image:url({{ optional(\App\Models\Banner::where('model', 'yoga')->first())->image }}); background-size:cover; background-position:87% 87%"
                ></div>
                <div
                    class="absolute top-0 left-0 h-56 w-full bg-cover bg-no-repeat lg:h-68"
                >
                    <div class="py-20 px-6 sm:px-12 lg:px-20">
                        <h1
                            class="font-butler text-2xl text-white sm:text-3xl md:text-4.5xl lg:text-5xl"
                        >
                            {{ __('Cours de yoga & pilates') }}
                        </h1>
                        <div class="flex pt-2">
                            <a
                                href="{{ route('home') }}"
                                class="font-hk text-base text-white transition-colors hover:text-primary"
                            >
                                {{ __('Home') }}
                            </a>
                            <span class="px-2 font-hk text-base text-white">•</span>
                            <span class="font-hk text-base text-white">{{ __('Cours de yoga & pilates') }}</span>
                        </div>
                    </div>
                </div>
            </div>
            {{--<div class="flex flex-col justify-between py-10 sm:flex-row">
                <div class="flex items-center justify-start">
                    <i class="bx bxs-filter-alt text-xl text-primary"></i>
                    <p class="block px-2 font-hk leading-none text-secondary md:text-lg">
                        {{ __('Filter') }}
                    </p>
                    <div class="flex items-center rounded border border-grey-darker p-2">
                        <a href="/collection-list"
                        ><i
                                class="bx bx-menu block text-xl leading-none text-grey-darker transition-colors hover:text-secondary-light"
                            ></i
                            ></a>
                        <div class="mx-2 h-4 w-px bg-grey-darker"></div>
                        <a href="/collection-grid"
                        ><i
                                class="bx bxs-grid block text-xl leading-none text-grey-darker transition-colors hover:text-secondary-light"
                            ></i
                            ></a>
                    </div>
                </div>
                <div class="mt-6 flex w-80 items-center justify-start sm:mt-0 sm:justify-end">
    <span class="mr-2 -mt-2 inline-block font-hk text-secondary md:text-lg"
    >{{ __('Sort by:') }}</span
    >
                    <select class="form-select w-2/3">
                        <option value="0">{{ __('Best Match') }}</option>
                        <option value="1">{{ __('Senority : Old - New') }}</option>
                        <option value="2">{{ __('Price: High - Low') }}</option>
                    </select>
                </div>
            </div>--}}

            <div class="text-left py-5">
                <h1
                    class="font-hk text-xl font-medium text-secondary md:text-2xl"
                >
                    Notre planning
                </h1>
                <p class="pt-2 font-hk text-secondary">
                    Nos cours de yoga
                </p>
            </div>
            <div class="w-full mx-auto" id="cal_div">
                <x-calendar discipline_type="yoga" company="samadhi"/>
            </div>
            <div class="md:flex space-x-4">
                <div class="text-left w-full md:w-1/2 pt-5">
                    <h1
                        class="font-hk text-xl font-medium text-secondary sm:text-left md:text-2xl"
                    >
                    Nos différents cours
                    </h1>
                    <p class="pt-2 font-hk text-secondary">
                        Cliquez pour en savoir plus
                    </p>
                    <ul role="list" class="divide-y divide-gray-100 mt-6 rounded border border-grey-darker">
                        @foreach($yogas as $object)
                            <a
                                class="bg-white hover:bg-grey-light"
                                href="
                                    @if(str_contains(url()->current(), 'yoga'))
                                        {{ route('yoga_classes.show', ['yoga_class' => $object]) }}
                                    @elseif(str_contains(url()->current(), 'therapie'))
                                        {{ route('therapies.show', ['therapie' => $object]) }}
                                    @elseif(str_contains(url()->current(), 'training'))
                                        {{ route('trainings.show',  ['training' => $object]) }}
                                    @elseif(str_contains(url()->current(), 'workshop'))
                                        {{  route('workshops.show',  ['workshop' => $object]) }}
                                    @endif
                                "
                            >
                                <li class="flex gap-x-4 py-5 px-4">
                                <img class="h-12 w-12 flex-none rounded-full bg-gray-50"
                                     @if($object->image)
                                         src="{{ env('MANAGER_URL') .'/storage/'. $object->image }}"
                                     @else
                                         src="/assets/img/banner-8.webp"
                                     @endif alt=""
                                >
                                <div class="flex-auto">
                                  <div class="flex items-baseline justify-between gap-x-4">
                                    <p class="text-sm font-semibold leading-6 text-gray-900">{{ $object->title }}</p>
                                    <p class="flex-none text-xs text-gray-600">
                                      {{ __('With:') }} {{ $object->prof->first_name }}
                                    </p>
                                  </div>
                                  <p class="mt-1 line-clamp-2 text-sm leading-6 text-gray-600">
                                    {{ strip_tags($object->short_description) }}
                                  </p>
                                </div>
                            </li>
                            </a>
                        @endforeach
                    </ul>
                </div>
                <div class="text-left w-full md:w-1/2 pt-5" id="booklet_anchor">
                    <h1 class="font-hk text-xl font-medium text-secondary sm:text-left md:text-2xl">
                        Nos offres
                    </h1>
                    <p class="pt-2 font-hk text-secondary">
                        Choisissez entre abonnement mensuel ou carnets à l'unité
                    </p>
                    
                    <!-- Tabs -->
                    <div class="mt-6" x-data="{ activeTab: 'abonnements' }">
                        <div class="border-b border-gray-200">
                            <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                                <button 
                                    @click="activeTab = 'abonnements'"
                                    :class="activeTab === 'abonnements' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700'"
                                    class="whitespace-nowrap border-b-2 py-2 px-1 text-base font-bold font-hk transition-all">
                                    Abonnements
                                </button>
                                <button 
                                    @click="activeTab = 'carnets'"
                                    :class="activeTab === 'carnets' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700'"
                                    class="whitespace-nowrap border-b-2 py-2 px-1 text-base font-bold font-hk transition-all">
                                    Carnets à l'unité
                                </button>
                            </nav>
                        </div>
                        
                        <!-- Abonnements Tab -->
                        <div x-show="activeTab === 'abonnements'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                            <div class="mt-6">
                                <h3 class="text-lg font-medium text-secondary font-hk mb-2">Abonnements Samadhi</h3>
                                <p class="text-sm text-secondary-light font-hk mb-4">Yoga, Pilates et bien-être pour tous. Choisissez un abonnement abordable qui vous offre la flexibilité et la régularité.</p>
                                
                                @if($subscriptionPlans->isEmpty())
                                    <div class="text-center py-8">
                                        <div class="inline-flex items-center rounded-lg bg-grey-light px-4 py-2 text-sm font-medium text-secondary-light font-hk">
                                            Aucun plan d'abonnement Samadhi disponible pour le moment
                                        </div>
                                    </div>
                                @else
                                    <div class="grid grid-cols-1 gap-6">
                                        @foreach($subscriptionPlans as $plan)
                                            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                                                <h4 class="text-sm font-semibold text-primary font-hk">{{ $plan->title }}</h4>
                                                @if($userSubscriptions->has($plan->id))
                                                    <div class="mt-2 inline-flex items-center rounded-full bg-v-green-light px-2.5 py-0.5 text-xs font-medium text-v-green font-hk">
                                                        <svg class="mr-1 h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                        </svg>
                                                        Souscrit
                                                    </div>
                                                @endif
                                                <p class="mt-2 text-sm text-secondary-light font-hk">
                                                    {{ $plan->description ?: 'Abonnement mensuel automatique' }}
                                                </p>
                                                <div class="mt-4 flex items-center gap-4">
                                                    <div class="text-2xl font-semibold text-secondary font-butler">
                                                        {{ number_format($plan->booklet->price_ttc, 0, ',', ' ') }}€
                                                    </div>
                                                    <div class="text-sm text-secondary-light font-hk">
                                                        <p>TTC par mois</p>
                                                    </div>
                                                </div>
                                                <div class="mt-4">
                                                    @if($userSubscriptions->has($plan->id))
                                                        <div class="w-full rounded-md bg-grey-light px-3.5 py-2 text-sm font-semibold text-secondary-light text-center font-hk">
                                                            Déjà souscrit
                                                        </div>
                                                    @elseif(!auth()->check())
                                                        <a href="{{ route('login') }}" class="block w-full rounded-md bg-primary px-3.5 py-2 text-sm font-semibold text-white text-center shadow-sm hover:bg-primary-light transition-all font-hk">
                                                            Se connecter pour s'abonner
                                                        </a>
                                                    @else
                                                        <form method="POST" action="{{ route('subscriptions.subscribe') }}">
                                                            @csrf
                                                            <input type="hidden" name="subscription_plan_id" value="{{ $plan->id }}">
                                                            <button type="submit" class="w-full rounded-md bg-primary px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-light transition-all font-hk">
                                                                S'abonner maintenant
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                                <div class="mt-4">
                                                    <h5 class="text-sm font-medium text-secondary font-hk">Inclus :</h5>
                                                    <ul class="mt-2 space-y-2 text-sm text-secondary-light font-hk">
                                                        <li class="flex items-center gap-2">
                                                            <svg class="size-4 fill-primary" viewBox="0 0 16 16" fill="currentColor">
                                                                <path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd" />
                                                            </svg>
                                                            Facturation mensuelle automatique
                                                        </li>
                                                        <li class="flex items-center gap-2">
                                                            <svg class="size-4 fill-primary" viewBox="0 0 16 16" fill="currentColor">
                                                                <path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd" />
                                                            </svg>
                                                            Renouvellement du carnet à date d'achat
                                                        </li>
                                                        <li class="flex items-center gap-2">
                                                            <svg class="size-4 fill-primary" viewBox="0 0 16 16" fill="currentColor">
                                                                <path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd" />
                                                            </svg>
                                                            Annulation possible à tout moment
                                                        </li>
                                                        <li class="flex items-center gap-2">
                                                            <svg class="size-4 fill-primary" viewBox="0 0 16 16" fill="currentColor">
                                                                <path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd" />
                                                            </svg>
                                                            Un mois entamé est un mois payé
                                                        </li>
                                                        <li class="flex items-center gap-2">
                                                            <svg class="size-4 fill-primary" viewBox="0 0 16 16" fill="currentColor">
                                                                <path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd" />
                                                            </svg>
                                                            Les séances sont valables 60 jours à compter de la date d'achat
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Carnets à l'unité Tab -->
                        <div x-show="activeTab === 'carnets'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                            <div class="mt-6">
                                <h3 class="text-lg font-medium text-secondary font-hk mb-2">Carnets à l'unité</h3>
                                <p class="text-sm text-secondary-light font-hk mb-4">Sélectionnez un ou plusieurs carnets d'offre</p>
                                <x-dashboard.payment-form :mode="0" :booklet_active="$booklet_active"/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
