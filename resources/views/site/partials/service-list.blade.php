<ul class="services">
    @foreach ($services as $service)
        <li>
            <a href="{{ lroute('services.show', $service->t('slug')) }}">
                @if ($service->image)<img src="{{ media($service->image) }}" alt="" loading="lazy">@endif
                <h3>{{ $service->t('title') }}</h3>
                <p>{{ $service->t('summary') }}</p>
            </a>
        </li>
    @endforeach
</ul>
