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
    <script>
        if (!('hasCodeRunBefore2' in localStorage)) {
            let timerInterval;
            Swal.fire({
                title: "Bienvenue sur la nouvelle plateforme !",
                html: "Notre plateforme est en mise en route et en maintenance, n'hésitez pas à nous contacter en cas de problèmes ou questions: <br><br>06-63-23-23-27<br><br>Bienvenue à Samadhi!",
                timer: 10000,
                timerProgressBar: true,
                didOpen: () => {
                    Swal.showLoading();
                    const timer = Swal.getPopup().querySelector("b");
                    timerInterval = setInterval(() => {
                        timer.textContent = `${Swal.getTimerLeft()}`;
                    }, 100);
                },
                willClose: () => {
                    clearInterval(timerInterval);
                }
            }).then((result) => {
                /* Read more about handling dismissals below */
                if (result.dismiss === Swal.DismissReason.timer) {
                    console.log("I was closed by the timer");
                }
            });
            localStorage.hasCodeRunBefore2 = true;
        }
    </script>
@endsection
