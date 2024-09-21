@props(['booklets_needed','booklets_active'])
<form method="POST" action="/cart/checkout" id="form">
    @csrf
    <h1
        class="text-center font-hk text-xl font-medium text-secondary sm:text-left md:text-2xl"
    >
        Réservation
    </h1>
    <p class="pt-2 font-hk text-secondary">
        Récapitulatif de votre commande et des carnets à débiter
    </p>
    @php $ok = true; @endphp
    @foreach($booklets_needed as $b_title => $b)
        @php
            $filtered = $booklets_active->filter(function ($item, $key) use ($b_title) {
                return str_contains($key, $b_title);
            });

            // If you want to get the first match
            $ub = $filtered->first();
        @endphp
        <div class="mt-6 rounded border border-grey-darker px-4 py-3 sm:px-5 {{ !$ub ? 'bg-primary-lightest' : '' }}">
            <h1 class="text-primary py-2 text-lg">{{ $b_title }}</h1>
            <div class="flex justify-between border-t border-grey-dark py-2 booklet-item">
                <div class="flex items-center">
                    <label class="font-hk text-secondary">
                        @if($ub)
                            Actifs : {{ $ub['total_sessions_left'] }}
                        @else
                            Aucun carnet actif !
                        @endif
                    </label>
                </div>
                <div class="flex items-center">
                    <label class="ml-3 font-hk text-primary" for="">
                        -{{ $b }}
                    </label>
                </div>
            </div>
            <div class="flex justify-between border-t border-grey-dark py-2">
                <div class="flex items-center">
                    <label class="font-hk text-secondary">
                        <strong>Solde après réservation : </strong>
                    </label>
                </div>
                <div class="flex items-center">
                    <label class="ml-3 font-hk text-primary inline-flex" for="">
                        {{ __('Total') }}:
                        @if($ub)
                            @php $total = $ub['total_sessions_left'] - $b @endphp
                        @else
                            @php $total = - $b @endphp
                        @endif
                        {{ $total }}
                        @php
                            if($total < 0)
                                $ok = false;
                        @endphp &nbsp;
                        @if($total < 0)
                            @svg('css-danger')
                        @else
                            @svg('css-check-o')
                        @endif
                    </label>
                </div>
            </div>
        </div>
    @endforeach
    <div class="flex flex-col items-center justify-between pt-8 sm:flex-row sm:pt-12">
        @if(str_contains(url()->current(), 'step'))
            <a href="/cart/step_1" class="group mb-3 flex items-center font-hk text-sm text-secondary transition-colors hover:text-primary group-hover:font-bold sm:mb-0">
                <i
                    class="bx bx-chevron-left -mb-1 pr-2 text-2xl text-secondary transition-colors group-hover:text-primary">
                </i>
                {{ __('Return to Cart') }}
            </a>
        @endif
        @if($ok)
            <input type="hidden" name="consume_booklets" value="true">
            <button type="submit" id="submit-button" class="btn btn-primary">{{ __('Valider la réservation') }}</button>
        @else
            <input type="hidden" name="pay_cart" value="true">
            <button type="submit" id="submit-button" class="btn btn-primary">{{ __('Acheter les carnets manquants') }}</button>
        @endif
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
