{{-- The animals stand in a row from big to small, the words use the room that leaves. An own photo gets a normal frame. --}}
@php
    $now = app(App\Support\OpeningHours::class)->now();
    $cover = setting('cover_image');
@endphp
<section @class(['animals', 'is-row' => $cover && str_ends_with($cover, 'hero.webp')])>
    <div class="wrap">
        <div class="animals-text">
            <h1>{{ setting('name', config('app.name')) }}</h1>
            <p class="lead">{{ setting('intro') }}</p>
            <p class="actions">
                @if (sector()->has('appointments'))<a class="button" href="{{ lroute('appointment') }}">{{ label('book') }}</a>@endif
                <span @class(['status', 'is-open' => $now['open']])>{{ $now['text'] }}</span>
            </p>
        </div>
    </div>
    @if ($cover)<img class="animals-photo" src="{{ media($cover) }}" alt="" fetchpriority="high">@endif
</section>
@include('site.partials.urgent')
@include('sector::partials.trail')
