@extends('layouts.app')

@section('content')
<div class="bg-white py-24 sm:py-32">
  <div class="mx-auto max-w-4xl px-6 max-lg:text-center lg:max-w-7xl lg:px-8">
    <h1 class="text-5xl font-semibold tracking-tight text-balance text-secondary sm:text-6xl lg:text-pretty font-butler">
      @if($company === 'samadhi')
        Abonnements Samadhi
      @else
        Abonnements CP Pilates
      @endif
    </h1>
    <p class="mt-6 max-w-2xl text-lg font-medium text-pretty text-secondary-light max-lg:mx-auto sm:text-xl/8 font-hk">
      @if($company === 'samadhi')
        Yoga, Pilates et bien-être pour tous. Choisissez un abonnement abordable qui vous offre la flexibilité et la régularité pour votre pratique.
      @else
        Pilates spécialisé et rééducation. Un abonnement adapté à vos besoins spécifiques de remise en forme et de rééducation.
      @endif
    </p>
  </div>

  @if($subscriptionPlans->isEmpty())
    <div class="relative pt-16 sm:pt-24">
      <div class="mx-auto max-w-2xl px-6 lg:max-w-7xl lg:px-8">
        <div class="text-center">
          <div class="inline-flex items-center rounded-lg bg-grey-light px-4 py-2 text-sm font-medium text-secondary-light">
            Aucun plan d'abonnement {{ $company === 'samadhi' ? 'Samadhi' : 'CP Pilates' }} disponible pour le moment
          </div>
          <div class="mt-8">
            <a href="{{ route('home') }}" class="inline-block rounded-md bg-primary px-3.5 py-2 text-center text-sm/6 font-semibold text-white shadow-xs hover:bg-primary-light">
              Retour à l'accueil
            </a>
          </div>
        </div>
      </div>
    </div>
  @else
    <div class="relative pt-16 sm:pt-24">
      <div class="absolute inset-x-0 top-48 bottom-0 bg-[radial-gradient(circle_at_center_center,#f35627,#fb6d11,#2d1b15_70%)] lg:bg-[radial-gradient(circle_at_center_150%,#f35627,#fb6d11,#2d1b15_70%)]"></div>
      <div class="relative mx-auto max-w-2xl px-6 lg:max-w-7xl lg:px-8">

        <div class="grid grid-cols-1 gap-10 lg:grid-cols-{{ min(count($subscriptionPlans), 3) }}">
          @foreach($subscriptionPlans as $plan)
            <div style="border-radius: 13px;" class="-m-2 grid grid-cols-1 shadow-[inset_0_0_2px_1px_#ffffff4d] ring-1 ring-black/5 max-lg:mx-auto max-lg:w-full max-lg:max-w-md">
              <div class="grid grid-cols-1 rounded-4xl p-2 shadow-md shadow-black/5">
                <div class="rounded-3xl bg-white p-10 pb-9 shadow-2xl ring-1 ring-black/5">
                  <h3 class="text-sm font-semibold text-primary font-hk">
                    {{ $plan->title }}
                    <span class="sr-only">plan</span>
                  </h3>
                  @if($userSubscriptions->has($plan->id))
                    <div class="mt-2 inline-flex items-center rounded-full bg-v-green-light px-2.5 py-0.5 text-xs font-medium text-v-green font-hk">
                      <svg class="mr-1 h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                      </svg>
                      Souscrit
                    </div>
                  @endif
                  <p class="mt-2 text-sm/6 text-pretty text-secondary-light font-hk">
                    {{ $plan->description ?: 'Abonnement mensuel automatique' }}
                  </p>
                  <div class="mt-8 flex items-center gap-4">
                    <div class="text-5xl font-semibold text-secondary font-butler">
                      {{ number_format($plan->booklet->price_ttc, 0, ',', ' ') }}€
                    </div>
                    <div class="text-sm text-secondary-light font-hk">
                      <p>TTC</p>
                      <p>par mois</p>
                    </div>
                  </div>
                  <div class="mt-8">
                    @if($userSubscriptions->has($plan->id))
                      <div class="inline-block w-full rounded-md bg-grey-light px-3.5 py-2 text-center text-sm/6 font-semibold text-secondary-light font-hk">
                        Déjà souscrit
                      </div>
                    @elseif(!auth()->check())
                      <a href="{{ route('login') }}"
                         class="inline-block w-full rounded-md bg-primary px-3.5 py-2 text-center text-sm/6 font-semibold text-white shadow-xs hover:bg-primary-light focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary font-hk transition-all">
                        Se connecter pour s'abonner
                      </a>
                    @else
                      <form method="POST" action="{{ route('subscriptions.subscribe') }}">
                        @csrf
                        <input type="hidden" name="subscription_plan_id" value="{{ $plan->id }}">
                        <button type="submit"
                                class="inline-block w-full rounded-md bg-primary px-3.5 py-2 text-center text-sm/6 font-semibold text-white shadow-xs hover:bg-primary-light focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary font-hk transition-all">
                          S'abonner maintenant
                        </button>
                      </form>
                    @endif
                  </div>
                  <div class="mt-8">
                    <h4 class="text-sm/6 font-medium text-secondary font-hk">Votre abonnement inclut :</h4>
                    <ul class="mt-3 space-y-3">
                      <li class="group flex items-start gap-4 text-sm/6 text-secondary-light font-hk">
                        <span class="inline-flex h-6 items-center">
                          <svg class="size-4 fill-primary" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd" />
                          </svg>
                        </span>
                        {{ $plan->booklet->title }}
                      </li>
                      <li class="group flex items-start gap-4 text-sm/6 text-secondary-light font-hk">
                        <span class="inline-flex h-6 items-center">
                          <svg class="size-4 fill-primary" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd" />
                          </svg>
                        </span>
                        Validité {{ $plan->booklet->validity_numero }} {{ $plan->booklet->validity_period == 'months' ? 'mois' : 'années' }} par carnet
                      </li>
                      <li class="group flex items-start gap-4 text-sm/6 text-secondary-light font-hk">
                        <span class="inline-flex h-6 items-center">
                          <svg class="size-4 fill-primary" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd" />
                          </svg>
                        </span>
                        Facturation automatique mensuelle
                      </li>
                      <li class="group flex items-start gap-4 text-sm/6 text-secondary-light font-hk">
                        <span class="inline-flex h-6 items-center">
                          <svg class="size-4 fill-primary" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd" />
                          </svg>
                        </span>
                        Annulation possible à tout moment
                      </li>
                      <li class="group flex items-start gap-4 text-sm/6 text-secondary-light font-hk">
                        <span class="inline-flex h-6 items-center">
                          <svg class="size-4 fill-primary" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd" />
                          </svg>
                        </span>
                        Réservation en ligne 24/7
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <div class="mx-auto max-w-2xl px-6 pt-16 sm:pt-24 lg:max-w-7xl lg:px-8">
        <div class="rounded-2xl bg-white/10 p-8 backdrop-blur-sm">
          <div class="text-center text-white">
            <h3 class="text-2xl font-bold mb-4 font-butler">Comment ça fonctionne</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 text-sm font-hk">
              <div class="flex flex-col items-center">
                <div class="w-12 h-12 rounded-full bg-primary flex items-center justify-center mb-3">
                  <span class="text-xl font-bold font-butler">1</span>
                </div>
                <p>Choisissez votre abonnement</p>
              </div>
              <div class="flex flex-col items-center">
                <div class="w-12 h-12 rounded-full bg-primary flex items-center justify-center mb-3">
                  <span class="text-xl font-bold font-butler">2</span>
                </div>
                <p>Recevez votre premier carnet immédiatement</p>
              </div>
              <div class="flex flex-col items-center">
                <div class="w-12 h-12 rounded-full bg-primary flex items-center justify-center mb-3">
                  <span class="text-xl font-bold font-butler">3</span>
                </div>
                <p>Un nouveau carnet chaque mois automatiquement</p>
              </div>
              <div class="flex flex-col items-center">
                <div class="w-12 h-12 rounded-full bg-primary flex items-center justify-center mb-3">
                  <span class="text-xl font-bold font-butler">4</span>
                </div>
                <p>Annulez quand vous voulez</p>
              </div>
            </div>
          </div>
        </div>

        <div class="mt-16 text-center">
          <a href="{{ route('home') }}"
             class="inline-block rounded-md bg-white px-4 py-2 text-sm font-semibold text-secondary shadow-xs ring-1 ring-grey-dark ring-inset hover:bg-grey-light transition-all font-hk mr-4">
            ← Retour à l'accueil
          </a>
          <a href="{{ route('subscriptions.index') }}"
             class="inline-block rounded-md bg-white px-4 py-2 text-sm font-semibold text-secondary shadow-xs ring-1 ring-grey-dark ring-inset hover:bg-grey-light transition-all font-hk">
            Mes abonnements
          </a>
        </div>
      </div>
    </div>
  @endif
</div>
@endsection
