@extends('layouts.app')

@section('content')
<div class="container pb-12 sm:pb-16">
    <div class="lg:flex lg:space-x-8">
        <!-- Sidebar Menu -->
        <x-dashboard.menu />
        
        <!-- Main Content -->
        <div class="w-full lg:w-3/4">
            <div class="mb-8">
                <h1 class="font-butler text-3xl text-secondary sm:text-4xl lg:text-5xl">
                    Mes Abonnements
                </h1>
                <p class="mt-2 font-hk text-secondary-light">
                    Gérez vos abonnements et découvrez nos offres
                </p>
            </div>

            @if($filteredSubscriptions->isEmpty())
                <!-- Empty State -->
                <div class="rounded-2xl bg-grey-light p-12 text-center">
                    <div class="mx-auto mb-6 h-16 w-16 rounded-full bg-primary/10 flex items-center justify-center">
                        <svg class="h-8 w-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                    </div>
                    <h3 class="font-butler text-xl text-secondary mb-2">Aucun abonnement actif</h3>
                    <p class="font-hk text-secondary-light mb-6">
                        Découvrez nos abonnements pour profiter de séances régulières à prix avantageux.
                    </p>
                    <div class="space-y-3 sm:space-y-0 sm:space-x-3 sm:flex sm:justify-center">
                        <a href="/yoga_classes#booklet_anchor" 
                           class="inline-block w-full sm:w-auto rounded-md bg-primary px-4 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-primary-light transition-all font-hk">
                            Abonnements Samadhi
                        </a>
                        <a href="/pilates#booklet_anchor" 
                           class="inline-block w-full sm:w-auto rounded-md bg-white px-4 py-2 text-center text-sm font-semibold text-secondary shadow-sm ring-1 ring-grey-dark ring-inset hover:bg-grey-light transition-all font-hk">
                            Abonnements CP Pilates
                        </a>
                    </div>
                </div>
            @else
                <!-- Subscriptions Grid -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                    @foreach($filteredSubscriptions as $subscription)
                        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-grey-dark/10">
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
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium font-hk
                                    @if($subscription->isActive()) 
                                        bg-v-green-light text-v-green 
                                    @else 
                                        bg-grey-light text-secondary-light 
                                    @endif">
                                    @if($subscription->isActive())
                                        <svg class="mr-1 h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        Actif
                                    @else
                                        <svg class="mr-1 h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ ucfirst($subscription->status) }}
                                    @endif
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

                            <!-- Details -->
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

                            @if($subscription->description)
                                <p class="text-sm text-secondary-light font-hk mb-4">
                                    {{ $subscription->description }}
                                </p>
                            @endif

                            @if($subscription->next_billing_date && $subscription->isActive())
                                @php
                                    $isOverdue = $subscription->next_billing_date->isPast();
                                @endphp
                                <div class="@if($isOverdue) bg-orange-50 @else bg-v-blue-light @endif rounded-lg p-3 mb-4">
                                    <div class="flex items-center text-sm font-hk">
                                        <svg class="w-4 h-4 @if($isOverdue) text-orange-600 @else text-v-blue @endif mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            @if($isOverdue)
                                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            @else
                                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                            @endif
                                        </svg>
                                        <span class="@if($isOverdue) text-orange-700 @else text-v-blue @endif">
                                            @if($isOverdue)
                                                Paiement en cours de traitement (prévu le {{ $subscription->next_billing_date->format('d/m/Y') }})
                                            @else
                                                Prochain paiement: {{ $subscription->next_billing_date->format('d/m/Y') }}
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            @endif

                            <!-- Actions -->
                            <div class="flex justify-between items-center pt-4 border-t border-grey-dark">
                                @if($subscription->isActive())
                                    <a href="{{ $subscription->company === 'cp pilates' ? '/pilates#booklet_anchor' : '/yoga_classes#booklet_anchor' }}" 
                                       class="text-sm font-medium text-primary hover:text-primary-light transition-colors font-hk">
                                        Voir d'autres plans
                                    </a>
                                    <form method="POST" action="{{ route('subscriptions.cancel', $subscription) }}" 
                                          onsubmit="return showCancelAlert(event)" class="inline">
                                        @csrf
                                        <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-500 transition-colors font-hk">
                                            Annuler
                                        </button>
                                    </form>
                                @else
                                    <span class="text-sm text-secondary-light font-hk">Abonnement {{ __($subscription->status) }}</span>
                                    <a href="{{ $subscription->company === 'cp pilates' ? '/pilates#booklet_anchor' : '/yoga_classes#booklet_anchor' }}" 
                                       class="text-sm font-medium text-primary hover:text-primary-light transition-colors font-hk">
                                        Nouveau plan
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Quick Actions -->
                <div class="mt-8 rounded-2xl bg-gradient-to-r from-primary to-primary-light p-6 text-white">
                    <h3 class="font-butler text-xl mb-2">Découvrir d'autres abonnements</h3>
                    <p class="font-hk text-sm mb-4 text-white/90">
                        Explorez nos autres offres d'abonnement pour diversifier votre pratique
                    </p>
                    <div class="space-y-2 sm:space-y-0 sm:space-x-3 sm:flex">
                        <a href="/yoga_classes#booklet_anchor" 
                           class="inline-block w-full sm:w-auto rounded-md bg-white px-4 py-2 text-center text-sm font-semibold text-primary hover:bg-grey-light transition-all font-hk">
                            Abonnements Samadhi
                        </a>
                        <a href="/pilates#booklet_anchor" 
                           class="inline-block w-full sm:w-auto rounded-md border border-white px-4 py-2 text-center text-sm font-semibold text-white hover:bg-white/10 transition-all font-hk">
                            Abonnements CP Pilates
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
.swal2-confirm-custom {
    background-color: #B57467 !important;
    border-color: #B57467 !important;
    color: white !important;
    opacity: 1 !important;
}

.swal2-cancel-custom {
    background-color: #5D7074 !important;
    border-color: #5D7074 !important;
    color: white !important;
    opacity: 1 !important;
}

.swal2-confirm-custom:hover {
    background-color: #9a605a !important;
    border-color: #9a605a !important;
}

.swal2-cancel-custom:hover {
    background-color: #4a575a !important;
    border-color: #4a575a !important;
}
</style>
<script>
function showCancelAlert(event) {
    event.preventDefault();
    
    Swal.fire({
        title: 'Annuler l\'abonnement ?',
        text: 'Êtes-vous sûr de vouloir annuler cet abonnement ? Cette action ne peut pas être annulée.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#B57467',
        cancelButtonColor: '#5D7074',
        confirmButtonText: 'Oui, annuler',
        cancelButtonText: 'Non, garder',
        reverseButtons: true,
        customClass: {
            confirmButton: 'swal2-confirm-custom',
            cancelButton: 'swal2-cancel-custom'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            event.target.submit();
        }
    });
    
    return false;
}
</script>
@endsection