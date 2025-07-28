@extends('layouts.app')

@section('title', __('All Therapies'))

@section('content')
    <div><!-- unibeautify:enable -->
        <div class="container pb-12 sm:pb-16">
            <div class="relative flex">
                <div
                    class="h-56 w-full bg-cover bg-center bg-no-repeat lg:h-68"
                    style="background-image:url({{ optional(\App\Models\Banner::where('model', 'therapie')->first())->image }}); background-size:cover;"
                ></div>
                <div
                    class="absolute top-0 left-0 h-56 w-full bg-cover bg-no-repeat lg:h-68"
                >
                    <div class="py-20 px-6 sm:px-12 lg:px-20">
                        <h1
                            class="font-butler text-2xl text-white sm:text-3xl md:text-4.5xl lg:text-5xl"
                        >
                            {{ __('Les thérapies douces') }}
                        </h1>
                        <div class="flex pt-2">
                            <a
                                href="{{ route('home') }}"
                                class="font-hk text-base text-white transition-colors hover:text-primary"
                            >
                                {{ __('Home') }}
                            </a>
                            <span class="px-2 font-hk text-base text-white">•</span>
                            <span class="font-hk text-base text-white">{{ __('Les thérapies douces') }}</span>
                        </div>
                    </div>
                </div>
            </div>
            {{--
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
                <div class="mt-6 flex w-80 items-center justify-start sm:mt-0 sm:justify-end">
    <span class="mr-2 -mt-2 inline-block font-hk text-secondary md:text-lg"
    >{{ __('Sort by:') }}</span
    >
                    <select class="form-select w-2/3">
                        <option value="0">{{ __('Best Match') }}</option>
                        <option value="1">{{ __('Price: Low - High') }}</option>
                        <option value="2">{{ __('Price: High - Low') }}</option>
                    </select>
                </div>
            </div>
            --}}

            <div class="md:grid md:grid-cols-2 gap-2">
                <div class="flex flex-col">
                    @foreach($cats->take(2) as $cat)
                        <div>
                        <h1
                            class="mt-4 text-center font-hk text-xl font-medium text-secondary sm:text-left md:text-2xl"
                        >
                            {{ $cat->title }}
                        </h1>
                        <p class="pt-2 pb-4 font-hk text-secondary">
                            Cliquez pour en savoir plus
                        </p>
                            @if($cat->therapies->count())
                                <ul role="list" class="w-full divide-y divide-gray-100 rounded border border-grey-darker">
                            @foreach($cat->therapies as $object)
                                        <a
                                            class="bg-white hover:bg-grey-light"
                                            href="
                                        @if(str_contains(url()->current(), 'yoga'))
                                            {{ route('yoga_classes.show', ['yoga_class' => $object]) }}
                                        @elseif(str_contains(url()->current(), 'therapie'))
                                            {{ route('therapies.show', ['therapie' => $object]) }}
                                        @elseif(str_contains(url()->current(), 'training'))
                                            {{ route('trainings.show',  ['training' => $object]) }}
                                        @elseif(str_contains(url()->current(), 'workshop'))
                                            {{  route('workshops.show',  ['workshop' => $object]) }}
                                        @endif
                                    "
                                        >
                                    <li class="flex gap-x-4 py-5 px-4">
                                        <img class="h-12 w-12 flex-none rounded-full bg-gray-50"
                                             @if($object->image)
                                                 src="{{ env('MANAGER_URL') .'/storage/'. $object->image }}"
                                             @else
                                                 src="/assets/img/banner-8.webp"
                                             @endif alt=""
                                        >
                                        <div class="flex-auto">
                                            <div class="flex items-baseline justify-between gap-x-4">
                                                <p class="text-sm font-semibold leading-6 text-gray-900">{{ $object->title }}</p>
                                                <p class="flex-none text-xs text-gray-600">
                                                    {{ __('With:') }} {{ $object->prof->first_name }}
                                                </p>
                                            </div>
                                            <p class="mt-1 line-clamp-2 text-sm leading-6 text-gray-600">
                                                {{ strip_tags($object->short_description) }}
                                            </p>
                                        </div>
                                    </li>
                                </a>
                                    @endforeach
                        </ul>
                            @endif
                    </div>
                    @endforeach
                </div>
                <div class="flex flex-col">
                @foreach($cats->skip(2)->take(2) as $cat)
                    @if($cat->therapies->count())
                        <div>
                    <h1
                        class="mt-4 text-center font-hk text-xl font-medium text-secondary sm:text-left md:text-2xl"
                    >
                        {{ $cat->title }}
                    </h1>
                    <p class="pt-2 pb-4 font-hk text-secondary">
                        Cliquez pour en savoir plus
                    </p>
                        @if($cat->therapies->count())
                            <ul role="list" class="w-full divide-y divide-gray-100 rounded border border-grey-darker">
                        @foreach($cat->therapies as $object)
                                    <a
                                        class="bg-white hover:bg-grey-light"
                                        href="
                                    @if(str_contains(url()->current(), 'yoga'))
                                        {{ route('yoga_classes.show', ['yoga_class' => $object]) }}
                                    @elseif(str_contains(url()->current(), 'therapie'))
                                        {{ route('therapies.show', ['therapie' => $object]) }}
                                    @elseif(str_contains(url()->current(), 'training'))
                                        {{ route('trainings.show',  ['training' => $object]) }}
                                    @elseif(str_contains(url()->current(), 'workshop'))
                                        {{  route('workshops.show',  ['workshop' => $object]) }}
                                    @endif
                                "
                                    >
                                <li class="flex gap-x-4 py-5 px-4">
                                    <img class="h-12 w-12 flex-none rounded-full bg-gray-50"
                                         @if($object->image)
                                             src="{{ env('MANAGER_URL') .'/storage/'. $object->image }}"
                                         @else
                                             src="/assets/img/banner-8.webp"
                                         @endif alt=""
                                    >
                                    <div class="flex-auto">
                                        <div class="flex items-baseline justify-between gap-x-4">
                                            <p class="text-sm font-semibold leading-6 text-gray-900">{{ $object->title }}</p>
                                            <p class="flex-none text-xs text-gray-600">
                                                {{ __('With:') }} {{ $object->prof->first_name }}
                                            </p>
                                        </div>
                                        <p class="mt-1 line-clamp-2 text-sm leading-6 text-gray-600">
                                            {{ strip_tags($object->short_description) }}
                                        </p>
                                    </div>
                                </li>
                            </a>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
@endsection
