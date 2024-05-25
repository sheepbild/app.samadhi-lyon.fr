@props(['paymentMode'])
<form method="POST" action="/cart/{{auth()->user()->id}}/checkout" id="form">
    @csrf
    <div class="mt-6 rounded border border-grey-darker px-4 py-3 sm:px-5">
        <h1 class="text-primary py-2 text-lg">{{ __('Select a Booklet collection') }}</h1>
        @foreach(\App\Models\Booklet::all() as $booklet)
            <div class="flex justify-between border-t border-grey-dark py-2">
                <div class="flex items-center">
                    <input
                        type="radio"
                        class="form-radio"
                        id="{{$booklet->id}}"
                        name="booklet"
                        value="{{$booklet->id}}"
                        required
                    />
                    <label class="ml-3 font-hk text-secondary" for="{{$booklet->id}}">
                        {{ $booklet->title }} ({{ $booklet->object_type }})
                    </label>
                </div>
                <div class="flex items-center">
                    <label class="ml-3 font-hk text-primary" for="{{ $booklet->price_ttc}}">
                        {{ __('Price') }}: {{ round(($booklet->price_ttc * $booklet->tva_percent)/100) + $booklet->price_ttc }}€
                    </label>
                </div>
            </div>
        @endforeach
    </div>
    <!--/ Card Payment -->
    <div class="mt-6 rounded border border-grey-darker px-4 py-3 sm:px-5">
        <p class="font-hkbold text-primary py-2 text-lg">{{ __('Credit card info') }}</p>
        <!-- STRIPE -->
        <input id="payment_method" name="payment_method" type="hidden">
        <div id="card-element" class="my-4"></div>

        <div class="content w-1/3 mt-4">
            <img src="{{ ('/assets/img/payment-method.png') }}" alt="#">
        </div>
        <p class="mt-2">
            <small>Votre paiement est pris en charge par Stripe. Nous n'enregistrons aucune carte bleue sur le site samadhi-lyon.fr</small>
        </p>
    </div>
    <div class="flex flex-col items-center justify-between pt-8 sm:flex-row sm:pt-12">
        <a href="/cart" class="group mb-3 flex items-center font-hk text-sm text-secondary transition-colors hover:text-primary group-hover:font-bold sm:mb-0">
            <i
                class="bx bx-chevron-left -mb-1 pr-2 text-2xl text-secondary transition-colors group-hover:text-primary">
            </i>
            Return to Cart
        </a>
        <button type="submit" id="submit-button" class="btn btn-primary">{{ __('Proceed with payment') }}</button>
    </div>
</form>

