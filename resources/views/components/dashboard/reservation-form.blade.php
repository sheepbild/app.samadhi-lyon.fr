@props(['booklets'])
<form method="POST" action="{{auth()->user()->id}}/reservation">
    @csrf
    <div class="mt-6 rounded border border-grey-darker px-4 py-3 sm:px-5">
        <p class="font-hkbold text-lg text-secondary">{{ __('Booklets') }}</p>
        <div class="pt-4">
            @foreach(auth()->user()->user_booklets as $ub)
                <div class="flex justify-between border-t border-grey-dark py-2">
                    <div class="flex items-center">
                        <input
                            type="radio"
                            class="form-radio"
                            id="{{ $ub->id }}"
                            name="booklet"
                            value="{{ $ub->id }}"
                        />
                        <p class="ml-3 font-hk text-secondary">
                            {{ $ub->booklet->title }},
                        </p>
                        <p class="ml-3 font-hk text-primary">
                            {{ __('Expiration') }} : {{ \Carbon\Carbon::parse($ub->expired_at)->since() }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</form>
