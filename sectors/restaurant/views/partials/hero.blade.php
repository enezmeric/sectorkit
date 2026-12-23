{{-- The dining room from above. Every table leads to its own reservation page. --}}
@php
    $now = app(App\Support\OpeningHours::class)->now();
    $tables = App\Models\TeamMember::query()->bookable()->limit(14)->get();
    $open = sector()->has('appointments');
@endphp
<section class="room">
    <div class="wrap room-row">
        <div class="room-text">
            <h1>{{ setting('name', config('app.name')) }}</h1>
            <p class="lead">{{ setting('intro') }}</p>
            <p class="actions">
                <a class="button" href="{{ lroute($open ? 'appointment' : 'services.index') }}">{{ label($open ? 'book' : 'services') }}</a>
                <span @class(['status', 'is-open' => $now['open']])>{{ $now['text'] }}</span>
            </p>
        </div>
        @if ($open && $tables->isNotEmpty())
            <nav class="plan" aria-label="{{ label('plan') }}">
                @foreach ($tables as $member)
                    <a href="{{ lroute('appointment', array_filter(['with' => $member->id, 'guests' => $member->seats ? min($member->seats, 8) : null])) }}">
                        @include('sector::partials.table')
                        <span class="sr-only">{{ $member->name }}, {{ $member->t('title') }}</span>
                        @if ($member->seats)<span class="plan-seats">{{ label('seats', ['count' => $member->seats]) }}</span>@endif
                    </a>
                @endforeach
            </nav>
        @endif
    </div>
</section>
@if (setting('cover_image'))
    <img class="feast" src="{{ media(setting('cover_image')) }}" alt="" fetchpriority="high">
@endif
