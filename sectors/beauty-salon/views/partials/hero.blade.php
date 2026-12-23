{{-- Ten painted nails on one line, each leading to a treatment. The cover photo is the big one at the end. --}}
@php
    $now = app(App\Support\OpeningHours::class)->now();
    $nails = App\Models\Service::query()->published()->limit(10)->get();
@endphp
<section @class(['ten', 'has-photo' => setting('cover_image')])>
    <div class="wrap ten-row">
        <div class="ten-text">
            <h1>{{ setting('name', config('app.name')) }}</h1>
            <p class="lead">{{ setting('intro') }}</p>
            <p class="actions">
                @if (sector()->has('appointments'))<a class="button" href="{{ lroute('appointment') }}">{{ label('book') }}</a>@endif
                <span @class(['status', 'is-open' => $now['open']])>{{ $now['text'] }}</span>
            </p>
        </div>
        @if ($nails->isNotEmpty())
            <ul class="nails polish">
                @foreach ($nails as $service)
                    <li><a href="{{ lroute('services.show', $service->t('slug')) }}"><span>{{ $service->t('title') }}</span></a></li>
                @endforeach
            </ul>
        @endif
        @if (setting('cover_image'))
            <img class="ten-photo" src="{{ media(setting('cover_image')) }}" alt="" fetchpriority="high">
        @endif
    </div>
</section>
