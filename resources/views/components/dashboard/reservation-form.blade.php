<form method="POST" action="{{auth()->user()->id}}/reservation">
    @csrf
    <div class="mt-6 rounded border border-grey-darker px-4 py-3 sm:px-5">
        <p class="font-hkbold text-lg text-secondary">{{ __('Booklets') }}</p>
        <div class="pt-4">
            @foreach(auth()->user()->active_user_booklets as $ub)
                <div class="flex justify-between border-t border-grey-dark py-2">
                    <div class="flex items-center">
                        <input
                            type="radio"
                            class="form-radio"
                            id="{{ $ub->id }}"
                            name="booklet"
                            value="{{ $ub->id }}"
                        />
                        <label for="{{ $ub->id }}" class="ml-3 font-hk text-secondary">
                            {{ $ub->booklet->title }},
                        </label>
                        <span class="ml-3 font-hk text-primary">
                            {{ __('Expiration') }} : {{ \Carbon\Carbon::parse($ub->expired_at)->since() }},
                        </span>
                        <span class="ml-3 font-hk text-primary">
                            {{ __('Quantité restante') }} : {{ $ub->sessions_left .'/'. $ub->sessions_total }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="flex flex-col items-center justify-between pt-8 sm:flex-row sm:pt-12">
        <a href="/cart" class="group mb-3 flex items-center font-hk text-sm text-secondary transition-colors hover:text-primary group-hover:font-bold sm:mb-0">
            <i
                class="bx bx-chevron-left -mb-1 pr-2 text-2xl text-secondary transition-colors group-hover:text-primary">
            </i>
            {{ __('Return to Cart') }}
        </a>
        <button type="submit" class="btn btn-primary">{{ __('Select') }}</button>
    </div>
</form>
