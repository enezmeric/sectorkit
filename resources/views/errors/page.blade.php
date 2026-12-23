@php
    // Errors can happen before the language is known, and even without a database.
    $locale = in_array(request()->segment(1), App\Support\Locales::codes(), true) ? request()->segment(1) : App\Support\Locales::default();
    app()->setLocale($locale);
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ __("site.errors.{$code}.title") }}</title>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <link rel="stylesheet" href="{{ asset('sector/theme.css') }}">
</head>
<body>
    <main class="page wrap narrow">
        <h1>{{ __("site.errors.{$code}.title") }}</h1>
        <p class="lead">{{ __("site.errors.{$code}.text") }}</p>
        <p class="actions"><a class="button" href="{{ url("/{$locale}") }}">{{ __('site.errors.back') }}</a></p>
    </main>
</body>
</html>
