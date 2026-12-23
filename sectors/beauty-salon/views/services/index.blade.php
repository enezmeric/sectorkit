{{-- The shade card as on the home page, then every treatment with its photo. --}}
<x-site-layout :title="label('services')" :alternates="App\Support\Schema::alternates('services.index')">
    <div class="page wrap">
        <div class="section-head"><h1>{{ label('services') }}</h1><p>{{ label('services_intro') }}</p></div>
        @if ($services->isEmpty())
            <p>{{ label('nothing_yet') }}</p>
        @else
            @include('sector::partials.service-list')
            <div class="after-shades">@include('site.partials.service-list')</div>
        @endif
    </div>
</x-site-layout>
