<?php

namespace App\Providers;
use App\Models\User;
//use Laravel\Cashier\Cashier;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //Cashier::useCustomerModel(User::class);
//        TODO: Idk if we're using the database taxes or the Stripe API taxes, so I'll leave it commented
//        Cashier::calculateTaxes();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
