@props(['paymentMode'])
<form method="POST" action="">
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
                    />
                    <p class="ml-3 font-hk text-secondary">
                        {{ $booklet->title}} ({{__('Available Sessions')}}: {{ $booklet->sessions_nb }}),
                    </p>
                    <p class="ml-3 font-hk text-secondary-light">
                        {{ __('Validity time') }}: {{ $booklet->validity_numero }} {{ $booklet->validity_period }}
                    </p>
                </div>
                <div class="flex items-center">
                    <h2 class="ml-3 font-hk text-primary">
                        {{ __('Price') }}: {{ $booklet->price_ttc }}
                    </h2>
                    <p class="ml-3 text-sm text-secondary-light">
                        *{{ __('prices excluding taxes') }}
                    </p>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6 rounded border border-grey-darker px-4 py-3 sm:px-5">
        <p class="font-hkbold text-sm text-secondary">{{ __('Credit card info') }}</p>
        <div class="pt-4">
            <div class="grid grid-cols-2 gap-5">
                <div class="w-full">
                    <input
                        type="number"
                        placeholder="Card Number"
                        class="form-input"
                        id="card"
                    />
                </div>
                <div class="w-full">
                    <input
                        type="text"
                        placeholder="Name on Card"
                        class="form-input"
                        id="name"
                    />
                </div>
                <div class="w-full">
                    <input
                        type="number"
                        placeholder="Expiration date (MM/YY)"
                        class="form-input"
                        id="expiration_date"
                    />
                </div>
                <div class="w-full">
                    <input
                        type="number"
                        placeholder="Security code"
                        class="form-input"
                        id="code"
                    />
                </div>
            </div>
        </div>
    </div>
    <div class="flex flex-col items-center justify-between pt-8 sm:flex-row sm:pt-12">
        <a href="/cart" class="group mb-3 flex items-center font-hk text-sm text-secondary transition-colors hover:text-primary group-hover:font-bold sm:mb-0">
            <i
                class="bx bx-chevron-left -mb-1 pr-2 text-2xl text-secondary transition-colors group-hover:text-primary">
            </i>
            Return to Cart
        </a>
        <button type="submit" class="btn btn-primary">{{ __('Select') }}</button>
    </div>
</form>
