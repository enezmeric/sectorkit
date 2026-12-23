<x-site-layout :title="$service->t('title')" :description="$service->t('summary')" :alternates="App\Support\Schema::alternates('services.show', $service)">
    <div class="page wrap with-aside">
        <article>
            <h1>{{ $service->t('title') }}</h1>
            <p class="lead">{{ $service->t('summary') }}</p>
            <p class="actions">
                @if (sector()->has('appointments'))<a class="button" href="{{ lroute('appointment', ['service' => $service->id]) }}">{{ label('book') }}</a>@endif
                @if ($service->t('price'))<strong class="price">{{ $service->t('price') }}</strong>@endif
                @if ($service->duration)<span class="muted">{{ label('minutes', ['count' => $service->duration]) }}</span>@endif
            </p>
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
