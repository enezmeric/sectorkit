@props(['title' => null, 'description' => null, 'alternates' => null, 'schema' => null, 'noindex' => false, 'image' => null])
@php
    $locales = App\Support\Locales::visible();
    // Pages that exist in every language pass their own URLs; others link to the home page of that language.
    $links = $alternates ?? collect($locales)->mapWithKeys(fn ($code) => [$code => lroute('home', [], $code)])->all();
    $siteName = setting('name', config('app.name'));
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? "{$title} | {$siteName}" : $siteName.' | '.setting('tagline') }}</title>
    <meta name="description" content="{{ $description ?? setting('meta_description') }}">
    @if ($noindex)
        <meta name="robots" content="noindex">
    @elseif ($alternates)
        <link rel="canonical" href="{{ $links[app()->getLocale()] }}">
        @foreach ($links as $code => $url)
            <link rel="alternate" hreflang="{{ $code }}" href="{{ $url }}">
        @endforeach
        <link rel="alternate" hreflang="x-default" href="{{ $links[App\Support\Locales::default()] ?? reset($links) }}">
    @endif
    <meta property="og:title" content="{{ $title ?? $siteName }}">
    <meta property="og:description" content="{{ $description ?? setting('meta_description') }}">
    @if ($image)
        <meta property="og:image" content="{{ $image }}">
    @endif
    <meta property="og:type" content="website">
    <meta property="og:locale" content="{{ app()->getLocale() }}">
    <link rel="icon" href="{{ asset('sector/icon.svg') }}" type="image/svg+xml">
    <link rel="preload" href="{{ asset('fonts/hanken-grotesk-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
    <link rel="stylesheet" href="{{ asset('sector/theme.css') }}?v={{ @filemtime(public_path('sector/theme.css')) }}">
    @if (setting('own_color', false))
        <link rel="stylesheet" href="{{ route('brand') }}?c={{ ltrim(setting('brand_color', ''), '#') }}">
    @endif
    @if ($schema)
        <script type="application/ld+json">{!! App\Support\Schema::json($schema) !!}</script>
    @endif
</head>
<body>
    <a class="skip" href="#main">{{ label('skip') }}</a>
    @include(sector()->view('partials.header'), ['links' => $links])
    <main id="main">{{ $slot }}</main>
    @include(sector()->view('partials.footer'))
    @include('site.partials.whatsapp')
</body>
</html>
