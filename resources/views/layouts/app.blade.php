@extends('layouts.base')

@section('body')
    <div id="main">
        <x-layouts.header></x-layouts.header>
        @yield('content')
    </div>
    <x-layouts.footer></x-layouts.footer>
    @isset($slot)
        {{ $slot }}
    @endisset
    <x-layouts.copyright></x-layouts.copyright>

    @yield('scripts')
    <x-layouts.session-messages></x-layouts.session-messages>

    <script src="/assets/js/main.js"></script>
@endsection
