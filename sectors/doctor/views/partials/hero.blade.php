{{-- The practice as you find it: a room in daylight and the enamel plate beside the door. --}}
@php $now = app(App\Support\OpeningHours::class)->now(); @endphp
<section @class(['doctor-hero', 'has-photo' => setting('cover_image')])>
    @if (setting('cover_image'))
        <img class="doctor-photo" src="{{ media(setting('cover_image')) }}" alt="" fetchpriority="high">
    @endif
    <div class="wrap">
        <div class="plate plate-large">
            <h1>{{ setting('name', config('app.name')) }}</h1>
            <p class="plate-title">{{ setting('tagline') }}</p>
            <p class="plate-intro">{{ setting('intro') }}</p>
            <p class="plate-foot">
                <span @class(['status', 'is-open' => $now['open']])>{{ $now['text'] }}</span>
                @if (setting('phone'))<a href="tel:{{ preg_replace('/[^0-9+]/', '', setting('phone')) }}">{{ setting('phone') }}</a>@endif
            </p>
        </div>
    </div>
</section>
<p class="emergency"><span class="wrap">{{ label('emergency') }}</span></p>
