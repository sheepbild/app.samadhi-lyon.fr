<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\PaymentMode;
use App\Models\Therapie;
use App\Models\User;
use App\Models\SubscriptionPlan;
use App\Repositories\CartRepository;
use App\Repositories\EventRepository;
use Illuminate\Http\Request;
use App\Models\Yoga;
use Illuminate\Support\Carbon;

class YogaController extends Controller
{
    protected $repo;

    public function __construct()
    {
        $this->repo = new CartRepository();
    }

    public function index()
    {
        session()->put('link', 'yoga_classes');

        $booklet_active = $this->repo->getActiveBooklet('samadhi');
        $pay_cart = request()->input('pay_cart');
        
        $subscriptionPlans = SubscriptionPlan::active()
            ->with('booklet')
            ->where('company', 'samadhi')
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

        return view('yoga_classes.index', [
            'yogas' => Yoga::whereNull('desactivated_at')->where('company', 'samadhi')->get()->shuffle(),
            'booklet_active' => $booklet_active,
            'paymentMode' => PaymentMode::all(),
            'pay_cart' => $pay_cart,
            'subscriptionPlans' => $subscriptionPlans,
            'userSubscriptions' => $userSubscriptions,
        ]);
    }

    public function show(Yoga $yoga_class)
    {
        session()->put('link', 'yoga_classes');

        $event = $yoga_class->getNextEventAttribute()->first();

        $allEvents = Event::where('start', '>=', '2024-05-01 00:00:00')->where('discipline_type', 'yoga')->where('discipline_id', $yoga_class->id)->get();

        $therapies = Therapie::whereNull('desactivated_at')->where('auto_following_events', '>=', 1)->get()->shuffle();
        $events = EventRepository::generate_calendar($allEvents);

        if($nextEvent = Event::where('discipline_type', 'yoga')->where('discipline_id', $yoga_class->id)->where('end', '>=', now())->first()) {
            $nextDate = 'Prochaine séance : '. Carbon::parse($nextEvent->end)->since() .' (le '. Carbon::parse($nextEvent->end)->format('d/m/Y') .')';
        } else {
            $nextDate = '';
        }

        return view('yoga_classes.show', [
            'yoga_class' => $yoga_class,
            'yoga_classes' => Yoga::whereNull('desactivated_at')->get()->shuffle(),
            'therapies' => $therapies,
            'events' => $events,
            'event' => $event,
            'nextDate' => $nextDate,
        ]);

    }
}
