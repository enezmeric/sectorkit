@php
    $nav = collect(['services.index' => 'services', 'team.index' => 'team', 'posts.index' => 'posts', 'contact' => 'contact']);
    $active = fn (string $route) => request()->routeIs(app()->getLocale().'.'.Str::before($route, '.').'*');
@endphp
@if (setting('notice'))
    <p class="notice"><span class="wrap">{{ setting('notice') }}</span></p>
@endif
<header class="header">
    <div class="wrap header-row">
        <a class="brand" href="{{ lroute('home') }}">{{ setting('name', config('app.name')) }}</a>
        <nav class="nav" aria-label="{{ label('menu') }}">
            @foreach ($nav as $route => $key)
                <a href="{{ lroute($route) }}" @if ($active($route)) aria-current="page" @endif>{{ label($key) }}</a>
            @endforeach
        </nav>
        <div class="header-end">
            @foreach ($links as $code => $url)
                @if ($code !== app()->getLocale())
                    <a class="lang" href="{{ $url }}" hreflang="{{ $code }}" lang="{{ $code }}" aria-label="{{ App\Support\Locales::name($code) }}">{{ Str::upper($code) }}</a>
                @endif
            @endforeach
            @if (sector()->has('appointments'))
                <a class="button" href="{{ lroute('appointment') }}">{{ label('book') }}</a>
            @endif
        </div>
        <details class="menu">
            <summary>{{ label('menu') }}</summary>
            <nav aria-label="{{ label('menu') }}">
                @foreach ($nav as $route => $key)
                    <a href="{{ lroute($route) }}" @if ($active($route)) aria-current="page" @endif>{{ label($key) }}</a>
                @endforeach
                @foreach ($links as $code => $url)
                    @if ($code !== app()->getLocale())
                        <a href="{{ $url }}" hreflang="{{ $code }}" lang="{{ $code }}">{{ App\Support\Locales::name($code) }}</a>
                    @endif
                @endforeach
            </nav>
        </details>
    </div>
</header>
