<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible" />
        <meta
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
            name="viewport"
        />
        @hasSection('title')

            <title>@yield('title') - {{ config('app.name') }}</title>
        @else
            <title>{{ config('app.name') }}</title>
        @endif

        <!-- Favicon -->
		<link rel="shortcut icon" href="{{ url(asset('assets/img/logos/logo3.ico')) }}">

        <!-- Fonts -->
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css">

        @vite(['resources/css/app.css', 'resources/sass/app.scss', 'resources/js/app.js'])
        {{--@livewireStyles
        @livewireScripts--}}
        <script src="https://unpkg.com/@popperjs/core@2"></script>
        <script src="https://unpkg.com/tippy.js@6"></script>
        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <meta property="og:title" content="@yield('title') - {{ config('app.name') }}" />

        <meta property="og:locale" content="en_US" />

        <meta name="theme-color" content="#f35627" />

        <link
            rel="canonical"
            href="https://samadhi-lyon.fr/"
        />

        <meta
            property="og:url"
            content="https://samadhi-lyon.fr/"
        />

        <meta
            name="description"
            content="Samadhi est un centre de yoga, pilates et thérapies douces situé à Sainte-Foy-lès-Lyon"
        />

        <meta property="og:site_name" content="{{ config('app.name') }}" />

        <meta property="og:image" content="{{ asset('assets/img/banner-11-min.jpg') }}" />

        <link rel="icon" type="image/png" href="{{ asset("assets/img/logos/logo.png") }}" />

        <meta name="twitter:card" content="summary_large_image" />

        <meta name="twitter:site" content="@tailwindmade" />

        <style>
            .hover\:bg-gray-50:hover {
                background-color:#f9fafb;
            }

            .attachment__caption {
                display: none;
            }

            .fc-timegrid-slot {
                height: 3em !important;
                border-bottom: 0 !important;
            }
            .fc .fc-non-business {
                background: var(--fc-non-business-color);
                display: none !important;
            }
            .fc .fc-toolbar-title {
                font-size:1em;
                margin-left:4px;
            }
            .form-quantity::-webkit-outer-spin-button,
            .form-quantity::-webkit-inner-spin-button {
                -webkit-appearance: none;
                margin: 0;
            }
            .fc-event-future {
                cursor:pointer;
            }

            /* Firefox */
            .form-quantity[type=number] {
                -moz-appearance: textfield;
            }
            .fc-event {
                overflow:hidden;
            }
        </style>

        <!-- jQuery script-->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

        <link
            rel="stylesheet"
            href="https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css"
            integrity="sha256-imWjOiEEAcjWdL1+inhBu1dWYFyXuiO9vpJVEQd3y/c="
            crossorigin="anonymous"
        />

        <link
            rel="stylesheet"
            href="/assets/styles/fonts.css"
            media="screen"
            crossorigin="anonymous"
        />

        <link
            rel="stylesheet"
            href="/assets/styles/main.min.css"
            media="screen"
            crossorigin="anonymous"
        />

        <!-- Splide's Styles  -->
        <link
            rel="stylesheet"
            href="https://cdn.jsdelivr.net/npm/@splidejs/splide@3.6.12/dist/css/splide.min.css"
        />

        <!-- toastr plugin -->
        <link
            rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css"
        />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.2/js/toastr.min.js"></script>
        <script>
            toastr.options = {
                "progressBar" : true,
                "positionClass" : "toast-top-right"
            }
        </script>

        <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

        <!-- SweetAlert script -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <!-- Fullcalendar script -->
        <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js'></script>

        <script>
            var log = function(msg) {
                if (console && console.log){
                    console.log(msg)
                }
            };
            $(document).ready(function(){
                var maxTry = 5, lptopHideTimeout;
                var clearLptop = function(delay) {
                    var $lptop = $("div[id^='lptopspacer']");
                    if (lptopHideTimeout) {
                        window.clearTimeout(lptopHideTimeout);
                    }
                    if ($lptop.length && $lptop.is(':visible')) {
                        log("** Hiding lastPass lptopspacer...");
                        $lptop.css( "display","none" );
                    }
                    else {
                        maxTry -= 1;
                        if (maxTry > 0) {
                            log("## No lastPass lptopspacer div found yet. Retrying in " + (delay/1000) + ' second...');
                            lptopHideTimeout = window.setTimeout(function(){
                                clearLptop(delay);
                            },delay);
                        }
                        else {
                            log("## Giving up after too much attempts.");
                        }
                    }
                };

                clearLptop(500);
            });

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
        </script>
    </head>

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-S68H6JL19R"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-S68H6JL19R');
    </script>

    <link rel="stylesheet" href="{{asset('assets/styles/flaticon.css')}}">

    <body
        x-data="{
            modal: false,
            mobileMenu: false,
            mobileSearch: false,
            mobileCart: false
        }"
        :class="{ 'overflow-hidden max-h-screen': modal || mobileMenu }"
        @keydown.escape="modal = false"
    >
        @yield('body')

        <script>
            tippy('.description', {
                content: ''
            });
        </script>
    </body>
</html>
