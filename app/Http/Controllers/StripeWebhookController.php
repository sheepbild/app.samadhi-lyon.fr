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
            
            if ($subscription && $subscription->status !== 'active') {
                $subscription->update(['status' => 'active']);
            }
        }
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
}