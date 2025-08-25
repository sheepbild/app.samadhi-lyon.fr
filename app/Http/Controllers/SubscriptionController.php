<?php

namespace App\Http\Controllers;

use App\Models\Booklet;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\UserBooklet;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Stripe\Exception\ApiErrorException;
use Stripe\Price;
use Stripe\Product;
use Stripe\Stripe;
use Stripe\Subscription as StripeSubscription;
use Stripe\Checkout\Session;

class SubscriptionController extends Controller
{
    public function index()
    {
        $subscriptions = auth()->user()->subscriptions()->with(['booklet', 'subscriptionPlan'])->get();
        
        // Group subscriptions by booklet_id and keep only the active one per booklet
        $filteredSubscriptions = $subscriptions->groupBy('booklet_id')->map(function ($groupedSubscriptions) {
            // If there's only one subscription for this booklet, return it
            if ($groupedSubscriptions->count() === 1) {
                return $groupedSubscriptions->first();
            }
            
            // If multiple subscriptions exist for the same booklet, prefer the active one
            $activeSubscription = $groupedSubscriptions->firstWhere('status', 'active');
            return $activeSubscription ?: $groupedSubscriptions->first();
        })->values();
        
        return view('dashboard.subscriptions.index', compact('filteredSubscriptions'));
    }



    public function showCompanyPlans($company)
    {
        // Validate company parameter
        if (!in_array($company, ['samadhi', 'cp-pilates'])) {
            abort(404);
        }
        
        // Convert URL-friendly name to database value
        $companyDb = $company === 'cp-pilates' ? 'cp pilates' : $company;
        
        $subscriptionPlans = SubscriptionPlan::active()
            ->with('booklet')
            ->where('company', $companyDb)
            ->orderBy('display_order')
            ->get();

        // Get user's active subscriptions if authenticated
        $userSubscriptions = collect();
        if (auth()->check()) {
            $userSubscriptions = auth()->user()->subscriptions()
                ->where('status', 'active')
                ->get()
                ->keyBy('subscription_plan_id');
        }
            
        return view('dashboard.subscriptions.company', compact('subscriptionPlans', 'company', 'userSubscriptions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subscription_plan_id' => 'required|exists:objects.subscription_plans,id',
        ]);

        $subscriptionPlan = SubscriptionPlan::findOrFail($request->subscription_plan_id);
        
        if (!$subscriptionPlan->isAvailable()) {
            return redirect()->back()->with('error', 'Ce plan d\'abonnement n\'est plus disponible.');
        }

        $user = auth()->user();
        
        // Check if user already has an active subscription for this plan
        $existingSubscription = $user->activeSubscriptions()
            ->where('subscription_plan_id', $request->subscription_plan_id)
            ->first();
            
        if ($existingSubscription) {
            return redirect()->back()->with('error', 'Vous avez déjà un abonnement actif pour ce plan.');
        }

        try {
            // Set Stripe key based on company
            Stripe::setApiKey($subscriptionPlan->getStripeSecretKey());

            // Use existing Stripe price or create if missing
            $stripePrice = $subscriptionPlan->stripe_price_id;
            if (!$stripePrice) {
                return redirect()->back()->with('error', 'Configuration Stripe manquante pour ce plan.');
            }

            // Create subscription record
            $subscription = Subscription::create([
                'user_id' => $user->id,
                'subscription_plan_id' => $subscriptionPlan->id,
                'booklet_id' => $subscriptionPlan->booklet_id,
                'company' => $subscriptionPlan->company,
                'title' => $subscriptionPlan->title,
                'description' => $subscriptionPlan->description,
                'stripe_price_id' => $stripePrice,
                'status' => 'incomplete',
                'source' => 'frontend',
            ]);

            // Create Stripe checkout session for subscription
            $checkoutSession = Session::create([
                'customer_email' => $user->email,
                'line_items' => [[
                    'price' => $stripePrice,
                    'quantity' => 1,
                ]],
                'mode' => 'subscription',
                'success_url' => route('subscriptions.success', $subscription->id) . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('subscriptions.cancel_payment', $subscription->id),
                'metadata' => [
                    'subscription_id' => $subscription->id,
                ],
            ]);

            return redirect($checkoutSession->url);

        } catch (ApiErrorException $e) {
            \Sentry\captureException($e);
            return redirect()->back()->with('error', 'Erreur lors de la création de l\'abonnement: ' . $e->getMessage());
        }
    }

