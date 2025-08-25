<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\PaymentMode;
use App\Models\Therapie;
use App\Models\SubscriptionPlan;
use App\Repositories\CartRepository;
use App\Repositories\EventRepository;
use App\Models\Yoga;
use Illuminate\Support\Carbon;

class PilateController extends Controller
{
    protected $repo;

    public function __construct()
    {
        $this->repo = new CartRepository();
    }

    public function index()
    {
        session()->put('link', 'pilates');

        $booklet_active = $this->repo->getActiveBooklet('cp pilates');
        $pay_cart = request()->input('pay_cart');
        
        $subscriptionPlans = SubscriptionPlan::active()
            ->with('booklet')
            ->where('company', 'cp pilates')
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

        return view('pilates.index', [
            'yogas' => Yoga::whereNull('desactivated_at')->where('company', 'cp pilates')->get()->shuffle(),
            'booklet_active' => $booklet_active,
            'paymentMode' => PaymentMode::all(),
            'pay_cart' => $pay_cart,
            'subscriptionPlans' => $subscriptionPlans,
            'userSubscriptions' => $userSubscriptions,
        ]);
    }

    public function show(Yoga $yoga_class)
    {
        session()->put('link', 'pilates');

        $event = $yoga_class->getNextEventAttribute()->first();

        $allEvents = Event::where('start', '>=', '2024-05-01 00:00:00')->where('discipline_type', 'yoga')->where('discipline_id', $yoga_class->id)->get();

        $therapies = Therapie::whereNull('desactivated_at')->where('auto_following_events', '>=', 1)->get()->shuffle();
        $events = EventRepository::generate_calendar($allEvents);

        if($nextEvent = Event::where('discipline_type', 'yoga')->where('discipline_id', $yoga_class->id)->where('end', '>=', now())->first()) {
            $nextDate = '- Prochaine séance : '. Carbon::parse($nextEvent->end)->since() .' (le '. Carbon::parse($nextEvent->end)->format('d/m/Y') .')';
        } else {
            $nextDate = '';
        }

        return view('pilates.show', [
            'yoga_class' => $yoga_class,
            'pilates' => Yoga::whereNull('desactivated_at')->get()->shuffle(),
            'therapies' => $therapies,
            'events' => $events,
            'event' => $event,
            'nextDate' => $nextDate,
        ]);

    }
}
