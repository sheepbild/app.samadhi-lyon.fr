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
    @php
        $activePopup = null;
        if (class_exists('\App\Models\MarketingPopup')) {
            $activePopup = \App\Models\MarketingPopup::where('is_active', true)->first();
        }
    @endphp

    <style>
        .swal-html-content {
            text-align: left !important;
        }
        .swal-html-content p {
            margin: 0.5em 0;
        }
        .swal-html-content ul, .swal-html-content ol {
            text-align: left;
            padding-left: 1.5em;
        }
        .swal-html-content h2, .swal-html-content h3 {
            margin: 0.8em 0 0.4em 0;
        }
        .swal-html-content strong {
            font-weight: bold;
        }
        .swal-html-content em {
            font-style: italic;
        }
    </style>

    <script>
        @if($activePopup)
            console.log('Active popup found:', @json($activePopup));
            console.log('LocalStorage key check:', 'hasSeenPopup_{{ $activePopup->id }}_{{ strtotime($activePopup->updated_at) }}');
            console.log('LocalStorage value:', localStorage.getItem('hasSeenPopup_{{ $activePopup->id }}_{{ strtotime($activePopup->updated_at) }}'));
        @else
            console.log('No active popup found');
        @endif
    </script>

    @if($activePopup)
    <script>
        // Clean up old popup entries for this popup ID
        const currentPopupId = '{{ $activePopup->id }}';
        const currentTimestamp = '{{ strtotime($activePopup->updated_at) }}';
        const currentKey = 'hasSeenPopup_' + currentPopupId + '_' + currentTimestamp;
        
        // Remove old entries for this popup
        Object.keys(localStorage).forEach(key => {
            if (key.startsWith('hasSeenPopup_' + currentPopupId + '_') && key !== currentKey) {
                localStorage.removeItem(key);
            }
        });
        
        if (!localStorage.getItem(currentKey)) {
            setTimeout(() => {
                let timerInterval;
                const popup = {!! json_encode($activePopup) !!};
                
                const swalConfig = {
                    title: popup.title,
                    html: popup.content,
                    timer: 10000,
                    timerProgressBar: true,
                    customClass: {
                        htmlContainer: 'swal-html-content'
                    },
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
                };

                @if($activePopup->button_text && $activePopup->button_url)
                swalConfig.showConfirmButton = true;
                swalConfig.confirmButtonText = popup.button_text;
                swalConfig.confirmButtonColor = "#B57467";
                @endif

                Swal.fire(swalConfig).then((result) => {
                    @if($activePopup->button_text && $activePopup->button_url)
                    if (result.isConfirmed) {
                        window.open('{{ $activePopup->button_url }}', '_blank');
                    }
                    @endif
                    if (result.dismiss === Swal.DismissReason.timer) {
                        console.log("Pop-up fermé automatiquement");
                    }
                });
                localStorage.setItem(currentKey, 'true');
            }, {{ $activePopup->display_delay }});
        }
    </script>
    @endif
@endsection
