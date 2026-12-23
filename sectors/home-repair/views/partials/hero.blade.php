{{-- A pegboard: the first six services hang on it, each with its tool. Lift a tool and its painted outline stays behind. --}}
@php($now = app(App\Support\OpeningHours::class)->now())
<section class="board">
    <div class="wrap board-grid">
        <div>
            <h1>{{ setting('name', config('app.name')) }}</h1>
            <p class="lead">{{ setting('intro') }}</p>
            <p class="actions">
                @foreach (sector()->actions() as $action)<a @class(['button', 'is-light' => ! $loop->first]) href="{{ $action['url'] }}">{{ $action['text'] }}</a>@endforeach
            </p>
            <p @class(['status', 'is-open' => $now['open']])>{{ $now['text'] }}</p>
        </div>
        @if (setting('cover_image'))<div class="pinned"><img src="{{ media(setting('cover_image')) }}" alt="" fetchpriority="high"></div>@endif
    </div>
    @if ($services->isNotEmpty())
        <nav class="wrap" aria-label="{{ label('services') }}">
            <ul class="tools">
                @foreach ($services->take(6) as $service)
                    <li>
                        <a href="{{ lroute('services.show', $service->t('slug')) }}">
                            @include(sector()->view('partials.tool'), ['words' => implode(' ', $service->title ?? [])])
                            <span class="tag">{{ $service->t('title') }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
    @endif
</section>
@include('site.partials.urgent')
