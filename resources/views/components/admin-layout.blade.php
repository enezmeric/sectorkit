@props(['title'])
@php
    $groups = [
        'inbox' => array_filter([
            ['admin.dashboard', [], __('admin.dashboard'), 0],
            sector()->has('appointments') ? ['admin.appointments.index', [], __('admin.appointments'), App\Models\Appointment::query()->where('status', 'pending')->where('starts_at', '>=', now())->count()] : null,
            ['admin.messages.index', [], __('admin.messages'), App\Models\Message::query()->whereNull('read_at')->count()],
        ]),
        'content' => collect(App\Admin\ContentTypes::all())->keys()
            ->map(fn ($type) => ['admin.content.index', [$type], in_array($type, ['faqs', 'pages'], true) ? __("admin.{$type}") : label($type), 0])->all(),
        'site' => [
            ['admin.schedule', [], __('admin.schedule'), 0],
            ['admin.settings', [], __('admin.settings_title'), 0],
            ['admin.account', [], __('admin.account'), 0],
        ],
    ];
    $isActive = fn (string $route, array $parameters) => request()->routeIs(Str::replaceLast('.index', '', $route).'*')
        && ($parameters === [] || request()->route('type') === $parameters[0]);
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $title }} | {{ setting('name', config('app.name')) }}</title>
    <link rel="icon" href="{{ asset('sector/icon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body class="shell">
    <a class="skip" href="#main">{{ label('skip') }}</a>
    <header class="side">
        <a class="side-name" href="{{ route('admin.dashboard') }}">{{ setting('name', config('app.name')) }}</a>
        <nav aria-label="{{ label('menu') }}">
            @foreach ($groups as $group => $links)
                <p>{{ __("admin.{$group}") }}</p>
                <ul>
                    @foreach ($links as [$route, $parameters, $text, $count])
                        <li><a href="{{ route($route, $parameters) }}" @if ($isActive($route, $parameters)) aria-current="page" @endif>{{ $text }} @if ($count)<span class="count">{{ $count }}</span>@endif</a></li>
                    @endforeach
                </ul>
            @endforeach
        </nav>
        <div class="side-end">
            <a href="{{ lroute('home') }}" target="_blank" rel="noopener">{{ __('admin.view_site') }}</a>
            <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="link">{{ __('admin.sign_out') }}</button></form>
        </div>
    </header>
    <main id="main">
        <div class="top"><h1>{{ $title }}</h1>{{ $actions ?? '' }}</div>
        @if (session('status'))<p class="flash" role="status">{{ session('status') }}</p>@endif
        @if ($errors->any())<p class="flash is-error" role="alert">{{ $errors->has('status') ? $errors->first('status') : __('admin.errors') }}</p>@endif
        {{ $slot }}
    </main>
</body>
</html>
