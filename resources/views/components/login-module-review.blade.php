<div class="container mt-12"> {{-- TODO : Make login working (take exemple on real login page) --}}
    <div
        class="bg-cover bg-center bg-no-repeat"
        style="background-image: url(/assets/img/bg-cta.png)"
    >
        <div class="py-16 text-center md:py-20">
            <h3 class="font-butler text-3xl tracking-wide text-white sm:text-4xl">
                {{ __('Hey! What are you waiting to login?') }}
            </h3>
            <p class="px-6 pt-3 font-hk text-lg text-white sm:text-xl">
                 {{ __('Login now to add a review') }}
            </p>
            <form class="pt-10 sm:pt-12">
                <div
                    class="mx-auto flex w-5/6 flex-col items-center justify-center sm:w-3/4 sm:flex-row lg:w-3/5 xl:w-1/2"
                >
                    <label for="cta_email" class="relative block h-0 w-0 overflow-hidden"
                    >{{ __('Email') }}</label
                    >
                    <input
                        type="email"
                        name="cta_email"
                        id="cta_email"
                        placeholder="{{ __('Enter your email') }}"
                        class="mr-2 form-input border-white bg-transparent text-sm uppercase text-white placeholder-grey-dark"
                    />
                    <input
                        type="email"
                        name="cta_email"
                        id="cta_email"
                        placeholder="{{ __('Enter your password') }}"
                        class="form-input border-white bg-transparent text-sm uppercase text-white placeholder-grey-dark"
                    />
                </div>
                <div class="flex">
                    <button
                        type="button"
                        class="btn btn-primary mt-4 w-full sm:mt-3 sm:mt-0 sm:w-auto"
                        aria-label="Subscribe button"
                    >
                        {{ __('CONNECTION') }}
                    </button>
                    <div>
                        <a
                            href="/collection-grid" {{-- Redirect to "description" tab with an ancre --}}
                        class="ml-2 group flex items-center border-b border-primary pt-1 font-hk text-sm text-primary transition-colors hover:border-primary-light sm:pt-0"
                        >
                            {{ __('Show more') }}
                            <i
                                class="bx bx-chevron-right pl-3 pt-2 text-xl text-primary transition-colors group-hover:text-primary-light"
                            ></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
