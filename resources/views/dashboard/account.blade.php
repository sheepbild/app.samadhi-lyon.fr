@extends('layouts.app')

@section('content')
    <div><!-- unibeautify:enable -->
        <div class="container border-t border-grey-dark">
            <div
                class="flex flex-col justify-between pt-10 pb-16 sm:pt-12 sm:pb-20 lg:flex-row lg:pb-24"
            >
                <x-dashboard.menu></x-dashboard.menu>

                <div class="mt-12 lg:mt-0 lg:w-3/4">
                    <div class="bg-grey-light py-10 px-6 sm:px-10">
                        <h1 class="font-hkbold mb-12 text-2xl text-secondary sm:text-left">
                            {{ __('General')  }}
                        </h1>
                        <form>
                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                                <div class="">
                                    <img
                                        src="https://manager.samadhi-lyon.fr/storage/{{auth()->user()->avatar_url}}"
                                        alt="user image"
                                        class="h-40 w-40 overflow-hidden rounded-full object-cover"
                                    />
                                </div>
                                <div class="">
                                    <label for="description" class="mb-2 block font-hk text-secondary"
                                    >{{ __('About You') }}</label
                                    >
                                    <div class="mt-2">
                                        <textarea id="description" name="description" rows="5" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                        >{!! auth()->user()->description !!}</textarea>
                                    </div>
                                    <p class="mt-1 mb-2 text-sm leading-6 text-gray-600">{{ __('Write a few sentences about yourself.') }}</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                                <div class="">
                                    <label for="first_name" class="mb-2 block font-hk text-secondary"
                                    >{{ __('First Name') }}</label
                                    >
                                    <input
                                        type="text"
                                        class="form-input"
                                        value="{{ auth()->user()->nom }}"
                                        id="first_name"
                                    />
                                </div>
                                <div class="">
                                    <label for="last_name" class="mb-2 block font-hk text-secondary"
                                    >{{ __('Last Name') }}</label
                                    >
                                    <input
                                        type="text"
                                        class="form-input"
                                        value="{{ auth()->user()->prenom }}"
                                        id="last_name"
                                    />
                                </div>
                            </div>
                            <div class="mt-5 grid grid-cols-1 gap-5 md:mt-8 md:grid-cols-2">
                                <div class="">
                                    <label
                                        for="phone"
                                        class="mb-2 block font-hk text-secondary"
                                    >{{ __('Phone') }}</label
                                    >
                                    <input
                                        type="tel"
                                        class="form-input"
                                        value="{{ auth()->user()->phone }}"
                                        id="phone"
                                    />
                                </div>
                                <div class="">
                                    <label for="email" class="mb-2 block font-hk text-secondary">
                                        {{ __('Email Address') }}
                                    </label>
                                    <input
                                        type="email"
                                        class="form-input"
                                        value="{{ auth()->user()->email }}"
                                        id="email"
                                    />
                                </div>
                            </div>

                            <div class="mt-5 grid grid-cols-1 gap-5 md:mt-8 md:grid-cols-2">
                                <div class="">
                                    <label for="website" class="mb-2 block font-hk text-secondary">
                                        {{ __('Website') }}
                                    </label>
                                    <input
                                        type="text"
                                        class="form-input"
                                        value="{{ auth()->user()->website }}"
                                        id="website"
                                    />
                                </div>
                                <div class="">
                                    <label for="birth_date" class="mb-2 block font-hk text-secondary">
                                        {{ __('Birth Date') }}
                                    </label>
                                    <input
                                        type="date"
                                        class="form-input"
                                        value="{{ auth()->user()->birth_date }}"
                                        id="birth_date"
                                    />
                                </div>
                            </div>
                            <div class="mt-5 grid grid-cols-1 gap-5 md:mt-8 md:grid-cols-2">

                                <div class="">
                                    <label for="sexe" class="mb-2 block font-hk text-secondary">
                                        {{ __('Sexe') }}
                                    </label>
                                    <div class="space-y-3">
                                        <div class="flex items-center gap-x-3">
                                            <input id="push-everything" name="push-notifications" type="radio" class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-600 mr-2">
                                            <label for="push-everything" class="block text-sm font-medium leading-6 text-gray-900">Homme</label>
                                        </div>
                                        <div class="flex items-center gap-x-3">
                                            <input id="push-email" name="push-notifications" type="radio" class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-600 mr-2">
                                            <label for="push-email" class="block text-sm font-medium leading-6 text-gray-900">Femme</label>
                                        </div>
                                        <div class="flex items-center gap-x-3">
                                            <input id="push-nothing" name="push-notifications" type="radio" class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-600 mr-2">
                                            <label for="push-nothing" class="block text-sm font-medium leading-6 text-gray-900">Non spécifié</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="my-8">
                                <div>
                                    <h4 class="font-hkbold mb-2 text-xl text-secondary sm:text-left">
                                        {{ __('Address') }}
                                    </h4>
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                                        <div class="w-full">
                                            <label for="street" class="mb-2 block font-hk text-secondary"
                                            >{{ __('Street') }}</label
                                            >
                                            <input type="text" class="form-input" id="street" />
                                        </div>
                                        <div class="w-full">
                                            <label for="street2" class="mb-2 block font-hk text-secondary"
                                            >{{ __('Street 2') }}</label
                                            >
                                            <input type="email" class="form-input" id="street2" />
                                        </div>
                                    </div>
                                    <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-3">
                                        <div class="">
                                            <label for="city" class="mb-2 block font-hk text-secondary"
                                            >{{ __('City') }}</label
                                            >
                                            <input type="text" class="form-input" id="city" />
                                        </div>
                                        <div class="">
                                            <label for="state" class="mb-2 block font-hk text-secondary"
                                            >State</label
                                            >
                                            <input type="email" class="form-input" id="state" />
                                        </div>
                                        <div class="">
                                            <label for="zip" class="mb-2 block font-hk text-secondary"
                                            >Country</label
                                            >
                                            <select class="form-select" id="country">
                                                <option></option>
                                                <option value="us">United States</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mt-5">
                                        <label for="country" class="mb-2 block font-hk text-secondary"
                                        >Country</label
                                        >
                                        <select class="form-select" id="country">
                                            <option></option>
                                            <option value="us">United States</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mt-8">
                                    <h4 class="font-hkbold mb-2 text-xl text-secondary sm:text-left">
                                        {{ __('Address') }}
                                    </h4>
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                                        <div class="w-full">
                                            <label for="bstreet" class="mb-2 block font-hk text-secondary"
                                            >{{ __('Street 1') }}</label
                                            >
                                            <input type="text" class="form-input" id="bstreet" />
                                        </div>
                                        <div class="w-full">
                                            <label
                                                for="bstreet2"
                                                class="mb-2 block font-hk text-secondary"
                                            >{{ __('Street 2') }}</label
                                            >
                                            <input type="email" class="form-input" id="bstreet2" />
                                        </div>
                                    </div>
                                    <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-3">
                                        <div class="">
                                            <label for="bcity" class="mb-2 block font-hk text-secondary"
                                            >{{ __('City') }}</label
                                            >
                                            <input type="text" class="form-input" id="bcity" />
                                        </div>
                                        <div class="">
                                            <label for="bzip" class="mb-2 block font-hk text-secondary"
                                            >{{ __('Zip Code') }}</label
                                            >
                                            <input type="email" class="form-input" id="bzip" />
                                        </div>
                                        <div class="">
                                            <label for="blang" class="mb-2 block font-hk text-secondary"
                                            >{{ __('Lang') }}</label
                                            >
                                            <input type="email" class="form-input" id="blang" />
                                        </div>
                                    </div>
                                    <div class="mt-5">
                                        <label for="bcountry" class="mb-2 block font-hk text-secondary"
                                        >Country</label
                                        >
                                        <select class="form-select" id="bcountry">
                                            <option></option>
                                            <option value="us">United States</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <button class="btn btn-primary" aria-label="Save button">
                                    Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <x-login-module></x-login-module>
    </div>
@endsection
