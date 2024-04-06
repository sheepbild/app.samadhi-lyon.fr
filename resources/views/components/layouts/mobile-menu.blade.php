<div
    class="pointer-events-none fixed inset-x-0 z-50 pt-20 opacity-0 transition-all md:top-28"
    :class="{ 'opacity-100 pointer-events-auto': mobileMenu }"
>
    <div
        class="absolute left-0 top-0 z-40 w-full bg-white px-6 shadow-sm sm:w-1/2"
    >
        <a
            href="/"
            class="block w-full cursor-pointer border-b border-grey-dark py-3 font-hk font-medium text-secondary"
        >Home
        </a>
        <a
            href="/account/wishlist.html"
            class="block w-full cursor-pointer border-b border-grey-dark py-3 font-hk font-medium text-secondary"
        >Wishlist
        </a>
        <div
            class="block w-full border-b border-grey-dark py-3"
            x-data="{
                isParentAccordionOpen: false
            }"
        >
            <div
                class="flex items-center justify-between"
                @click="isParentAccordionOpen = !isParentAccordionOpen"
            >
        <span
            class="block font-hk font-medium transition-colors"
            :class="isParentAccordionOpen ? 'text-primary' : 'text-secondary'"
        >Collections</span
        >
                <i
                    class="bx text-xl text-secondary"
                    :class="isParentAccordionOpen ? 'bx-chevron-down' : 'bx-chevron-left'"
                ></i>
            </div>
            <div
                class="transition-all"
                :class="isParentAccordionOpen ? 'max-h-infinite' : 'max-h-0 overflow-hidden'"
            >
                <div
                    x-data="{
                    isAccordionOpen: false
                }"
                >
                    <div
                        class="flex items-center pt-3"
                        @click="isAccordionOpen = !isAccordionOpen"
                    >
                        <i
                            class="bx pr-3 text-xl transition-colors"
                            :class="isAccordionOpen ? 'bx-chevron-down text-secondary' : 'bx-chevron-right text-grey-darkest'"
                        ></i>
                        <a
                            href="/collection-grid.html"
                            class="font-hk font-medium transition-colors"
                            :class="isAccordionOpen ? 'text-primary' : 'text-grey-darkest'"
                        >Men's Fashion</a
                        >
                    </div>
                    <div
                        class="pl-12 transition-all"
                        :class="isAccordionOpen ? 'max-h-infinite' : 'max-h-0 overflow-hidden'"
                    >
                        <a
                            href="/collection-grid.html"
                            class="mt-2 block font-hk font-medium text-secondary"
                        >T-Shirts</a
                        >
                        <a
                            href="/collection-grid.html"
                            class="mt-2 block font-hk font-medium text-secondary"
                        >Shirts</a
                        >
                        <a
                            href="/collection-grid.html"
                            class="mt-2 block font-hk font-medium text-secondary"
                        >Men’s Bags</a
                        >
                        <a
                            href="/collection-grid.html"
                            class="mt-2 block font-hk font-medium text-secondary"
                        >Travel Essentials</a
                        >
                    </div>
                </div>
                <div class="flex items-center pt-3">
                    <i class="bx bx-chevron-right pr-3 text-xl text-grey-darkest"></i>
                    <a
                        href="/collection-grid.html"
                        class="font-hk font-medium text-grey-darkest"
                    >Women's Fashion</a
                    >
                </div>
                <div class="flex items-center pt-3">
                    <i class="bx bx-chevron-right pr-3 text-xl text-grey-darkest"></i>
                    <a
                        href="/collection-grid.html"
                        class="font-hk font-medium text-grey-darkest"
                    >Baggage</a
                    >
                </div>
                <div class="flex items-center pt-3">
                    <i class="bx bx-chevron-right pr-3 text-xl text-grey-darkest"></i>
                    <a
                        href="/collection-grid.html"
                        class="font-hk font-medium text-grey-darkest"
                    >Camp</a
                    >
                </div>
                <div class="flex items-center pt-3">
                    <i class="bx bx-chevron-right pr-3 text-xl text-grey-darkest"></i>
                    <a
                        href="/collection-grid.html"
                        class="font-hk font-medium text-grey-darkest"
                    >Personal Care</a
                    >
                </div>
                <div class="flex items-center pt-3">
                    <i class="bx bx-chevron-right pr-3 text-xl text-grey-darkest"></i>
                    <a
                        href="/collection-grid.html"
                        class="font-hk font-medium text-grey-darkest"
                    >Backpacks</a
                    >
                </div>
                <div class="flex items-center pt-3">
                    <i class="bx bx-chevron-right pr-3 text-xl text-grey-darkest"></i>
                    <a
                        href="/collection-grid.html"
                        class="font-hk font-medium text-grey-darkest"
                    >Pullovers</a
                    >
                </div>
            </div>
        </div>
        <a
            href="/about.html"
            class="block w-full cursor-pointer border-b border-grey-dark py-3 font-hk font-medium text-secondary"
        >About
        </a>
        <a
            href="/contact#faq"
            class="block w-full cursor-pointer border-b border-grey-dark py-3 font-hk font-medium text-secondary"
        >FAQ
        </a>
        <a
            href="/blog.html"
            class="block w-full cursor-pointer border-b border-grey-dark py-3 font-hk font-medium text-secondary"
        >Blog
        </a>
        <a
            href="/contact.html"
            class="block w-full cursor-pointer border-b border-grey-dark py-3 font-hk font-medium text-secondary"
        >Contact
        </a>
        <div class="my-8">
            <a
                href="/login"
                class="btn btn-primary mb-4 w-full"
                aria-label="Login button"
            >Login Account</a
            >

            <a
                href="/register"
                class="block pl-3 text-center font-hk text-secondary underline md:text-lg"
            >Create your account</a
            >
        </div>
    </div>
