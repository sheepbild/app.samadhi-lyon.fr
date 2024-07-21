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

    @stack('scripts')
    <x-layouts.session-messages></x-layouts.session-messages>

    <script src="/assets/js/main.js"></script>
    @if(\Illuminate\Support\Facades\Session::has('message'))
        <script>
            toastr.success("{{ \Illuminate\Support\Facades\Session::get('message') }}")
        </script>
    @endif
@endsection
