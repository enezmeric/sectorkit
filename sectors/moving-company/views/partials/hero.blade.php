{{-- A house with a lift outside: the first five services are its floors, from the top down. --}}
@php
    $now = app(App\Support\OpeningHours::class)->now();
    $floors = $services->take(5)->values();
@endphp
<section class="move">
    <div class="wrap move-grid">
        <div class="move-text">
            <h1>{{ setting('name', config('app.name')) }}</h1>
            <p class="lead">{{ setting('intro') }}</p>
            <p class="actions">
                @foreach (sector()->actions() as $action)<a class="button" href="{{ $action['url'] }}">{{ $action['text'] }}</a>@endforeach
                @if (setting('phone'))<a class="move-phone" href="tel:{{ preg_replace('/[^0-9+]/', '', setting('phone')) }}">{{ setting('phone') }}</a>@endif
            </p>
            <p @class(['status', 'is-open' => $now['open']])>{{ $now['text'] }}</p>
        </div>
        @if ($floors->isNotEmpty())
            <nav class="house" aria-label="{{ label('services') }}">
                <ul>
                    @foreach ($floors as $floor)
                        <li><a href="{{ lroute('services.show', $floor->t('slug')) }}"><b aria-hidden="true">{{ $loop->remaining }}</b> <span>{{ $floor->t('title') }}</span></a></li>
                    @endforeach
                </ul>
                <svg class="ladder" viewBox="0 0 160 500" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="M6 20 116 500M34 20 144 500"/><path class="rungs" d="M12 44h28M21 84h28M30 124h28M39 164h28M49 204h28M58 244h28M67 284h28M76 324h28M85 364h28M94 404h28M104 444h28M113 484h28"/></svg>
                <span class="load" aria-hidden="true"></span>
            </nav>
        @endif
    </div>
</section>
@if (setting('cover_image'))<img class="move-photo" src="{{ media(setting('cover_image')) }}" alt="" fetchpriority="high">@endif
