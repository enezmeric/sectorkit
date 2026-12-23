{{-- The cover picture lies under a layer of dust. The name is written into it with a finger, and one stripe is already clean. --}}
@php($now = app(App\Support\OpeningHours::class)->now())
<section class="dusty">
    <div class="pane">
        @if (setting('cover_image'))<img class="pane-photo" src="{{ media(setting('cover_image')) }}" alt="" fetchpriority="high">@endif
        <div class="dust">
            <h1 class="wrap"><span>{{ setting('name', config('app.name')) }}</span></h1>
            <span class="stripe" aria-hidden="true"></span>
        </div>
        <svg class="squeegee" viewBox="0 0 300 190" aria-hidden="true" focusable="false"><path fill="#14181a" d="M0 0h300v16H0z"/><path fill="#aab4b8" d="M4 16h292v20H4z"/><path fill="#ffc629" d="M96 36h108l-22 34h-14v104a18 18 0 0 1-36 0V70h-14z"/><path fill="#d99e0b" d="M132 92h36v10h-36zM132 112h36v10h-36zM132 132h36v10h-36z"/></svg>
    </div>
    <div class="wrap sill">
        <p class="lead">{{ setting('intro') }}</p>
        <div>
            <p class="actions">
                @foreach (sector()->actions() as $action)<a class="button" href="{{ $action['url'] }}">{{ $action['text'] }}</a>@endforeach
                @if (setting('phone'))<a class="sill-phone" href="tel:{{ preg_replace('/[^0-9+]/', '', setting('phone')) }}">{{ setting('phone') }}</a>@endif
            </p>
            <p @class(['status', 'is-open' => $now['open']])>{{ $now['text'] }}</p>
        </div>
    </div>
</section>
