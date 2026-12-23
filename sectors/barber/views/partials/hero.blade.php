{{-- The shop front: the barber at work, the striped pole, and what is open today. --}}
@php $now = app(App\Support\OpeningHours::class)->now(); @endphp
<section @class(['shopfront', 'has-photo' => setting('cover_image')])>
    @if (setting('cover_image'))
        <img class="shopfront-photo" src="{{ media(setting('cover_image')) }}" alt="" fetchpriority="high">
    @endif
    <div class="pole"></div>
    <div class="shopfront-text">
        <p class="shopfront-tag">{{ setting('tagline') }}</p>
        <h1>{{ setting('name', config('app.name')) }}</h1>
        <p class="lead">{{ setting('intro') }}</p>
        @if (sector()->has('appointments'))
            <p class="actions"><a class="button" href="{{ lroute('appointment') }}">{{ label('book') }}</a></p>
        @endif
        <p class="shopfront-foot">
            <span @class(['status', 'is-open' => $now['open']])>{{ $now['text'] }}</span>
            @if (setting('phone'))<a href="tel:{{ preg_replace('/[^0-9+]/', '', setting('phone')) }}">{{ setting('phone') }}</a>@endif
        </p>
    </div>
</section>
