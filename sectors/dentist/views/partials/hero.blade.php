{{-- An open smile with all thirty-two teeth. --}}
@php $now = app(App\Support\OpeningHours::class)->now(); @endphp
<section class="smile-hero">
    <div @class(['wrap', 'smile-top', 'has-photo' => setting('cover_image')])>
        <div>
            <h1>{{ setting('name', config('app.name')) }}</h1>
            <p class="lead">{{ setting('intro') }}</p>
            <p class="actions">
                @if (sector()->has('appointments'))<a class="button" href="{{ lroute('appointment') }}">{{ label('book') }}</a>@endif
                <span @class(['status', 'is-open' => $now['open']])>{{ $now['text'] }}</span>
            </p>
        </div>
        @if (setting('cover_image'))<img class="smile-photo" src="{{ media(setting('cover_image')) }}" alt="" fetchpriority="high">@endif
    </div>
    @include('sector::partials.smile')
</section>
@include('site.partials.urgent')
