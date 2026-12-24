{{-- A gear lever: the first five jobs are the gears, reverse calls the workshop. --}}
@php
    $now = app(App\Support\OpeningHours::class)->now();
    $gears = $services->take(5)->values();
    $phone = preg_replace('/[^0-9+]/', '', setting('phone', ''));
    $reverse = $phone && setting('show_urgent', true);
@endphp
<section class="garage">
    <div class="wrap garage-grid">
        <div>
            <h1>{{ setting('name', config('app.name')) }}</h1>
            <p class="lead">{{ setting('intro') }}</p>
            <p class="actions">
                @if ($phone)<a class="button is-phone" href="tel:{{ $phone }}">{{ setting('phone') }}</a>@endif
                @if (sector()->has('appointments'))<a class="button is-line" href="{{ lroute('appointment') }}">{{ label('book') }}</a>@endif
            </p>
            <dl class="garage-facts">
                <div><dt class="sr-only">{{ label('hours.title') }}</dt><dd @class(['status', 'is-open' => $now['open']])>{{ $now['text'] }}</dd></div>
                @if (setting('address'))
                    <div><dt class="sr-only">{{ label('reach.address') }}</dt><dd>@if ($map = App\Support\Place::link())<a href="{{ $map }}" rel="noopener">{{ setting('address') }}</a>@else{{ setting('address') }}@endif</dd></div>
                @endif
            </dl>
        </div>
        @if ($gears->isNotEmpty())
            <nav class="shifter" aria-label="{{ label('services') }}">
                <svg viewBox="0 0 600 300" aria-hidden="true" focusable="false"><path d="M100 40V260M300 40V260M500 40V260M100 150H500"/></svg>
                <ul>
                    @foreach ($gears as $gear)
                        <li class="gear-{{ $loop->iteration }}"><a href="{{ lroute('services.show', $gear->t('slug')) }}"><b aria-hidden="true">{{ $loop->iteration }}</b> <span>{{ $gear->t('title') }}</span></a></li>
                    @endforeach
                    @if ($reverse)<li class="gear-r"><a href="tel:{{ $phone }}"><b aria-hidden="true">R</b> <span>{{ label('urgent.title') }}</span></a></li>@endif
                </ul>
            </nav>
        @endif
    </div>
</section>
@include('site.partials.urgent')
@if (setting('cover_image'))<img class="garage-photo" src="{{ media(setting('cover_image')) }}" alt="" fetchpriority="high">@endif
