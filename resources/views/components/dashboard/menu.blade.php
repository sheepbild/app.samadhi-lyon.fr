<div class="lg:w-1/4">
    <p class="pb-6 font-butler text-2xl text-secondary sm:text-3xl lg:text-4xl">
        {{ __('My Account') }}
    </p>
    <div class="flex flex-col pl-3">

        <a href="{{ route('dashboard.history') }}"
           class="@if(session()->get('current_route') == 'dashboard.account') text-primary @else text-grey-darkest @endif transition-all hover:font-bold hover:text-primary px-4 py-3 border-l-2 border-primary-lighter hover:border-primary  font-hk font-bold text-primary">
            {{ __('My History') }}
        </a>

        <a href="{{ route('dashboard.orders') }}"
           class="@if(session()->get('current_route') == 'dashboard.account') text-primary @else text-grey-darkest @endif transition-all hover:font-bold hover:text-primary px-4 py-3 border-l-2 border-primary-lighter hover:border-primary  font-hk">
            {{ __('Orders') }}
        </a>

        <a href="/account/wishlist"
           class="@if(session()->get('current_route') == 'dashboard.account') text-primary @else text-grey-darkest @endif transition-all hover:font-bold hover:text-primary px-4 py-3 border-l-2 border-primary-lighter hover:border-primary font-hk">
            {{ __('Wishlist') }}
        </a>

        <a href="{{ route('dashboard.account') }}"
           class="@if(session()->get('current_route') == 'dashboard.account') text-primary @else text-grey-darkest @endif transition-all hover:font-bold hover:text-primary px-4 py-3 border-l-2 border-primary-lighter hover:border-primary font-hk">
            {{ __('Account  Details') }}
        </a>

    </div>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button
            class="mt-8 inline-block rounded border border-primary px-8 py-3 font-hk font-bold text-primary transition-all hover:bg-primary hover:text-white"
        >{{ __('Log Out') }}</button>
    </form>
</div>
