@extends('layouts.app')

@section('title', __('All Trainings'))

@section('content')
    <div><!-- unibeautify:enable -->
        <div class="container pb-12 sm:pb-16">
            <div class="relative flex">
                <div
                    class="h-56 w-full bg-cover bg-center bg-no-repeat lg:h-68"
                    style="background-image:url({{ optional(\App\Models\Banner::where('model', 'training')->first())->image }}); background-size:cover; background-position:30% 30%"
                ></div>
                <div
                    class="absolute top-0 left-0 h-56 w-full bg-cover bg-no-repeat lg:h-68"
                >
                    <div class="py-20 px-6 sm:px-12 lg:px-20">
                        <h1
                            class="font-butler text-2xl text-white sm:text-3xl md:text-4.5xl lg:text-5xl"
                        >
                            {{ __('All Trainings') }}
                        </h1>
                        <div class="flex pt-2">
                            <a
                                href="{{ route('home') }}"
                                class="font-hk text-base text-white transition-colors hover:text-primary"
                            >
                                {{ __('Home') }}
                            </a>
                            <span class="px-2 font-hk text-base text-white">•</span>
                            <span class="font-hk text-base text-white">{{ __('All Workshops') }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @if($trainings->count())
                <div class="flex flex-col justify-between py-10 sm:flex-row">
                    <div class="flex items-center justify-start">
                        <i class="bx bxs-filter-alt text-xl text-primary"></i>
                        <p class="block px-2 font-hk leading-none text-secondary md:text-lg">
                            {{ __('Filter') }}
                        </p>
                        <div class="flex items-center rounded border border-grey-darker p-2">
                            <a href="/collection-list"
                            ><i
                                    class="bx bx-menu block text-xl leading-none text-grey-darker transition-colors hover:text-secondary-light"
                                ></i
                                ></a>
                            <div class="mx-2 h-4 w-px bg-grey-darker"></div>
                            <a href="/collection-grid"
                            ><i
                                    class="bx bxs-grid block text-xl leading-none text-grey-darker transition-colors hover:text-secondary-light"
                                ></i
                                ></a>
                        </div>
                    </div>
                    {{--<div class="mt-6 flex w-80 items-center justify-start sm:mt-0 sm:justify-end">
                        <span class="mr-2 -mt-2 inline-block font-hk text-secondary md:text-lg">{{ __('Sort by:') }}</span>
                        <select class="form-select w-2/3">
                            <option value="0">{{ __('Best Match') }}</option>
                            <option value="1">{{ __('Popularity: High - Low') }}</option>
                            <option value="2">{{ __('Price: High - Low') }}</option>
                        </select>
                    </div>
                </div>--}}


                <div class="grid grid-cols-1 gap-10 lg:grid-cols-2 lg:gap-10 xl:gap-10">
                    @foreach($trainings as $object)
                        <x-frontend.disciplines.collection-list.element
                            :object="$object"></x-frontend.disciplines.collection-list.element>
                    @endforeach
                </div>
            </div>
        @else
            <p class="mt-8">Aucune formation active en ce moment.</p>
        @endif
    </div>
@endsection
