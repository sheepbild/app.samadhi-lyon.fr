@extends('layouts.app')

@section('content')
<div class="bg-white py-24 sm:py-32">
  <div class="mx-auto max-w-4xl px-6 max-lg:text-center lg:max-w-7xl lg:px-8">
    <h1 class="text-5xl font-semibold tracking-tight text-balance text-secondary sm:text-6xl lg:text-pretty font-butler">
      Abonnements qui s'adaptent à vos besoins
    </h1>
    <p class="mt-6 max-w-2xl text-lg font-medium text-pretty text-secondary-light max-lg:mx-auto sm:text-xl/8 font-hk">
      Choisissez un abonnement abordable qui vous offre la flexibilité et la régularité pour votre pratique du yoga et du pilates.
    </p>
  </div>

  <div class="relative pt-16 sm:pt-24">
    <div class="absolute inset-x-0 top-48 bottom-0 bg-[radial-gradient(circle_at_center_center,#f35627,#fb6d11,#2d1b15_70%)] lg:bg-[radial-gradient(circle_at_center_150%,#f35627,#fb6d11,#2d1b15_70%)]"></div>
    <div class="relative mx-auto max-w-2xl px-6 lg:max-w-7xl lg:px-8">

      <div class="grid grid-cols-1 gap-10 lg:grid-cols-2">
        <!-- Samadhi Card -->
        <div class="-m-2 grid grid-cols-1 rounded-4xl shadow-[inset_0_0_2px_1px_#ffffff4d] ring-1 ring-black/5 max-lg:mx-auto max-lg:w-full max-lg:max-w-md">
          <div class="grid grid-cols-1 rounded-4xl p-2 shadow-md shadow-black/5">
            <div class="rounded-3xl bg-white p-10 pb-9 shadow-2xl ring-1 ring-black/5 text-center">
              <h3 class="text-2xl font-bold text-secondary font-butler mb-4">
                Samadhi
              </h3>
              <p class="text-lg text-secondary-light font-hk mb-8">
                Yoga, Pilates et bien-être pour tous
              </p>
              <div class="space-y-4 text-sm text-secondary-light font-hk mb-8">
                <div class="flex items-center justify-center gap-2">
                  <svg class="size-4 fill-primary" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd" />
                  </svg>
                  <span>Cours de yoga et pilates variés</span>
                </div>
                <div class="flex items-center justify-center gap-2">
                  <svg class="size-4 fill-primary" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd" />
                  </svg>
                  <span>Abonnements flexibles</span>
                </div>
                <div class="flex items-center justify-center gap-2">
                  <svg class="size-4 fill-primary" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd" />
                  </svg>
                  <span>Tous niveaux acceptés</span>
                </div>
              </div>
              <a href="{{ route('subscriptions.company', 'samadhi') }}"
                 class="inline-block w-full rounded-md bg-primary px-3.5 py-2 text-center text-sm/6 font-semibold text-white shadow-xs hover:bg-primary-light focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary font-hk transition-all">
                Voir les abonnements Samadhi
              </a>
            </div>
          </div>
        </div>

        <!-- CP Pilates Card -->
        <div class="-m-2 grid grid-cols-1 rounded-4xl shadow-[inset_0_0_2px_1px_#ffffff4d] ring-1 ring-black/5 max-lg:mx-auto max-lg:w-full max-lg:max-w-md">
          <div class="grid grid-cols-1 rounded-4xl p-2 shadow-md shadow-black/5">
            <div class="rounded-3xl bg-white p-10 pb-9 shadow-2xl ring-1 ring-black/5 text-center">
              <h3 class="text-2xl font-bold text-secondary font-butler mb-4">
                CP Pilates
              </h3>
              <p class="text-lg text-secondary-light font-hk mb-8">
                Pilates spécialisé et rééducation
              </p>
              <div class="space-y-4 text-sm text-secondary-light font-hk mb-8">
                <div class="flex items-center justify-center gap-2">
                  <svg class="size-4 fill-primary" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd" />
                  </svg>
                  <span>Pilates spécialisé</span>
                </div>
                <div class="flex items-center justify-center gap-2">
                  <svg class="size-4 fill-primary" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd" />
                  </svg>
                  <span>Rééducation et réhabilitation</span>
                </div>
                <div class="flex items-center justify-center gap-2">
                  <svg class="size-4 fill-primary" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd" />
                  </svg>
                  <span>Approche thérapeutique</span>
                </div>
              </div>
              <a href="{{ route('subscriptions.company', 'cp-pilates') }}"
                 class="inline-block w-full rounded-md bg-primary px-3.5 py-2 text-center text-sm/6 font-semibold text-white shadow-xs hover:bg-primary-light focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary font-hk transition-all">
                Voir les abonnements CP Pilates
              </a>
            </div>
          </div>
        </div>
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
              <p>Choisissez votre compagnie</p>
            </div>
            <div class="flex flex-col items-center">
              <div class="w-12 h-12 rounded-full bg-primary flex items-center justify-center mb-3">
                <span class="text-xl font-bold font-butler">2</span>
              </div>
              <p>Sélectionnez votre abonnement</p>
            </div>
            <div class="flex flex-col items-center">
              <div class="w-12 h-12 rounded-full bg-primary flex items-center justify-center mb-3">
                <span class="text-xl font-bold font-butler">3</span>
              </div>
              <p>Recevez vos carnets chaque mois</p>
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
        <a href="{{ route('subscriptions.index') }}"
           class="inline-block rounded-md bg-white px-4 py-2 text-sm font-semibold text-secondary shadow-xs ring-1 ring-grey-dark ring-inset hover:bg-grey-light transition-all font-hk">
          ← Retour à mes abonnements
        </a>
      </div>
    </div>
  </div>
</div>
@endsection