    public function success(Subscription $subscription, Request $request)
    {
        $sessionId = $request->get('session_id');
        
        if (!$sessionId) {
            return redirect()->route('subscriptions.index')->with('error', 'Session non trouvée.');
        }

        try {
            Stripe::setApiKey($subscription->getStripeSecretKey());
            $session = Session::retrieve($sessionId);
            
            if ($session->subscription) {
                $stripeSubscription = StripeSubscription::retrieve($session->subscription);
                
                $subscription->update([
                    'stripe_subscription_id' => $stripeSubscription->id,
                    'status' => 'active',
                    'next_billing_date' => Carbon::createFromTimestamp($stripeSubscription->current_period_end),
                ]);

                // Create the first booklet immediately
                $this->createSubscriptionBooklet($subscription);

                return view('dashboard.subscriptions.success', compact('subscription'));
            }
            
        } catch (ApiErrorException $e) {
            \Sentry\captureException($e);
            return redirect()->route('subscriptions.index')->with('error', 'Erreur lors de la confirmation de l\'abonnement.');
        }

        return redirect()->route('subscriptions.index')->with('error', 'Erreur lors de la confirmation de l\'abonnement.');
    }

    public function cancel(Subscription $subscription)
    {
        if ($subscription->user_id !== auth()->id()) {
            abort(403);
        }

        if (!$subscription->isActive()) {
            return redirect()->back()->with('error', 'Cet abonnement ne peut pas être annulé.');
        }

        try {
            // Only try to cancel in Stripe if it's a real subscription (not test)
            if ($subscription->stripe_subscription_id && !str_starts_with($subscription->stripe_subscription_id, 'sub_test_')) {
                Stripe::setApiKey($subscription->getStripeSecretKey());
                
                StripeSubscription::update($subscription->stripe_subscription_id, [
                    'cancel_at_period_end' => true,
                ]);
            }

            // Always cancel locally regardless of Stripe success
            $subscription->cancel();

            return redirect()->route('subscriptions.index')->with('success', 'Abonnement annulé avec succès.');
            
        } catch (ApiErrorException $e) {
            \Sentry\captureException($e);
            
            // Still cancel locally even if Stripe fails
            $subscription->cancel();
            
            return redirect()->route('subscriptions.index')->with('warning', 'Abonnement annulé localement. Le paiement automatique pourrait continuer - contactez le support.');
        }
    }

    private function createSubscriptionBooklet(Subscription $subscription)
    {
        $booklet = $subscription->booklet;
        $user = $subscription->user;
        $now = now();

        $userBooklet = UserBooklet::create([
            'user_id' => $user->id,
            'booklet_id' => $booklet->id,
            'sessions_used' => 0,
            'sessions_left' => $booklet->sessions_nb,
            'sessions_total' => $booklet->sessions_nb,
            'payment_mode_id' => 7, // Subscription/card payments
            'tva_percent' => $subscription->subscriptionPlan->booklet->tva_percent,
            'price_ttc' => $subscription->subscriptionPlan->booklet->price_ttc,
            'validity_numero' => $subscription->subscriptionPlan->booklet->validity_numero,
            'validity_period' => $subscription->subscriptionPlan->booklet->validity_period,
            'session_id' => 'subscription_' . $subscription->id . '_' . $now->format('Y-m'),
            'paid_at' => $now,
            'expired_at' => $subscription->calculateBookletExpiryDate($now),
            'source' => 'subscription',
        ]);

        return $userBooklet;
    }

    public function cancelPayment(Subscription $subscription)
    {
        // Ensure the user owns this subscription and it's incomplete
        if ($subscription->user_id !== auth()->id() || $subscription->status !== 'incomplete') {
            abort(403);
        }

        // Delete the incomplete subscription
        $subscription->delete();

        return redirect()->route('subscriptions.index')->with('info', 'Paiement annulé. Vous pouvez reprendre votre abonnement à tout moment.');
    }
}