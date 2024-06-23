@props(["items"])
<div class="mt-8 bg-grey-light sm:w-2/3 md:w-1/2 lg:mt-0 lg:w-1/3">
    <div class="p-8">
        <h3 class="font-hkbold pb-3 text-center text-2xl text-secondary sm:text-left">
            {{ __('Your Order') }}
        </h3>
        <p class="font-hkbold text-center uppercase text-secondary sm:text-left">
            {{ __('PRODUCTS') }}
        </p>
        <div class="mt-5 mb-8">
            @foreach($items as $item)
                <div class="mb-5 flex items-center">
                    <div class="relative mr-3 w-20 sm:pr-0">
                        <div class="flex h-20 items-center justify-center rounded">
                            <img
                                src="https://manager.samadhi-lyon.fr/storage/{{ $item->event->discipline->image }}"
                                alt="Beautiful Brown image"
                                class="h-16 w-12 object-cover object-center"
                            />
                        </div>
                    </div>
                    <p class="font-hk text-secondary">
                        {{ $item->event->discipline->title }}<br>
                        le {{ Illuminate\Support\Carbon::parse($item->event->start)->format('d/m/Y') .' à '. Illuminate\Support\Carbon::parse($item->event->start)->format('H:i') }}
                        ({{ Illuminate\Support\Carbon::parse($item->event->start)->since() }})<br>
                        avec {{ $item->event->discipline->prof->name }}
                    </p>
                </div>
             @endforeach
        </div>
        <div class="mb-12 pt-4">
            <p class="font-hkbold pt-1 pb-2 text-secondary">{{ __('Cart Total') }}</p>
            <div class="flex justify-between border-b border-grey-darker pb-1">
                <span class="font-hk text-secondary">{{ __('Subtotal') }}</span>
                <span class="font-hk text-secondary">{{ App\Repositories\CartRepository::getCartBookletNeeded()['yoga'] }} {{ __('Yoga Booklet') }}</span>
            </div>
            @if(isset($coupon))
                <div
                    class="flex justify-between border-b border-grey-darker pt-2 pb-1"
                >
                    <span class="font-hk text-secondary">{{ __('Coupon applied') }}</span>
                    <span class="font-hk text-secondary">1 {{ __('Yoga Booklet') }}</span>
                </div>
            @endif
            {{--
            <div
                class="flex justify-between border-b border-grey-darker pt-2 pb-1"
            >
                <span class="font-hk text-secondary">{{ __('Active booklets') }}</span>
                <span class="font-hk text-secondary">{{ \App\Models\Booklet::orderByDesc('title')->first()->title }}</span>
            </div>
            --}}
            <div class="flex justify-between pt-3">
                <span class="font-hkbold text-secondary">Total</span>
                <span class="font-hkbold text-secondary">{{ count($items) }} {{ __('Yoga Booklet') }}</span>
            </div>
        </div>
{{--        <div class="flex justify-between border-b border-grey-darker py-3">--}}
{{--            <span class="font-hk leading-none text-secondary">Coupon apply</span>--}}
{{--            <span class="font-hk leading-none text-secondary">-$36</span>--}}
{{--        </div>--}}
{{--        <div class="flex justify-between py-3">--}}
{{--            <span class="font-hkbold leading-none text-secondary">{{ __('Total') }}</span>--}}
{{--            <span class="font-hkbold leading-none text-secondary">$200</span>--}}
{{--        </div>--}}
    </div>

</div>
