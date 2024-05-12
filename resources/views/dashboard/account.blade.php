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
                        <form action="{{ route('dashboard.account.update') }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                                    @if(auth()->user()->avatar_url)
                                        <img src="https://manager.samadhi-lyon.fr/storage/{{auth()->user()->avatar_url}}" alt="user image" class="h-40 w-40 overflow-hidden rounded-full object-cover">
                                    @else
                                        <svg class="h-40 w-40 text-gray-300" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M18.685 19.097A9.723 9.723 0 0021.75 12c0-5.385-4.365-9.75-9.75-9.75S2.25 6.615 2.25 12a9.723 9.723 0 003.065 7.097A9.716 9.716 0 0012 21.75a9.716 9.716 0 006.685-2.653zm-12.54-1.285A7.486 7.486 0 0112 15a7.486 7.486 0 015.855 2.812A8.224 8.224 0 0112 20.25a8.224 8.224 0 01-5.855-2.438zM15.75 9a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" clip-rule="evenodd" />
                                        </svg>
                                    @endif
                                    <div>
                                        <input type="file" hidden id="change_photo_input" name="photo">
                                        <button type="button" id="change_photo_btn" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Change</button>
                                    </div>
                                </div>
                                <div class="">
                                    <label for="status" class="mb-2 block font-hk text-secondary">
                                        {{ __('Statut') }}
                                    </label>
                                    <div class="space-y-3">
                                        <div class="flex items-center gap-x-3">
                                            <input id="push-everything" name="push-notifications" type="radio" {{ auth()->user()->sexe == 'Individual' ? 'checked' : '' }} class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-600 mr-2">
                                            <label for="push-everything" class="block text-sm font-medium leading-6 text-gray-900">{{ __('Individual') }}</label>
                                        </div>
                                        <div class="flex items-center gap-x-3">
                                            <input id="push-email" name="push-notifications" type="radio" {{ auth()->user()->sexe == 'Professional' ? 'checked' : '' }} class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-600 mr-2">
                                            <label for="push-email" class="block text-sm font-medium leading-6 text-gray-900">{{ __('Professional') }}</label>
                                        </div>
                                    </div>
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
                                        value="{{ auth()->user()->first_name }}"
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
                                        value="{{ auth()->user()->last_name }}"
                                        id="last_name"
                                    />
                                </div>
                            </div>
                            <div class="mt-5 grid grid-cols-1 gap-5 md:mt-8 md:grid-cols-2">
                                <div class="">
                                    <label
                                        for="tel"
                                        class="mb-2 block font-hk text-secondary"
                                    >{{ __('Phone') }}</label
                                    >
                                    <input
                                        type="tel"
                                        class="form-input"
                                        value="{{ auth()->user()->tel }}"
                                        id="tel"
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
                                            <input id="push-everything" name="push-notifications" type="radio" {{ auth()->user()->sexe == 'Homme' ? 'checked' : '' }} class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-600 mr-2">
                                            <label for="push-everything" class="block text-sm font-medium leading-6 text-gray-900">{{ __('Man') }}</label>
                                        </div>
                                        <div class="flex items-center gap-x-3">
                                            <input id="push-email" name="push-notifications" type="radio" {{ auth()->user()->sexe == 'Femme' ? 'checked' : '' }} class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-600 mr-2">
                                            <label for="push-email" class="block text-sm font-medium leading-6 text-gray-900">{{ __('Woman') }}</label>
                                        </div>
                                        <div class="flex items-center gap-x-3">
                                            <input id="push-nothing" name="push-notifications" type="radio" {{ auth()->user()->sexe == 'Non spécifié' ? 'checked' : '' }} class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-600 mr-2">
                                            <label for="push-nothing" class="block text-sm font-medium leading-6 text-gray-900">{{ __('Not Specified') }}</label>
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
                                            <label for="zip_code" class="mb-2 block font-hk text-secondary"
                                            >{{ __('Zip Code') }}</label
                                            >
                                            <input type="text" class="form-input" id="zip_code" />
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                                        <div class="">
                                            <label for="city" class="mb-2 block font-hk text-secondary"
                                            >{{ __('City') }}</label
                                            >
                                            <input type="text" class="form-input" id="city" />
                                        </div>
                                        <div class="">
                                            <label for="country" class="mb-2 block font-hk text-secondary"
                                            >
                                                {{ __('Country') }}
                                            </label>
                                            <select class="form-select" id="country">
                                                <option value="FR" selected>{{ __('France') }}</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-8">
                                    <h4 class="font-hkbold mb-2 text-xl text-secondary sm:text-left">
                                        {{ __('Autre') }}
                                    </h4>
                                    <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-3">
                                        <div class="">
                                            <label for="bgroup" class="mb-2 block font-hk text-secondary"
                                            >{{ __('Group') }}</label
                                            >
                                            <input type="group" class="form-input" id="bgroup" />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <button class="btn btn-primary" aria-label="Save button">
                                    {{ __('Save') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <x-login-module></x-login-module>
    </div>

    @push('scripts')
        <script>
            $('#change_photo_input').on('change', function() {
                $('#change_photo_btn').text('Photo mise à jour');
            })
            $('#change_photo_btn').on('click', function() {
                $('#change_photo_input').click();
            })
        </script>
    @endpush
@endsection
