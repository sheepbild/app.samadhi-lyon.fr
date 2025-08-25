<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Stripe;
use Stripe\Webhook;

class StripeWebhookController extends Controller
{
    public function handleSamadhi(Request $request)
    {
        return $this->handleWebhook($request, env('STRIPE_WEBHOOK_SECRET_SAMADHI'));
    }

    public function handleCpPilates(Request $request)
    {
        return $this->handleWebhook($request, env('STRIPE_WEBHOOK_SECRET_CP'));
    }

    private function handleWebhook(Request $request, $webhookSecret)
    {
        $payload = $request->getContent();
        $sig_header = $request->header('Stripe-Signature');

        try {
            $event = Webhook::constructEvent($payload, $sig_header, $webhookSecret);
        } catch (\UnexpectedValueException $e) {
            \Log::error('Invalid payload', ['error' => $e->getMessage()]);
            return response('Invalid payload', 400);
        } catch (SignatureVerificationException $e) {
            \Log::error('Invalid signature', ['error' => $e->getMessage()]);
            return response('Invalid signature', 400);
        }

        switch ($event['type']) {
            case 'customer.subscription.updated':
                $this->handleSubscriptionUpdated($event['data']['object']);
                break;
                
            case 'customer.subscription.deleted':
                $this->handleSubscriptionDeleted($event['data']['object']);
                break;
                
            case 'invoice.payment_succeeded':
                $this->handleInvoicePaymentSucceeded($event['data']['object']);
                break;
                
            case 'invoice.payment_failed':
                $this->handleInvoicePaymentFailed($event['data']['object']);
                break;
                
            case 'checkout.session.expired':
                $this->handleCheckoutSessionExpired($event['data']['object']);
                break;
                
            default:
                \Log::info('Unhandled webhook event type', ['type' => $event['type']]);
        }

        return response('Webhook handled', 200);
    }

    private function handleSubscriptionUpdated($stripeSubscription)
    {
        $subscription = Subscription::where('stripe_subscription_id', $stripeSubscription['id'])->first();
        
        if (!$subscription) {
            \Log::warning('Subscription not found', ['stripe_id' => $stripeSubscription['id']]);
            return;
        }

        $status = $this->mapStripeStatus($stripeSubscription['status']);
        
        $subscription->update([
            'status' => $status,
            'next_billing_date' => Carbon::createFromTimestamp($stripeSubscription['current_period_end']),
        ]);

        if ($status === 'cancelled') {
            $subscription->update(['cancelled_at' => now()]);
        }
    }

    private function handleSubscriptionDeleted($stripeSubscription)
    {
        $subscription = Subscription::where('stripe_subscription_id', $stripeSubscription['id'])->first();
        
        if (!$subscription) {
            return;
        }

        $subscription->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);
    }

    private function handleInvoicePaymentSucceeded($invoice)
    {
        if ($invoice['subscription']) {
            $subscription = Subscription::where('stripe_subscription_id', $invoice['subscription'])->first();
            
            if ($subscription) {
                // Update subscription status if needed
                if ($subscription->status !== 'active') {
                    $subscription->update(['status' => 'active']);
                }
                
                // Create new booklet for recurring payment (skip first invoice as it's handled in success callback)
                if ($invoice['billing_reason'] === 'subscription_cycle') {
                    $this->createSubscriptionBooklet($subscription);
                    \Log::info('Created booklet for recurring payment', [
                        'subscription_id' => $subscription->id,
                        'invoice_id' => $invoice['id']
                    ]);
                }
            }
        }
    }
    
    private function createSubscriptionBooklet(Subscription $subscription)
    {
        $booklet = $subscription->booklet;
        $user = $subscription->user;
        $now = now();

        // Check if a booklet was already created for this month
        $existingBooklet = \App\Models\UserBooklet::where('user_id', $user->id)
            ->where('session_id', 'like', 'subscription_' . $subscription->id . '_' . $now->format('Y-m') . '%')
            ->first();
            
        if ($existingBooklet) {
            \Log::info('Booklet already exists for this month', ['subscription_id' => $subscription->id]);
            return $existingBooklet;
        }

        $userBooklet = \App\Models\UserBooklet::create([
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
            'session_id' => 'subscription_' . $subscription->id . '_' . $now->format('Y-m-d_H-i-s'),
            'paid_at' => $now,
            'expired_at' => $subscription->calculateBookletExpiryDate($now),
            'source' => 'stripe_webhook',
        ]);

        return $userBooklet;
    }

    private function handleInvoicePaymentFailed($invoice)
    {
        if ($invoice['subscription']) {
            $subscription = Subscription::where('stripe_subscription_id', $invoice['subscription'])->first();
            
            if ($subscription) {
                $subscription->update(['status' => 'past_due']);
            }
        }
    }

    private function mapStripeStatus($stripeStatus)
    {
        $statusMap = [
            'active' => 'active',
            'canceled' => 'cancelled',
            'past_due' => 'past_due',
            'incomplete' => 'incomplete',
            'incomplete_expired' => 'cancelled',
            'trialing' => 'active',
            'unpaid' => 'past_due',
        ];

        return $statusMap[$stripeStatus] ?? 'incomplete';
    }

    private function handleCheckoutSessionExpired($session)
    {
        // Find and delete incomplete subscription when checkout session expires
        if (isset($session['metadata']['subscription_id'])) {
            $subscription = Subscription::where('id', $session['metadata']['subscription_id'])
                ->where('status', 'incomplete')
                ->first();
                
            if ($subscription) {
                \Log::info('Deleting expired incomplete subscription', [
                    'subscription_id' => $subscription->id,
                    'session_id' => $session['id']
                ]);
                
                $subscription->delete();
            }
        }
    }
}