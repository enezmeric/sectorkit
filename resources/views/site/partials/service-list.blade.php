<ul class="services">
    @foreach ($services as $service)
        <li>
            <a href="{{ lroute('services.show', $service->t('slug')) }}">
                <h3>{{ $service->t('title') }}</h3>
                <p>{{ $service->t('summary') }}</p>
            </a>
        </li>
    @endforeach
</ul>
