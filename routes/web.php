<?php

use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\CarryAllController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LangController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PilateController;
use App\Http\Controllers\ProfessionnelController;
use App\Http\Controllers\TherapiesController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\WorkshopController;
use App\Http\Controllers\YogaController;
use App\Http\Controllers\ReviewsController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\SubscriptionController;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Passwords\Confirm;
use App\Livewire\Auth\Passwords\Email;
use App\Livewire\Auth\Passwords\Reset;
use App\Livewire\Auth\Passwords\Set;
use App\Livewire\Auth\Register;
use App\Livewire\Auth\Verify;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::middleware(['XssSanitizer'])->group(function () {
    Route::get('/', function () {
        return redirect()->route('home');
    });

    Route::group(['middleware' => 'isActive'], function () {
        Route::get('connectas/{id}', [CarryAllController::class, 'connectAs'])->name('users.connectAs');

        Route::get('dashboard/account', [DashboardController::class, 'account'])->name('dashboard.account');
        Route::put('dashboard/account', [DashboardController::class, 'account_update'])->name('dashboard.account.update');
        Route::get('dashboard/history', [DashboardController::class, 'history'])->name('dashboard.history');
        Route::get('dashboard/orders', [DashboardController::class, 'orders'])->name('dashboard.orders');
        Route::get('dashboard/family', [DashboardController::class, 'family'])->name('dashboard.family');
        // Dashboard
        Route::post('dashboard/{reservation:id}/cancel', [DashboardController::class, 'cancel'])
            ->name('dashboard.remove.reservation');
        // Cart
        Route::get('/cart/step_1', [CartController::class, 'step_1'])->name('cart.step_1');

        Route::get('/cart/step_2', [CartController::class, 'step_2'])
            ->name('cart.step_2');

        Route::get('/cart/step_3', [CartController::class, 'step_3'])
            ->name('cart.step_3');

        Route::post('/cart/update_customer_info', [CartController::class, 'update_customer'])
            ->name('cart.update_customer_info');

        Route::get('/cart/payment_success/{mode}', [CartController::class, 'payment_success'])
            ->name('cart.payment_success');
        Route::get('/cart/payment/cancel', [CartController::class, 'payment_cancel'])
            ->name('cart.payment.cancel');

        Route::post('/cart/checkout/{mode?}', [CartController::class, 'checkout'])
            ->name('cart.checkout');

        Route::post('cart/{user:id}/reservation', [CartController::class, 'reservation'])
            ->name('cart.booklet.reservation');

        Route::post('cart/{cart:id}/cancel', [CartController::class, 'cancel'])
            ->name('cancel.order');

        Route::post('cart/{cart:id}/delete', [CartController::class, 'destroy'])
            ->name('delete.order');
    });

    Route::get('/', function () {
        return redirect(route('home'));
    });

    Route::get('/home', function () {
        return redirect(route('home'));
    });

    Route::get('/cart/buy_booklets/{mode?}', [CartController::class, 'buy_booklets'])
        ->name('cart.buy_booklets');

    Route::get('test', [CarryAllController::class, 'test'])->name('test');
    Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::get('about', [HomeController::class, 'about'])->name('about');
    Route::get('pro', [HomeController::class, 'pro'])->name('pro');
    Route::get('unsubscribe/{hash}', [HomeController::class, 'unsubscribe'])->name('unsubscribe');

    Route::post('events/generate_slots/{event}', [EventController::class, 'generate_slots'])->name('events.generate_slots');
    Route::post('events/generate_cart/{event}', [EventController::class, 'generate_cart'])->name('events.generate_cart');
    Route::post('events/add_to_cart', [CartController::class, 'add_to_cart'])->name('events.add_to_cart');
    Route::post('events/add_to_wishlist', [CartController::class, 'add_to_wishlist'])->name('events.add_to_wishlist');
    Route::post('events/add_slot_to_cart', [CartController::class, 'add_slot_to_cart'])->name('events.add_slot_to_cart');
    Route::post('therapies/get_events/{therapie}', [TherapiesController::class, 'get_events'])->name('therapies.get_events');
    Route::post('events/get_events', [EventController::class, 'get_events'])->name('events.get_events');
    Route::post('cart/update_pending_cart', [CartController::class, 'update_pending_cart'])->name('cart.update_pending_cart');

    Route::get('professionnels/{user:id}', [ProfessionnelController::class, 'show'])->name('professionnels.show');

    Route::get('events/{event:id}', [EventController::class, 'show'])->name('event.show');

    Route::get('yoga_classes', [YogaController::class, 'index'])->name('yoga_classes.index');
    Route::get('yoga_classes/{yoga_class:id}', [YogaController::class, 'show'])->name('yoga_classes.show');

    Route::get('pilates', [PilateController::class, 'index'])->name('pilates.index');
    Route::get('pilates/{yoga_class:id}', [PilateController::class, 'show'])->name('pilates.show');

    Route::get('therapies/index/{type}', [TherapiesController::class, 'index'])->name('therapies.index');
    Route::get('therapies/{therapie:id}', [TherapiesController::class, 'show'])->name('therapies.show');

    Route::get('free_events', [WorkshopController::class, 'index'])->name('free_events.index');
    Route::get('trainings/{training:id}', [WorkshopController::class, 'show'])->name('free_events.show');

    Route::get('trainings', [TrainingController::class, 'index'])->name('trainings.index');
    Route::get('trainings/{training:id}', [TrainingController::class, 'show'])->name('trainings.show');

    Route::get('workshops', [WorkshopController::class, 'index'])->name('workshops.index');
    Route::get('workshops/{workshop:id}', [WorkshopController::class, 'show'])->name('workshops.show');

    // Authentication required for subscription actions
    Route::middleware('auth')->group(function () {
        Route::get('subscriptions/my', [SubscriptionController::class, 'index'])->name('subscriptions.index');
        Route::post('subscriptions', [SubscriptionController::class, 'store'])->name('subscriptions.subscribe');
        Route::get('subscriptions/{subscription}/success', [SubscriptionController::class, 'success'])->name('subscriptions.success');
        Route::get('subscriptions/{subscription}/cancel-payment', [SubscriptionController::class, 'cancelPayment'])->name('subscriptions.cancel_payment');
        Route::post('subscriptions/{subscription}/cancel', [SubscriptionController::class, 'cancel'])->name('subscriptions.cancel');
    });

    Route::get('subscriptions/{company}', [SubscriptionController::class, 'showCompanyPlans'])->name('subscriptions.company');

    Route::post('therapies/{therapie:id}/reviews', [ReviewsController::class, 'store']);
    Route::post('yoga_classes/{yoga_class:id}/reviews', [ReviewsController::class, 'store']);


    /******* CALENDAR ROUTES *******/
    Route::get('calendar/{yoga_class:id}', [EventController::class, 'index'])->name('calendar');
    Route::get('calendar/{workshop:id}', [EventController::class, 'index'])->name('calendar');
    Route::get('calendar/{training:id}', [EventController::class, 'index'])->name('calendar');


    /******* SETTING ROUTES *******/
    Route::middleware('guest')->group(function () {
        Route::get('login', Login::class)
            ->name('login');

        Route::get('register', Register::class)
            ->name('register');
    });

    Route::get('password/reset', Email::class)
        ->name('password.request');

    Route::get('password/set/{token}', Set::class)
        ->name('password.set');

    Route::get('password/reset/{token}', Reset::class)
        ->name('password.reset');

    Route::middleware('auth')->group(function () {
        Route::get('email/verify', Verify::class)
            ->middleware('throttle:6,1')
            ->name('verification.notice');

        Route::get('password/confirm', Confirm::class)
            ->name('password.confirm');
    });

    Route::middleware('auth')->group(function () {
        Route::get('email/verify/{id}/{hash}', EmailVerificationController::class)
            ->middleware('signed')
            ->name('verification.verify');

        Route::post('logout', LogoutController::class)
            ->name('logout');
    });

    Route::post('lang/switch', [LangController::class, 'switch'])->name('lang.switch');

    /******* TEST ROUTES *******/
    // Calendar
    Route::view('/calendar-thomas', 'calendar-thomas')->name('calendar-thomas');
});