</div>

<div
    class="pointer-events-none absolute inset-x-0 top-20 z-50 opacity-0 lg:top-28"
    :class="{ 'opacity-100 pointer-events-auto': mobileSearch }"
>
    <div class="container">
        <div class="z-10 w-full rounded bg-white shadow-sm sm:w-1/2 lg:w-1/4">
            <form
                action="/search"
                class="flex items-center rounded-md border border-grey-dark px-4 py-3"
            >
                <input
                    type="text"
                    name="search"
                    class="w-full border-grey-dark font-hk font-medium text-secondary placeholder-grey-darkest outline-none focus:border-primary focus:outline-none focus:ring focus:ring-primary"
                    placeholder="Search for a product"
                />
                <button
                    class="flex items-center focus:border-transparent focus:outline-none"
                >
                    <i class="bx bx-search ml-4 text-xl text-primary"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<div
    class="pointer-events-none absolute inset-x-0 z-50 opacity-0"
    :class="{ 'opacity-100 pointer-events-auto': mobileCart }"
>
    <div
        class="absolute right-0 top-0 z-10 w-full rounded bg-white px-6 py-6 shadow-sm sm:w-1/2"
    >
        <div
            class="flex items-center justify-between border-b border-grey-dark pb-2"
        >
            <div class="flex items-center">
                <i
                    class="bx bx-x mr-2 cursor-pointer text-2xl text-grey-darkest sm:text-3xl"
                ></i>
                <div class="mx-0 flex h-20 w-20 items-center justify-center rounded">
                    <div
                        class="mx-auto h-16 w-16 bg-cover bg-center bg-no-repeat"
                        style="background-image: url(/assets/img/unlicensed/backpack-1.png)"
                    ></div>
                </div>
                <div class="pl-2">
          <span class="block font-hk text-base text-grey-darkest"
          >Winter Bag</span
          >
                    <span class="mt-2 font-hk text-base text-secondary">$19</span>
                </div>
            </div>
            <div class="flex items-center pl-3">
        <span
            class="flex h-6 w-6 items-center justify-center rounded-full border border-primary"
        ><i class="bx bx-minus text-primary"></i
            ></span>
                <span class="font-hkbold block px-2 text-lg text-primary">1</span>
                <span
                    class="flex h-6 w-6 items-center justify-center rounded-full border border-primary"
                ><i class="bx bx-plus text-primary"></i
                    ></span>
            </div>
        </div>
        <div
            class="flex items-center justify-between border-b border-grey-dark pb-2"
        >
            <div class="flex items-center">
                <i
                    class="bx bx-x mr-2 cursor-pointer text-2xl text-grey-darkest sm:text-3xl"
                ></i>
                <div class="mx-0 flex h-20 w-20 items-center justify-center rounded">
                    <div
                        class="mx-auto h-16 w-16 bg-cover bg-center bg-no-repeat"
                        style="background-image: url(/assets/img/unlicensed/backpack-1.png)"
                    ></div>
                </div>
                <div class="pl-2">
          <span class="block font-hk text-base text-grey-darkest"
          >Winter Bag</span
          >
                    <span class="mt-2 font-hk text-base text-secondary">$19</span>
                </div>
            </div>
            <div class="flex items-center pl-3">
        <span
            class="flex h-6 w-6 items-center justify-center rounded-full border border-primary"
        ><i class="bx bx-minus text-primary"></i
            ></span>
                <span class="font-hkbold block px-2 text-lg text-primary">1</span>
                <span
                    class="flex h-6 w-6 items-center justify-center rounded-full border border-primary"
                ><i class="bx bx-plus text-primary"></i
                    ></span>
            </div>
        </div>
        <div class="flex justify-between pt-4">
            <span class="font-hkbold text-lg text-secondary">Total</span>
            <span class="font-hkbold text-lg text-secondary">$38</span>
        </div>
        <button
            type="submit"
            class="btn btn-primary mt-5 w-full"
            aria-label="Login button"
        >
            Checkout
        </button>
        <a
            href="/cart"
            class="mt-4 block pl-3 text-center font-hk text-secondary underline md:text-lg"
        >Go to cart page</a
        >
    </div>
</div>
