<section @class(['hero wrap', 'has-photo' => setting('cover_image')])>
    <div class="hero-text">
        <h1>{{ setting('name', config('app.name')) }}</h1>
        <p class="lead">{{ setting('intro') }}</p>
        @if (sector()->actions())
            <p class="actions">@foreach (sector()->actions() as $action)<a class="button" href="{{ $action['url'] }}">{{ $action['text'] }}</a>@endforeach</p>
        @endif
    </div>
    @if (setting('cover_image'))
        <img class="hero-photo" src="{{ media(setting('cover_image')) }}" alt="" fetchpriority="high">
    @endif
</section>
