<x-site-layout :title="$service->t('title')" :description="$service->t('summary')" :alternates="App\Support\Schema::alternates('services.show', $service)" :schema="App\Support\Schema::service($service)">
    <div class="page wrap with-aside">
        <article>
            <h1>{{ $service->t('title') }}</h1>
            <p class="lead">{{ $service->t('summary') }}</p>
            <p class="actions">
                @foreach (sector()->actions($service) as $action)<a class="button" href="{{ $action['url'] }}">{{ $action['text'] }}</a>@endforeach
                @if ($service->t('price'))<strong class="price">{{ $service->t('price') }}</strong>@endif
                @if ($service->duration && sector()->offers('appointments'))<span class="muted">{{ label('minutes', ['count' => $service->duration]) }}</span>@endif
            </p>
            @if ($people->isNotEmpty())
                <p class="muted done-by">{{ label('done_by') }} @foreach ($people as $person)<a href="{{ lroute('team.show', $person->t('slug')) }}">{{ $person->name }}</a>@if (! $loop->last), @endif @endforeach</p>
            @endif
            @if ($service->image)<img class="cover" src="{{ media($service->image) }}" alt="">@endif
            <div class="prose">{{ markdown($service->t('body')) }}</div>
        </article>
        <aside>
            <h2>{{ label('other_services') }}</h2>
            <ul class="plain">
                @foreach ($services->where('id', '!=', $service->id) as $other)
                    <li><a href="{{ lroute('services.show', $other->t('slug')) }}">{{ $other->t('title') }}</a></li>
                @endforeach
            </ul>
        </aside>
    </div>
</x-site-layout>
