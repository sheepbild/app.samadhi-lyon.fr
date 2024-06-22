@props(['paymentMode', 'booklets'])
<form method="POST" action="/cart/{{auth()->user()->id}}/checkout" id="form">
    @csrf
    <div class="mt-6 rounded border border-grey-darker px-4 py-3 sm:px-5">
        <h1 class="text-primary py-2 text-lg">Recommandés</h1>
        @foreach($booklets['yoga'] as $booklet)
            <div class="flex justify-between border-t border-grey-dark py-2 booklet-item">
                <div class="flex items-center">
                    <div
                        class="flex justify-center"
                        x-data="{ productQuantity: {{ $booklet['count'] }} }"
                    >
                        <input
                            type="number"
                            id="nb_booklet_{{ $booklet['id'] }}"
                            name="nb_booklet_{{ $booklet['id'] }}"
                            class="form-quantity form-input w-16 rounded-r-none py-0 px-2 text-center"
                            x-model="productQuantity"
                        />
                        <input
                            type="number"
                            id="price_booklet_{{ $booklet['id'] }}"
                            name="price_booklet_{{ $booklet['id'] }}"
                            class="hidden price_booklet_input"
                            value="{{ $booklet['price_ttc'] }}"
                        />
                        <div class="flex flex-col">
                        <span
                            class="flex-1 cursor-pointer rounded-tr border border-l-0 border-grey-darker bg-white px-1 booklet_nav_buttons"
                            @if($booklet['using_nb'])
                                @click="productQuantity < {{ $booklet['using_nb'] }} ? productQuantity++ : productQuanity = {{ $booklet['using_nb'] }}"
                            @else
                                @click="productQuantity++"
                            @endif
                        >
                            <i class="bx bxs-up-arrow pointer-events-none text-xs text-primary"></i>
                        </span>
                            <span
                                class="flex-1 cursor-pointer rounded-br border border-t-0 border-l-0 border-grey-darker bg-white px-1 booklet_nav_buttons"
                                @click="productQuantity > 0 ? productQuantity-- : productQuanity = 0"
                            >
                            <i class="bx bxs-down-arrow pointer-events-none text-xs text-primary"></i>
                        </span>
                        </div>
                    </div>
                    <label class="ml-3 font-hk text-secondary" for="{{$booklet['id']}}">
                        {{ $booklet['title'] }} ({{ $booklet['object_type'] }})
                        @if($booklet['discount'])
                            <span class="ml-2 inline-flex items-center bg-white rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">
                                {{ $booklet['discount'] }} % OFFERTS !
                            </span>
                        @endif
                    </label>
                </div>
                <div class="flex items-center">
                    <label class="ml-3 font-hk text-primary" for="{{ $booklet['price_ttc']}}">
                        {{ __('Price') }}: {{ $booklet['price_ttc'] }}€
                    </label>
                </div>
            </div>
        @endforeach
        <div class="flex justify-between border-t border-grey-dark py-2">
            <div class="flex items-center">
                <label class="ml-3 font-hk text-secondary">
                    <strong>Total : </strong>
                </label>
            </div>
            <div class="flex items-center">
                <label class="ml-3 font-hk text-primary" for="{{ $booklet['price_ttc'] }}">
                    {{ __('Total') }}: <span id="sumResult">[...]</span> €
                </label>
            </div>
        </div>
    </div>
    <!--/ Card Payment -->
    {{--<div class="mt-6 rounded border border-grey-darker px-4 py-3 sm:px-5">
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
    </div>--}}
    <div class="flex flex-col items-center justify-between pt-8 sm:flex-row sm:pt-12">
        <a href="/cart" class="group mb-3 flex items-center font-hk text-sm text-secondary transition-colors hover:text-primary group-hover:font-bold sm:mb-0">
            <i
                class="bx bx-chevron-left -mb-1 pr-2 text-2xl text-secondary transition-colors group-hover:text-primary">
            </i>
            {{ __('Return to Cart') }}
        </a>
        <button type="submit" id="submit-button" class="btn btn-primary">{{ __('Proceed with payment') }}</button>
    </div>
</form>

@push('scripts')
    <script>
        function calculateTotal() {
            var total = 0;
            var bookletItems = document.querySelectorAll('.booklet-item');

            bookletItems.forEach(function(bookletItem) {
                var quantity = bookletItem.querySelector('.form-quantity').value;
                var price = bookletItem.querySelector('.price_booklet_input').value;

                total += quantity * price;
            });

            $('#sumResult').text(total);
        }

        $(document).ready(function() {
            calculateTotal();

            $('.form-quantity').on('change', function() { calculateTotal() });
            $('.booklet_nav_buttons').on('click', function() { calculateTotal() });
        });
    </script>
@endpush
