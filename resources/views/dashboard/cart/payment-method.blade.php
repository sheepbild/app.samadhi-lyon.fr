@extends('layouts.app')

@section('content')
    <div><!-- unibeautify:enable -->

        <div class="container border-t border-grey-dark">
            <div
                class="flex flex-col items-center justify-between pt-10 pb-16 sm:pt-12 sm:pb-20 lg:flex-row lg:pb-24"
            >
                <div class="lg:w-2/3 lg:pr-16 xl:pr-20">
                    <x-dashboard.cart-breadcrumb />
                    <div
                        class="mt-10 rounded border border-grey-darker px-4 py-3 sm:px-5 md:mt-12"
                    >
                        <div class="flex border-b border-grey-dark pb-2">
                            <div class="w-1/5">
                                <p class="font-hk text-secondary">{{ __('Contact') }}</p>
                            </div>
                            <div class="w-3/5">
                                <p class="font-hk text-secondary">{{ auth()->user()->email }}</p>
                            </div>
                            <div class="w-1/5 text-right">
                                <a href="/cart/customer-info" class="font-hk text-primary underline">
                                    {{__('Change')}}
                                </a>
                            </div>
                        </div>
                        <div class="flex border-b border-grey-dark pt-2 pb-2">
                            <div class="w-1/5">
                                <p class="font-hk text-secondary">{{ __('Billing address') }}</p>
                            </div>
                            <div class="w-3/5">
                                <p class="font-hk text-secondary">{{ auth()->user()->street }}, {{ auth()->user()->city }} {{ auth()->user()->zip_code }} {{ auth()->user()->country }}</p>
                            </div>
                            <div class="w-1/5 text-right">
                                <a href="/cart/customer-info" class="font-hk text-primary underline">
                                    {{__('Change')}}
                                </a>
                            </div>
                        </div>
                        <div class="flex pt-2">
                            <div class="w-1/5">
                                <p class="font-hk text-secondary">{{__('Type')}}</p>
                            </div>
                            <p class="font-hk text-secondary">{{ __(auth()->user()->account_status) }}</p>
                        </div>
                    </div>
                    <div class="pt-8 md:pt-10">
                        <h1
                            class="text-center font-hk text-xl font-medium text-secondary sm:text-left md:text-2xl"
                        >
                            {{ __('Select one or multiple booklet collections') }}
                        </h1>
                        <p class="pt-2 font-hk text-secondary">
                            {{ __('All transactions are secure and encrypted') }}
                        </p>
                        @if(!$paymentMode)
                            <x-dashboard.reservation-form :booklets="$booklets"/>
                        @else
                            <x-dashboard.payment-form :paymentMode="$paymentMode" :booklets="$booklets_calculated"/>
                        @endif
                    </div>
                </div>
                <x-dashboard.item-side-bar :items="auth()->user()->pendingCarts"/>
            </div>
        </div>
        <x-login-module></x-login-module>
    </div>
@endsection
@push('scripts')
    <script src="https://js.stripe.com/v3"></script>
    <script>
        const stripe = Stripe(" {{ env('STRIPE_KEY') }} ");

        const appearance = { /* appearance */ };
        const options = { /* options */ };
        const elements = stripe.elements(options, appearance);
        const cardElement = elements.create('card', elements)

        cardElement.mount('#card-element');

        const cardButton = document.getElementById('submit-button');

        cardButton.addEventListener('click', async(e) => {
            e.preventDefault();

            const { paymentMethod, error } = await stripe.createPaymentMethod('card', cardElement);

            if(error) {
                console.log(error);
                alert('erreur', error);
            } else {
                document.getElementById('payment_method').value = paymentMethod.id
            }

            document.getElementById('form').submit();
        })
    </script>
@endpush


