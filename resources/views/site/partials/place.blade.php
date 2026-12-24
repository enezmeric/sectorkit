{{-- Where the business is and when it is open. --}}
<section class="section wrap place">
    @if (setting('place_image'))
        <img class="place-photo" src="{{ media(setting('place_image')) }}" alt="" loading="lazy">
    @endif
    <div class="split">
        <div>
            <h2>{{ label('reach.title') }}</h2>
            @if (setting('about'))<div class="prose">{{ markdown(setting('about')) }}</div>@endif
            @include('site.partials.reach')
            @include('site.partials.map')
            @include('site.partials.areas')
        </div>
        <div class="panel"><h2>{{ label('hours.title') }}</h2>@include('site.partials.hours')</div>
    </div>
</section>
