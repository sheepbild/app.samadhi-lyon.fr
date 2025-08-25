<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use App\Models\UserBooklet;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ProcessSubscriptions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscriptions:process';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process monthly subscription renewals and create new booklets';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Processing subscription renewals...');
        
        $today = Carbon::now();
        $subscriptionsToRenew = Subscription::where('status', 'active')
            ->whereDate('next_billing_date', '<=', $today)
            ->get();
            
        $processed = 0;
        $errors = 0;
        
        foreach ($subscriptionsToRenew as $subscription) {
            try {
                // Only create booklets for subscriptions without Stripe integration (fallback)
                if (!$subscription->stripe_subscription_id) {
                    $this->createSubscriptionBooklet($subscription);
                    $this->info("✓ Created fallback booklet for subscription {$subscription->id}");
                }
                
                // Update next billing date
                $subscription->update([
                    'next_billing_date' => $subscription->next_billing_date->addMonth(),
                ]);
                
                $processed++;
                $this->info("✓ Processed subscription {$subscription->id} for user {$subscription->user->email}");
                
            } catch (\Exception $e) {
                $errors++;
                $this->error("✗ Failed to process subscription {$subscription->id}: {$e->getMessage()}");
                \Sentry\captureException($e);
            }
        }
        
        $this->info("Completed! Processed: {$processed}, Errors: {$errors}");
        
        return 0;
    }
    
    private function createSubscriptionBooklet(Subscription $subscription)
    {
        $booklet = $subscription->booklet;
        $user = $subscription->user;
        $now = now();

        // Check if a booklet was already created for this month
        $existingBooklet = UserBooklet::where('user_id', $user->id)
            ->where('session_id', 'like', 'subscription_' . $subscription->id . '_' . $now->format('Y-m') . '%')
            ->first();
            
        if ($existingBooklet) {
            $this->warn("Booklet already exists for subscription {$subscription->id} this month");
            return $existingBooklet;
        }

        $userBooklet = UserBooklet::create([
            'user_id' => $user->id,
            'booklet_id' => $booklet->id,
            'sessions_used' => 0,
            'sessions_left' => $booklet->sessions_nb,
            'sessions_total' => $booklet->sessions_nb,
            'payment_mode_id' => 7,
            'tva_percent' => $subscription->subscriptionPlan->booklet->tva_percent,
            'price_ttc' => $subscription->subscriptionPlan->booklet->price_ttc,
            'validity_numero' => $subscription->subscriptionPlan->booklet->validity_numero,
            'validity_period' => $subscription->subscriptionPlan->booklet->validity_period,
            'session_id' => 'subscription_' . $subscription->id . '_' . $now->format('Y-m-d_H-i-s'),
            'paid_at' => $now,
            'expired_at' => $subscription->calculateBookletExpiryDate($now),
            'source' => 'subscription_renewal',
        ]);

        return $userBooklet;
    }
}
