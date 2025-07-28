@extends('layouts.app')

@section('title', 'Yoga et Thérapies douces')

@section('content')
    <main>
      <!-- Feature section -->
        <div class="mt-10">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="mx-auto max-w-3xl sm:text-left">
                    <h2 class="text-base font-semibold leading-7 text-contessa-600">Bienvenue chez Samadhi</h2>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Une autre vision de la santé.</p>
                    <p class="mt-6 text-lg leading-8 text-gray-600">
                        Depuis toujours, j'ai rêvé de ce lieu ressource ou l'on peut venir déposer ce qui n’à plus lieu d'être... 15 années de travail et formations pour créer ce concept. <br><br>
                        Samadhi est atypique et magique, les pratiques physiques, émotionnelles et énergétiques s'unissent pour prendre soin de de vous. <br><br>
                        De l'ostéopathie aux massages, du yoga spirituel au renforcement musculaire, du pilâtes Reformer (sur machine) aux ateliers intuitifs, tout est pensé pour que vous puissiez trouver ce dont vous avez besoin. <br><br>
                        Des parcours de soins personnalisés sont possibles grâce à un bilan de santé naturelle. <br><br>

                        Un voyage en plein cœur de vous-même. <br>
                        Valérie Fenet.

                    </p>
                    </div>
            </div>
            <div class="relative overflow-hidden pt-10 w-full md:w-5/6 mx-auto">
                <div class="mx-auto max-w-7xl px-6 lg:px-8">
                    <img src="{{ asset('assets/img/yoga_center.jpg') }}" alt="App screenshot"
                    class="mb-[-12%] rounded-xl shadow-2xl ring-1 ring-gray-900/10" width="1442" height="1442">
                    <div class="relative" aria-hidden="true">
                    <div class="absolute -inset-x-20 bottom-0 bg-gradient-to-t from-white pt-[7%]"></div>
                </div>
                </div>
            </div>
            <div class="mx-auto w-10/12 my-8 divide-y divide-gray-200 overflow-hidden rounded-lg bg-gray-200 shadow sm:grid sm:grid-cols-2 sm:gap-px sm:divide-y-0">
                <div class="group relative rounded-tl-lg rounded-tr-lg bg-white p-6 focus-within:ring-2 focus-within:ring-inset focus-within:ring-contessa-500 sm:rounded-tr-none">
                    <div>
                      <span
                          class="inline-flex rounded-lg bg-contessa-50 p-3 text-2xl text-contessa-700 ring-4 ring-white flaticon-lotus">
                      </span>
                    </div>
                    <div class="mt-8">
                      <h3 class="text-base font-semibold leading-6 text-gray-900">
                        <a href="{{ route('yoga_classes.index') }}" class="focus:outline-none">
                          <!-- Extend touch target to entire panel -->
                          <span class="absolute inset-0" aria-hidden="true"></span>
                          Yogas & Pilates
                        </a>
                      </h3>
                      <p class="mt-2 text-sm text-gray-500">Découvrez et réservez les cours de yoga et pilates</p>
                    </div>
                    <span class="pointer-events-none absolute right-6 top-6 text-gray-300 group-hover:text-gray-400"
                      aria-hidden="true">
              <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                <path
                    d="M20 4h1a1 1 0 00-1-1v1zm-1 12a1 1 0 102 0h-2zM8 3a1 1 0 000 2V3zM3.293 19.293a1 1 0 101.414 1.414l-1.414-1.414zM19 4v12h2V4h-2zm1-1H8v2h12V3zm-.707.293l-16 16 1.414 1.414 16-16-1.414-1.414z"/>
              </svg>
            </span>
                </div>
                <div class="group relative bg-white p-6 focus-within:ring-2 focus-within:ring-inset focus-within:ring-cutty-sark-500 sm:rounded-tr-lg">
                    <div>
                        <span
                            class="inline-flex rounded-lg bg-cutty-sark-50 p-3 text-cutty-sark-700 text-2xl ring-4 ring-white flaticon-candle"></span>
                    </div>
                    <div class="mt-8">
                        <h3 class="text-base font-semibold leading-6 text-gray-900">
                            <a href="{{ route('pilates.index') }}" class="focus:outline-none">
                              <!-- Extend touch target to entire panel -->
                              <span class="absolute inset-0" aria-hidden="true"></span>
                              Pilates Reformer
                            </a>
                        </h3>
                        <p class="mt-2 text-sm text-gray-500">Doloribus dolores nostrum quia qui natus officia quod et dolorem. Sit repellendus qui ut at blanditiis et quo et molestiae.</p>
                    </div>
                    <span class="pointer-events-none absolute right-6 top-6 text-gray-300 group-hover:text-gray-400"
                          aria-hidden="true">
                  <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M20 4h1a1 1 0 00-1-1v1zm-1 12a1 1 0 102 0h-2zM8 3a1 1 0 000 2V3zM3.293 19.293a1 1 0 101.414 1.414l-1.414-1.414zM19 4v12h2V4h-2zm1-1H8v2h12V3zm-.707.293l-16 16 1.414 1.414 16-16-1.414-1.414z"/>
                  </svg>
                </span>
                </div>
                <div class="group relative bg-white p-6 focus-within:ring-2 focus-within:ring-inset focus-within:ring-azur-500">
                    <div>
                        <span
                            class="inline-flex rounded-lg bg-azur-50 text-2xl p-3 text-azur-700 ring-4 ring-white flaticon-spa-1">
                        </span>
                    </div>
                    <div class="mt-8">
                        <h3 class="text-base font-semibold leading-6 text-gray-900">
                            <a href="{{ route('therapies.index', 'therapy') }}" class="focus:outline-none">
                            <!-- Extend touch target to entire panel -->
                            <span class="absolute inset-0" aria-hidden="true"></span>
                            Thérapies
                            </a>
                        </h3>
                        <p class="mt-2 text-sm text-gray-500">Doloribus dolores nostrum quia qui natus officia quod et dolorem. Sit repellendus qui ut at blanditiis et quo et molestiae.</p>
                    </div>
                    <span class="pointer-events-none absolute right-6 top-6 text-gray-300 group-hover:text-gray-400"
                          aria-hidden="true">
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M20 4h1a1 1 0 00-1-1v1zm-1 12a1 1 0 102 0h-2zM8 3a1 1 0 000 2V3zM3.293 19.293a1 1 0 101.414 1.414l-1.414-1.414zM19 4v12h2V4h-2zm1-1H8v2h12V3zm-.707.293l-16 16 1.414 1.414 16-16-1.414-1.414z"/>
                    </svg>
                    </span>
                </div>
                <div class="group relative bg-white p-6 focus-within:ring-2 focus-within:ring-inset focus-within:ring-orange-500">
                    <div>
                        <span
                            class="inline-flex rounded-lg text-2xl bg-orange-50 p-3 text-orange-700 ring-4 ring-white flaticon-rose">
                        </span>
                    </div>
                    <div class="mt-8">
                        <h3 class="text-base font-semibold leading-6 text-gray-900">
                            <a href="{{ route('therapies.index', 'massage') }}" class="focus:outline-none">
                            <!-- Extend touch target to entire panel -->
                            <span class="absolute inset-0" aria-hidden="true"></span>
                            Massages
                            </a>
                        </h3>
                        <p class="mt-2 text-sm text-gray-500">Doloribus dolores nostrum quia qui natus officia quod et dolorem. Sit repellendus qui ut at blanditiis et quo et molestiae.</p>
                    </div>
                    <span class="pointer-events-none absolute right-6 top-6 text-gray-300 group-hover:text-gray-400"
                          aria-hidden="true">
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M20 4h1a1 1 0 00-1-1v1zm-1 12a1 1 0 102 0h-2zM8 3a1 1 0 000 2V3zM3.293 19.293a1 1 0 101.414 1.414l-1.414-1.414zM19 4v12h2V4h-2zm1-1H8v2h12V3zm-.707.293l-16 16 1.414 1.414 16-16-1.414-1.414z"/>
                    </svg>
                    </span>
                </div>
                <div class="group relative bg-white p-6 focus-within:ring-2 focus-within:ring-inset focus-within:ring-orange-500">
                    <div>
                        <span
                            class="inline-flex rounded-lg text-2xl bg-orange-50 p-3 text-orange-700 ring-4 ring-white flaticon-rose">
                        </span>
                    </div>
                    <div class="mt-8">
                        <h3 class="text-base font-semibold leading-6 text-gray-900">
                            <a href="{{ route('trainings.index') }}" class="focus:outline-none">
                            <!-- Extend touch target to entire panel -->
                            <span class="absolute inset-0" aria-hidden="true"></span>
                            Formations
                            </a>
                        </h3>
                        <p class="mt-2 text-sm text-gray-500">Doloribus dolores nostrum quia qui natus officia quod et dolorem. Sit repellendus qui ut at blanditiis et quo et molestiae.</p>
                    </div>
                    <span class="pointer-events-none absolute right-6 top-6 text-gray-300 group-hover:text-gray-400"
                          aria-hidden="true">
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M20 4h1a1 1 0 00-1-1v1zm-1 12a1 1 0 102 0h-2zM8 3a1 1 0 000 2V3zM3.293 19.293a1 1 0 101.414 1.414l-1.414-1.414zM19 4v12h2V4h-2zm1-1H8v2h12V3zm-.707.293l-16 16 1.414 1.414 16-16-1.414-1.414z"/>
                    </svg>
                    </span>
                </div>
                <div class="group relative bg-white p-6 focus-within:ring-2 focus-within:ring-inset focus-within:ring-stone-500 sm:rounded-bl-lg">
                    <div>
                      <span
                          class="inline-flex rounded-lg bg-stone-50 p-3 text-stone-700 ring-4 ring-white flaticon-relax text-2xl"></span>
                    </div>
                    <div class="mt-8">
                      <h3 class="text-base font-semibold leading-6 text-gray-900">
                        <a href="{{ route('workshops.index') }}" class="focus:outline-none">
                          <!-- Extend touch target to entire panel -->
                          <span class="absolute inset-0" aria-hidden="true"></span>
                            Evènements
                        </a>
                      </h3>
                      <p class="mt-2 text-sm text-gray-500">Doloribus dolores nostrum quia qui natus officia quod et dolorem. Sit repellendus qui ut at blanditiis et quo et molestiae.</p>
                    </div>
                    <span class="pointer-events-none absolute right-6 top-6 text-gray-300 group-hover:text-gray-400"
                          aria-hidden="true">
                      <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M20 4h1a1 1 0 00-1-1v1zm-1 12a1 1 0 102 0h-2zM8 3a1 1 0 000 2V3zM3.293 19.293a1 1 0 101.414 1.414l-1.414-1.414zM19 4v12h2V4h-2zm1-1H8v2h12V3zm-.707.293l-16 16 1.414 1.414 16-16-1.414-1.414z"/>
                      </svg>
                    </span>
                </div>
            </div>
        </div>
    </main>

    <!-- Splide's CDN  -->
    <script
        src="https://cdn.jsdelivr.net/npm/@splidejs/splide@3.6.12/dist/js/splide.min.js"
        crossorigin="anonymous"
    ></script>

@endsection
