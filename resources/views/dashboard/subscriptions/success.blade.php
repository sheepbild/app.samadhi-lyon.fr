@extends('layouts.app')

@section('content')
<main class="bg-white px-4 pt-16 pb-24 sm:px-6 sm:pt-24 lg:px-8 lg:py-32">
  <div class="mx-auto max-w-3xl">
    <div class="max-w-xl">
      <h1 class="text-base font-medium text-azur-600">Félicitations !</h1>
      <p class="mt-2 text-4xl font-bold tracking-tight">Abonnement créé avec succès !</p>
      <p class="mt-2 text-base text-stone-500">Votre abonnement {{ $subscription->title }} est maintenant actif.</p>

      <dl class="mt-12 text-sm font-medium">
        <dt class="text-cutty-sark-900">Prochain paiement</dt>
        <dd class="mt-2 text-azur-600">{{ $subscription->next_billing_date->format('d/m/Y') }}</dd>
      </dl>
    </div>

    <section aria-labelledby="subscription-heading" class="mt-10 border-t border-stone-200">
      <h2 id="subscription-heading" class="sr-only">Votre abonnement</h2>

      <h3 class="sr-only">Détails</h3>
      <div class="flex space-x-6 border-b border-stone-200 py-10">
        <div class="flex size-20 flex-none items-center justify-center rounded-lg bg-azur-100 sm:size-40">
          <svg class="size-8 text-azur-600 sm:size-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
        </div>
        <div class="flex flex-auto flex-col">
          <div>
            <h4 class="font-medium text-cutty-sark-900">
              {{ $subscription->title }}
            </h4>
            <p class="mt-2 text-sm text-stone-600">{{ $subscription->booklet->title }}</p>
          </div>
          <div class="mt-6 flex flex-1 items-end">
            <dl class="flex divide-x divide-stone-200 text-sm">
              <div class="flex pr-4 sm:pr-6">
                <dt class="font-medium text-cutty-sark-900">Type</dt>
                <dd class="ml-2 text-stone-700">Abonnement mensuel</dd>
              </div>
              <div class="flex pl-4 sm:pl-6">
                <dt class="font-medium text-cutty-sark-900">Prix</dt>
                <dd class="ml-2 text-stone-700">{{ number_format($subscription->subscriptionPlan->booklet->price_ttc, 2) }}€/mois</dd>
              </div>
            </dl>
          </div>
        </div>
      </div>

      <div class="sm:ml-40 sm:pl-6">
        <h3 class="sr-only">Informations importantes</h3>

        <h4 class="sr-only">Détails de l'abonnement</h4>
        <dl class="grid grid-cols-1 gap-x-6 py-10 text-sm sm:grid-cols-2">
          <div>
            <dt class="font-medium text-cutty-sark-900">Premier carnet</dt>
            <dd class="mt-2 text-stone-700">
              <p>Créé automatiquement</p>
              <p class="text-xs text-stone-500">Disponible immédiatement</p>
            </dd>
          </div>
          <div>
            <dt class="font-medium text-cutty-sark-900">Fréquence</dt>
            <dd class="mt-2 text-stone-700">
              <p>Nouveau carnet chaque mois</p>
              <p class="text-xs text-stone-500">Renouvelé automatiquement</p>
            </dd>
          </div>
        </dl>

        <h4 class="sr-only">Conditions</h4>
        <dl class="grid grid-cols-1 gap-x-6 border-t border-stone-200 py-10 text-sm sm:grid-cols-2">
          <div>
            <dt class="font-medium text-cutty-sark-900">Validité du carnet</dt>
            <dd class="mt-2 text-stone-700">
              <p>{{ $subscription->subscriptionPlan->booklet->validity_numero }} {{ $subscription->subscriptionPlan->booklet->validity_period }}</p>
              <p class="text-xs text-stone-500">À partir de la date de création</p>
            </dd>
          </div>
          <div>
            <dt class="font-medium text-cutty-sark-900">Annulation</dt>
            <dd class="mt-2 text-stone-700">
              <p>À tout moment</p>
              <p class="text-xs text-stone-500">Sans frais supplémentaires</p>
            </dd>
          </div>
        </dl>

        <div class="border-t border-stone-200 pt-10">
          <div class="flex flex-col gap-4 sm:flex-row sm:gap-6">
            <a href="{{ route('subscriptions.index') }}" 
               class="rounded-md bg-azur-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-azur-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-azur-600">
              Voir mes abonnements
            </a>
            <a href="{{ route('dashboard.history') }}" 
               class="rounded-md bg-white px-3.5 py-2.5 text-sm font-semibold text-cutty-sark-900 shadow-sm ring-1 ring-inset ring-stone-300 hover:bg-stone-50">
              Voir mes carnets
            </a>
          </div>
        </div>
      </div>
    </section>
  </div>
</main>
@endsection