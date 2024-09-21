<div class="flex flex-wrap items-center">

    <a href="{{ route('cart.step_1') }}"
       class="transition-all border-b border-transparent hover:border-primary text-sm text-secondary hover:text-primary font-hk">
        {{ __('Résumé de la réservation') }}
    </a>
    <i class="bx bx-chevron-right text-sm text-secondary px-2"></i>

    <a href="/cart/step_2"
       class="transition-all border-b border-transparent hover:border-primary text-sm text-secondary hover:text-primary font-hk">
        {{ __('Customer information') }}
    </a>

    <i class="bx bx-chevron-right text-sm text-secondary px-2"></i>

    <a
       class="transition-all border-b border-transparent hover:border-primary text-sm text-secondary hover:text-primary font-hk">
        {{ __('Validation') }}
    </a>
    <i class="bx bx-chevron-right text-sm text-transparent px-2"></i>

</div>
