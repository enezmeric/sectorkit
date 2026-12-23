<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ __('admin.sign_in') }} | {{ setting('name', config('app.name')) }}</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body class="login">
    <main>
        <h1>{{ setting('name', config('app.name')) }}</h1>
        <form method="post" action="{{ route('admin.login') }}">
            @csrf
            <div class="field">
                <label for="email">{{ __('admin.account_email') }}</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                @error('email')<p class="error" id="email-error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="password">{{ __('admin.password') }}</label>
                <input id="password" name="password" type="password" required autocomplete="current-password">
            </div>
            <label class="check"><input type="checkbox" name="remember" value="1"> <span>{{ __('admin.remember') }}</span></label>
            <button class="button">{{ __('admin.sign_in') }}</button>
        </form>
    </main>
</body>
</html>
