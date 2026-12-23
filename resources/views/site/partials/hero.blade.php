<section @class(['hero wrap', 'has-photo' => setting('cover_image')])>
    <div class="hero-text">
        <h1>{{ setting('name', config('app.name')) }}</h1>
        <p class="lead">{{ setting('intro') }}</p>
        @if (sector()->has('appointments'))
            <p class="actions"><a class="button" href="{{ lroute('appointment') }}">{{ label('book') }}</a></p>
        @endif
    </div>
    @if (setting('cover_image'))
        <img class="hero-photo" src="{{ media(setting('cover_image')) }}" alt="" fetchpriority="high">
    @endif
</section>
