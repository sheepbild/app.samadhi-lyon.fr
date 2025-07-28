<div class="lg:w-1/4">
    <p class="pb-6 font-butler text-2xl text-secondary sm:text-3xl lg:text-4xl">
        {{ __('My Account') }}
    </p>
    <div class="flex flex-col pl-3">

        <a href="{{ route('dashboard.history') }}"
           class="@if(session()->get('current_route') == 'dashboard.history') text-primary font-bold border-primary @else text-grey-darkest border-primary-lighter @endif transition-all hover:font-bold hover:text-primary px-4 py-3 border-l-2 hover:border-primary font-hk text-primary">
            {{ __('My appointments') }}
        </a>

        <a href="{{ route('dashboard.orders') }}"
           class="@if(session()->get('current_route') == 'dashboard.orders') text-primary font-bold border-primary @else text-grey-darkest border-primary-lighter @endif transition-all hover:font-bold hover:text-primary px-4 py-3 border-l-2 hover:border-primary  font-hk">
            {{ __('My Booklets') }}
        </a>

        <a href="{{ route('subscriptions.index') }}"
           class="@if(str_contains(request()->route()->getName(), 'subscriptions.')) text-primary font-bold border-primary @else text-grey-darkest border-primary-lighter @endif transition-all hover:font-bold hover:text-primary px-4 py-3 border-l-2 hover:border-primary font-hk">
            Mes Abonnements
        </a>

        <a href="{{ route('dashboard.family') }}"
           class="@if(session()->get('current_route') == 'dashboard.family') text-primary font-bold border-primary @else text-grey-darkest border-primary-lighter @endif transition-all hover:font-bold hover:text-primary px-4 py-3 border-l-2 hover:border-primary font-hk">
            {{ __('My Family') }}
        </a>

        <a href="{{ route('dashboard.account') }}"
           class="@if(session()->get('current_route') == 'dashboard.account') text-primary font-bold border-primary @else text-grey-darkest border-primary-lighter @endif transition-all hover:font-bold hover:text-primary px-4 py-3 border-l-2 hover:border-primary font-hk">
            {{ __('Account Details') }}
        </a>

    </div>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button
            class="mt-8 inline-block rounded border border-primary px-8 py-3 font-hk font-bold text-primary transition-all hover:bg-primary hover:text-white"
        >{{ __('Log Out') }}</button>
    </form>
</div>
