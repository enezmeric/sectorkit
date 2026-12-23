<x-site-layout :title="label('services')" :alternates="App\Support\Schema::alternates('services.index')">
    <div class="page wrap">
        <div class="section-head"><h1>{{ label('services') }}</h1><p>{{ label('services_intro') }}</p></div>
        @if ($services->isEmpty())<p>{{ label('nothing_yet') }}</p>@endif
        @include(sector()->view('partials.service-list'))
    </div>
</x-site-layout>
