@php $now = app(App\Support\OpeningHours::class)->now(); @endphp
<x-site-layout :alternates="App\Support\Schema::alternates('home')" :schema="App\Support\Schema::business()">
    <section class="doctor-hero wrap">
        <div class="plate plate-large">
            <h1>{{ setting('name', config('app.name')) }}</h1>
            <p class="plate-title">{{ setting('tagline') }}</p>
            <p class="plate-intro">{{ setting('intro') }}</p>
            <p class="plate-foot">
                <span @class(['status', 'is-open' => $now['open']])>{{ $now['text'] }}</span>
                @if (setting('phone'))<a href="tel:{{ preg_replace('/[^0-9+]/', '', setting('phone')) }}">{{ setting('phone') }}</a>@endif
            </p>
        </div>
        <div class="next">
            <h2>{{ label('appointment.next') }}</h2>
            @if ($nextTimes)
                @include('site.partials.times', ['days' => $nextTimes])
                <a class="button" href="{{ lroute('appointment') }}">{{ label('appointment.more') }}</a>
            @else
                <p>{{ label('appointment.none') }}</p>
            @endif
            <p class="emergency">{{ label('emergency') }}</p>
        </div>
    </section>

    @if ($services->isNotEmpty())
        <section class="section wrap">
            <div class="section-head"><h2>{{ label('services') }}</h2><p>{{ label('services_intro') }}</p></div>
            @include(sector()->view('partials.service-list'))
        </section>
    @endif

    @if ($team->isNotEmpty())
        <section class="section wash">
            <div class="wrap">
                <div class="section-head"><h2>{{ label('team') }}</h2><p>{{ label('team_intro') }}</p></div>
                <div class="members">@foreach ($team as $member) @include('sector::partials.member') @endforeach</div>
            </div>
        </section>
    @endif

    <section class="section wrap split">
        @if ($faqs->isNotEmpty())
            <div><h2>{{ label('faq') }}</h2>@include('site.partials.faqs')</div>
        @endif
        <div><h2>{{ label('hours.title') }}</h2>@include('site.partials.hours')</div>
    </section>

    @if ($posts->isNotEmpty())
        <section class="section wrap">
            <div class="section-head"><h2>{{ label('posts') }}</h2><a href="{{ lroute('posts.index') }}">{{ label('all_posts') }}</a></div>
            @include('site.partials.post-list')
        </section>
    @endif

    <section class="section wash">
        <div class="wrap"><h2>{{ label('reach.title') }}</h2>@include('site.partials.reach')</div>
    </section>
</x-site-layout>
