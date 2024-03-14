@props(['prof'])
<div class="flex items-baseline">
    <div class="mr-10">
        <img
            style="border-radius:100%; width:120px; height:120px;"
            src="https://manager.samadhi-lyon.fr/storage{{ asset($prof->image) }}"
            alt="{{ $prof->nom }}"
            class="img-fluid mb-4 mr-3"
        >
        <div>
            <h3 class="mr-3">{{ $prof->nom }}</h3>
            <ul class="align-self-center mb-2">
                @if($prof->tel)
                    <li><a href="tel:+33{{ $prof->tel }}"><span>+33 {{ $prof->tel }}</span></a></li>
                @endif
                @if($prof->email)
                    <li><a href="mailto:{{ $prof->email }}" target="blank"><span>{{ $prof->email }}</span></a></li>
                @endif
                @if($prof->website)
                    <li><a href="https://{{ $prof->website }}" target="blank"><span>{{ $prof->website }}</span></a></li>
                @endif
                @if($prof->instagram)
                    <li><a href="https://www.instagram.com/{{ $prof->instagram }}" target="blank"><span>{{ $prof->instagram }}</span></a></li>
                @endif
            </ul>
        </div>
    </div>
    <div class="desc align-self-md-center">
        <p style="text-align:justify;">
            @if($prof->description)
                {!! $prof->description !!}
            @else
                Je m'engage à devenir professeur de yoga pour partager les bienfaits transformateurs de cette pratique avec les autres.
                Enseigner le yoga me permettra d'aider les gens à trouver l'harmonie entre leur corps, leur esprit et leur souffle,
                favorisant ainsi leur bien-être global.
            @endif
        </p>
    </div>
</div>
