<x-site-layout :title="$member->name" :description="$member->t('title')" :alternates="App\Support\Schema::alternates('team.show', $member)">
    <div class="page wrap with-aside">
        <article>
            <div class="profile">
                @if ($member->photo)<img class="portrait" src="{{ media($member->photo) }}" alt="{{ $member->name }}">@endif
                <div>
                    <h1>{{ $member->name }}</h1>
                    <p class="lead">{{ $member->t('title') }}</p>
                    <div class="prose">{{ markdown($member->t('bio')) }}</div>
                </div>
            </div>
            @if ($services->isNotEmpty())
                <h2>{{ label('services') }}</h2>
                <ul class="plain">@foreach ($services as $service)<li><a href="{{ lroute('services.show', $service->t('slug')) }}">{{ $service->t('title') }}</a></li>@endforeach</ul>
            @endif
            @if ($member->credentialLines())
                <h2>{{ label('credentials') }}</h2>
                <ul class="plain">@foreach ($member->credentialLines() as $line)<li>{{ $line }}</li>@endforeach</ul>
            @endif
        </article>
        @if ($days->isNotEmpty())
            <aside class="next">
                <h2>{{ label('appointment.next') }}</h2>
                @include('site.partials.times', ['days' => $days->map(fn ($times) => $times->map(fn ($time) => ['time' => $time, 'member' => $member])->all())])
                <a class="button" href="{{ lroute('appointment', ['with' => $member->id]) }}">{{ label('appointment.more') }}</a>
            </aside>
        @endif
    </div>
</x-site-layout>
