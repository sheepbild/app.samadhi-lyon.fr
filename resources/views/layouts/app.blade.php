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
    <script>
        console.log('brrrrr');
    </script>
    @if(\Illuminate\Support\Facades\Session::has('message'))
        <script>
            toastr.success("{{ \Illuminate\Support\Facades\Session::get('message') }}")
        </script>
    @elseif(\Illuminate\Support\Facades\Session::has('error'))
        <script>
            toastr.errors("{{ \Illuminate\Support\Facades\Session::get('error') }}")
        </script>
    @endif
@endsection
