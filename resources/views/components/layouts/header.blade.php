<div class="container relative">
    <div class="relative z-50 py-6 shadow-xs lg:py-10">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <div class="block lg:hidden">
                    <i
                        class="bx bx-menu text-4xl text-primary"
                        @click="mobileMenu = !mobileMenu"
                    ></i>
                </div>

                {{--<a
                    href="#"
                    class="group ml-2 hidden cursor-pointer rounded-full border-2 border-transparent p-2 transition-colors hover:border-primary focus:outline-none sm:ml-3 sm:p-4 md:ml-5 lg:mr-8 lg:block"
                >
                    <img
                        src="/assets/img/icons/icon-search.svg"
                        class="block h-5 w-5 group-hover:hidden sm:h-6 sm:w-6 md:h-8 md:w-8"
                        alt="icon search"
                    />
                    <img
                        src="/assets/img/icons/icon-search-hover.svg"
                        class="hidden h-5 w-5 group-hover:block sm:h-6 sm:w-6 md:h-8 md:w-8"
                        alt="icon search hover"
                    />
                </a>--}}

                <button
                    @click="mobileSearch = !mobileSearch"
                    class="hidden group ml-2 block cursor-pointer rounded-full border-2 border-transparent p-2 transition-colors hover:border-primary focus:outline-none sm:ml-3 sm:p-4 md:ml-5 lg:mr-8 lg:hidden"
                >
                    <img
                        src="/assets/img/icons/icon-search.svg"
                        class="block h-5 w-5 group-hover:hidden sm:h-6 sm:w-6 md:h-8 md:w-8"
                        alt="icon search"
                    />
                    <img
                        src="/assets/img/icons/icon-search-hover.svg"
                        class="hidden h-5 w-5 group-hover:block sm:h-6 sm:w-6 md:h-8 md:w-8"
                        alt="icon search hover"
                    />
                </button>

                <div class="sm:col-span-3 {{ optional(auth()->user())->hasRole('Administrateur') ? '' : 'hidden' }}">
                    <form class="mt-2" method="POST" action="{{ route('lang.switch') }}">
                        @csrf
                        <select onchange="this.form.submit()" id="lang" name="lang" autocomplete="country-name" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                            <option @if(session('lang') == 'fr') selected @endif>FR</option>
                            <option @if(session('lang') == 'en') selected @endif>EN</option>
                        </select>
                    </form>
                </div>
                {{--<a
                    href="/account/wishlist"
                    class="group hidden rounded-full border-2 border-transparent p-2 transition-all hover:border-primary sm:p-4 lg:block"
                >
                    <img
                        src="/assets/img/icons/icon-heart.svg"
                        class="block h-5 w-5 group-hover:hidden sm:h-6 sm:w-6 md:h-8 md:w-8"
                        alt="icon heart"
                    />
                    <img
                        src="/assets/img/icons/icon-heart-hover.svg"
                        class="hidden h-5 w-5 group-hover:block sm:h-6 sm:w-6 md:h-8 md:w-8"
                        alt="icon heart hover"
                    />
                </a>--}}
            </div>
            <a href="/">
                <img
                    src="/assets/img/logos/logo.png"
                    class="h-auto w-28 sm:w-48"
                    alt="logo"
                />
            </a>
            <div class="flex items-center">
                <a
                    href="{{ route('dashboard.account') }}"
                    class="group rounded-full border-2 border-transparent p-2 transition-all hover:border-secondary sm:p-4"
                >
                    <img
                        src="/assets/img/icons/icon-user.svg"
                        class="block h-5 w-5 group-hover:hidden sm:h-6 sm:w-6 md:h-8 md:w-8"
                        alt="icon user"
                    />
                    <img
                        src="/assets/img/icons/icon-user-hover.svg"
                        class="hidden h-5 w-5 group-hover:block sm:h-6 sm:w-6 md:h-8 md:w-8"
                        alt="icon user hover"
                    />
                </a>

                <a
                    href="{{ route('cart') }}"
                    class="relative group ml-2 hidden rounded-full border-2 border-transparent p-2 transition-all hover:border-secondary sm:ml-3 sm:p-4 md:ml-5 lg:ml-8 lg:block"
                >
                    <img
                        src="/assets/img/icons/icon-cart.svg"
                        class="block h-5 w-5 group-hover:hidden sm:h-6 sm:w-6 md:h-8 md:w-8"
                        alt="icon cart"
                    />
                    <img
                        src="/assets/img/icons/icon-cart-hover.svg"
                        class="hidden h-5 w-5 group-hover:block sm:h-6 sm:w-6 md:h-8 md:w-8"
                        alt="icon cart hover"
                    />
                    <span style="z-index:300;" id="pendingCartsCount" class="bg-white top-0 right-0 absolute inline-flex items-center rounded-md px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">
                        @if(auth()->user() && auth()->user()->pendingCarts->count())
                            {{ auth()->user()->pendingCarts->count() }}
                        @endif
                    </span>
                </a>

                @push('scripts')
                    <script>
                        function updateCart() {
                            $.ajax({
                                url: '/cart/update_pending_cart',  // Update this URL to match your route
                                type: "POST",
                                success: function(data) {
                                    $('#pendingCartsCount').text(data)
                                },
                                error: function(error) {
                                    reject(error);
                                }
                            });
                        }

                        $(document).ready(function() {
                            updateCart();
                        })
                    </script>
                @endpush

                <span
                    @click="mobileCart = !mobileCart"
                    class="group ml-2 block rounded-full border-2 border-transparent p-2 transition-all hover:border-secondary sm:ml-3 sm:p-4 md:ml-5 lg:ml-8 lg:hidden"
                >
          <img
              src="/assets/img/icons/icon-cart.svg"
              class="block h-5 w-5 group-hover:hidden sm:h-6 sm:w-6 md:h-8 md:w-8"
              alt="icon cart"
          />
          <img
              src="/assets/img/icons/icon-cart-hover.svg"
              class="hidden h-5 w-5 group-hover:block sm:h-6 sm:w-6 md:h-8 md:w-8"
              alt="icon cart hover"
          />
        </span>
            </div>
            <div class="hidden">
                <i
                    class="bx bx-menu text-3xl text-primary"
                    @click="mobileMenu = true"
                ></i>
            </div>
        </div>
        <x-layouts.menu></x-layouts.menu>
    </div>
</div>

<x-layouts.mobile-menu></x-layouts.mobile-menu>
