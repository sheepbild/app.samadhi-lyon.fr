@extends('layouts.app')

@section('content')
<div class="container pb-12 sm:pb-16">
    <div class="lg:flex lg:space-x-8">
        <!-- Sidebar Menu -->
        <x-dashboard.menu />
        
        <!-- Main Content -->
        <div class="w-full lg:w-3/4">
            <!-- Success Header -->
            <div class="text-center mb-8">
                <div class="mx-auto mb-6 h-16 w-16 rounded-full bg-v-green/10 flex items-center justify-center">
                    <svg class="h-8 w-8 text-v-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h1 class="font-butler text-3xl text-secondary sm:text-4xl lg:text-5xl mb-2">
                    Abonnement activé !
                </h1>
                <p class="font-hk text-secondary-light">
                    Félicitations, votre abonnement {{ $subscription->title }} est maintenant actif.
                </p>
            </div>

            <!-- Subscription Card -->
            <div class="max-w-2xl mx-auto">
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-grey-dark/10 mb-6">
                    <!-- Header -->
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h3 class="font-hk text-lg font-semibold text-secondary">
                                {{ $subscription->title }}
                            </h3>
                            <p class="font-hk text-sm text-secondary-light">
                                {{ ucfirst($subscription->company) }}
                            </p>
                        </div>
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium font-hk bg-v-green-light text-v-green">
                            <svg class="mr-1 h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Actif
                        </span>
                    </div>

                    <!-- Price -->
                    <div class="mb-4">
                        <div class="flex items-baseline">
                            <span class="font-butler text-2xl font-semibold text-secondary">
                                {{ number_format($subscription->subscriptionPlan->booklet->price_ttc, 0) }}€
                            </span>
                            <span class="font-hk text-sm text-secondary-light ml-1">/mois TTC</span>
                        </div>
                    </div>

                    <!-- Inclus List -->
                    <div class="mb-4">
                        <h5 class="text-sm font-medium text-secondary font-hk mb-2">Inclus :</h5>
                        <div class="space-y-2 text-sm text-secondary-light font-hk">
                            <div class="flex items-center gap-2">
                                <svg class="size-4 fill-primary" viewBox="0 0 16 16" fill="currentColor">
                                    <path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd" />
                                </svg>
                                Facturation mensuelle automatique
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="size-4 fill-primary" viewBox="0 0 16 16" fill="currentColor">
                                    <path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd" />
                                </svg>
                                Renouvellement du carnet à date d'achat
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="size-4 fill-primary" viewBox="0 0 16 16" fill="currentColor">
                                    <path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd" />
                                </svg>
                                Annulation possible à tout moment
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="size-4 fill-primary" viewBox="0 0 16 16" fill="currentColor">
                                    <path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd" />
                                </svg>
                                Un mois entamé est un mois payé
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="size-4 fill-primary" viewBox="0 0 16 16" fill="currentColor">
                                    <path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd" />
                                </svg>
                                Les séances sont valables 60 jours à compter de la date d'achat
                            </div>
                        </div>
                    </div>

                    <!-- Next Payment -->
                    <div class="bg-v-blue-light rounded-lg p-3 mb-4">
                        <div class="flex items-center text-sm font-hk">
                            <svg class="w-4 h-4 text-v-blue mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-v-blue">
                                Prochain paiement: {{ $subscription->next_billing_date->format('d/m/Y') }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Important Information -->
                <div class="bg-v-blue-light rounded-lg p-6 mb-6">
                    <h3 class="font-hk text-lg font-semibold text-secondary mb-4">
                        Informations importantes
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm font-hk">
                        <div>
                            <h4 class="font-medium text-secondary mb-1">Premier carnet</h4>
                            <p class="text-secondary-light">Créé automatiquement et disponible immédiatement</p>
                        </div>
                        <div>
                            <h4 class="font-medium text-secondary mb-1">Fréquence</h4>
                            <p class="text-secondary-light">Nouveau carnet chaque mois, renouvelé automatiquement</p>
                        </div>
                        <div>
                            <h4 class="font-medium text-secondary mb-1">Validité du carnet</h4>
                            <p class="text-secondary-light">{{ $subscription->subscriptionPlan->booklet->validity_numero }} {{ __($subscription->subscriptionPlan->booklet->validity_period) }} à partir de la date de création</p>
                        </div>
                        <div>
                            <h4 class="font-medium text-secondary mb-1">Gestion</h4>
                            <p class="text-secondary-light">Modifiez ou annulez votre abonnement à tout moment</p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('subscriptions.index') }}" 
                       class="flex-1 rounded-md bg-primary px-4 py-3 text-center text-sm font-semibold text-white shadow-sm hover:bg-primary-light transition-all font-hk">
                        Gérer mes abonnements
                    </a>
                    <a href="{{ route('dashboard.history') }}" 
                       class="flex-1 rounded-md bg-white px-4 py-3 text-center text-sm font-semibold text-secondary shadow-sm ring-1 ring-grey-dark ring-inset hover:bg-grey-light transition-all font-hk">
                        Voir mes carnets
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection