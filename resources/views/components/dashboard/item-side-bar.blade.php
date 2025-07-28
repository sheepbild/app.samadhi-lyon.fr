<div class="mt-8 bg-grey-light sm:w-2/3 md:w-1/2 lg:mt-0 lg:w-1/3 items-start">
    <div class="p-3">
        <h3 class="font-hkbold pb-3 text-center text-2xl text-secondary sm:text-left">
            {{ __('Votre réservation') }}
        </h3>
        <p class="font-hkbold text-center uppercase text-secondary sm:text-left">
            {{ __('RENDEZ-VOUS') }}
        </p>
        <div class="mt-5 mb-8">
            @foreach(auth()->user()->pendingCarts as $item)
                <div class="mb-5 flex items-center">
                    <div class="relative mr-3 w-20 sm:pr-0">
                        <div class="flex h-20 items-center justify-center rounded">
                            <img
                                @if($item->event->discipline->image)
                                    src="{{ env('MANAGER_URL') .'/storage/'. $item->event->discipline->image }}"
                                @else
                                    src="/assets/img/banner-8.webp"
                                @endif
                                alt="{{ $item->event->discipline->title }}"
                                class="h-16 w-16 object-cover object-center"
                            />
                        </div>
                    </div>
                    <p class="font-hk text-secondary">
                        {{ $item->event->discipline->title }}<br>
                        le {{ Illuminate\Support\Carbon::parse($item->event->start)->format('d/m/Y') .' à '. Illuminate\Support\Carbon::parse($item->event->start)->format('H:i') }}
                        ({{ Illuminate\Support\Carbon::parse($item->event->start)->since() }})<br>
                        avec {{ $item->event->discipline->prof->name }}
                    </p>
                    <button type="submit">
                        <i
                            class="bx bx-pencil cursor-pointer text-xl text-grey-darkest"
                        ></i>
                    </button>
                    <form method="POST" action="/cart/{{$item->id}}/cancel">
                        @csrf
                        <input
                            type="hidden"
                            name="cart_id"
                            value="{{$item->id}}"
                        />
                        <button type="submit">
                            <i
                                class="bx bx-x cursor-pointer text-2xl text-grey-darkest sm:text-3xl"
                            ></i>
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
        <div class="mb-12 pt-4">
            <p class="font-hkbold pt-1 pb-2 text-secondary">{{ __('Total de la réservation') }}</p>
            @foreach(App\Repositories\CartRepository::getCartBookletNeeded() as $bk_title=>$bk)
                <div class="flex justify-between pb-1">
                    <span class="font-hk text-secondary">{{ $bk_title }}</span>
                    <span class="font-hk text-secondary">x{{ $bk }}</span>
                </div>
            @endforeach
            <div class="flex justify-between border-b border-grey-darker pb-1">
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

        @if(auth()->user()->pendingCarts->count() && str_contains(url()->current(), 'step_1'))
            <a
                href="{{ auth()->user()->street && auth()->user()->city && auth()->user()->country && auth()->user()->zip_code ? route('cart.step_3') : route('cart.step_2') }}"
                class="btn btn-primary w-full"
            >
                {{ __('Procéder à la réservation') }}
            </a>
        @endif
    </div>
</div>
