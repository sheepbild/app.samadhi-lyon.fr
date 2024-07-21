@if(auth()->check())
    <div class="mt-2 md:mt-2">
        <h1
            class="text-center font-hk text-xl font-medium text-secondary sm:text-left md:text-2xl"
        >
            Informations client
        </h1>
        <p class="pt-2 font-hk text-secondary">
            L'adresse et l'email figureront sur votre facture.
        </p>
        <div
            class="rounded border border-grey-darker px-4 py-3 sm:px-5 mt-6"
        >
            <div class="flex border-b border-grey-dark pb-2">
                <div class="w-1/5">
                    <p class="font-hk text-secondary">{{ __('Email') }}</p>
                </div>
                <div class="w-3/5">
                    <p class="font-hk text-secondary">{{ auth()->user()->email }}</p>
                </div>
            </div>
            <div class="flex border-b border-grey-dark pt-2 pb-2">
                <div class="w-1/5">
                    <p class="font-hk text-secondary">{{ __('Address') }}</p>
                </div>
                <div class="w-3/5">
                    <p class="font-hk text-secondary">{{ auth()->user()->street }}, {{ auth()->user()->city }} {{ auth()->user()->zip_code }} {{ auth()->user()->country }}</p>
                </div>
                <div class="w-1/5 text-right">
                    <div style="width:20px; height:20px; margin-left:auto;">
                        <a href="/cart/step_2" class="font-hk text-primary underline mt-2">
                            @svg('far-edit')
                        </a>
                    </div>
                </div>
            </div>
            <div class="flex pt-2">
                <div class="w-1/5">
                    <p class="font-hk text-secondary">{{__('Type')}}</p>
                </div>
                <p class="font-hk text-secondary">{{ __(auth()->user()->account_status) }}</p>
            </div>
        </div>
    </div>
@endif
