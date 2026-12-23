{{-- The introduction starts as small print and grows with every word. The last two are marked. --}}
@php
    $now = app(App\Support\OpeningHours::class)->now();
    $words = preg_split('/\s+/u', trim((string) setting('intro')), -1, PREG_SPLIT_NO_EMPTY);
    $last = max(1, count($words) - 1);
@endphp
<section class="contract">
    <div class="wrap">
        <h1>{{ setting('name', config('app.name')) }}</h1>
        @if (setting('tagline'))<p class="contract-place">{{ setting('tagline') }}</p>@endif
        <p class="small-print">
            @foreach ($words as $word)
                <span class="size-{{ (int) round($loop->index / $last * 9) }}{{ $loop->remaining < 2 ? ' is-marked' : '' }}">{{ $word }} </span>
            @endforeach
        </p>
        <p class="actions">
            @if (sector()->has('appointments'))<a class="button" href="{{ lroute('appointment') }}">{{ label('book') }}</a>@endif
            @if (setting('phone'))<a class="contract-phone" href="tel:{{ preg_replace('/[^0-9+]/', '', setting('phone')) }}">{{ setting('phone') }}</a>@endif
            <span @class(['status', 'is-open' => $now['open']])>{{ $now['text'] }}</span>
        </p>
    </div>
</section>
@include('site.partials.urgent')
