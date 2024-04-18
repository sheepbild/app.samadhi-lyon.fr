<div class="flex flex-wrap items-center">

    <a href="{{ route('cart') }}"
       class="transition-all border-b border-transparent hover:border-primary text-sm text-secondary hover:text-primary font-hk">
        {{ __('Cart') }}
    </a>
    <i class="bx bx-chevron-right text-sm text-secondary px-2"></i>

    <a href="/cart/customer-info"
       class="transition-all border-b border-transparent hover:border-primary text-sm text-secondary hover:text-primary font-hk">
        {{ __('Customer information') }}
    </a>
    <i class="bx bx-chevron-right text-sm text-secondary px-2"></i>

    <a href="/cart/events-detail"
       class="transition-all border-b border-transparent hover:border-primary text-sm text-secondary hover:text-primary font-hk">
        {{ __('Shipping method') }}
    </a>
    <i class="bx bx-chevron-right text-sm text-secondary px-2"></i>

    <a href="/cart/payment-method"
       class="transition-all border-b border-transparent hover:border-primary text-sm text-secondary hover:text-primary font-hk">
        {{ __('Payment method') }}
    </a>
    <i class="bx bx-chevron-right text-sm text-transparent px-2"></i>

</div>
