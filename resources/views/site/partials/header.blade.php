@php
    $nav = collect(['services.index' => 'services', 'team.index' => 'team', 'posts.index' => 'posts', 'contact' => 'contact'])
        ->filter(fn (string $key) => setting("menu_{$key}", true));
    $active = fn (string $route) => request()->routeIs(app()->getLocale().'.'.Str::before($route, '.').'*');
@endphp
@if (setting('notice'))
    <p class="notice"><span class="wrap">{{ setting('notice') }}</span></p>
@endif
<header class="header">
    <div class="wrap header-row">
        <a class="brand" href="{{ lroute('home') }}">
            @if (setting('logo'))
                <img src="{{ media(setting('logo')) }}" alt="{{ setting('name', config('app.name')) }}">
            @else
                {{ setting('name', config('app.name')) }}
            @endif
        </a>
        <nav class="nav" aria-label="{{ label('menu') }}">
            @foreach ($nav as $route => $key)
                <a href="{{ lroute($route) }}" @if ($active($route)) aria-current="page" @endif>{{ label($key) }}</a>
            @endforeach
        </nav>
        <div class="header-end">
            @include('site.partials.languages')
            @if ($action = sector()->actions()[0] ?? null)
                <a class="button" href="{{ $action['url'] }}"><span class="on-wide">{{ $action['text'] }}</span><span class="on-phone">{{ $action['short'] }}</span></a>
            @endif
        </div>
        <details class="menu">
            <summary>{{ label('menu') }}</summary>
            <nav aria-label="{{ label('menu') }}">
                @foreach ($nav as $route => $key)
                    <a href="{{ lroute($route) }}" @if ($active($route)) aria-current="page" @endif>{{ label($key) }}</a>
                @endforeach
            </nav>
        </details>
    </div>
</header>
