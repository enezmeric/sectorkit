{{-- Sub-clauses: 2.1, 2.2, 2.3. The numbers come from theme.css and follow the order in the panel. --}}
<ul class="clauses">
    @foreach ($services as $service)
        <li>
            <a href="{{ lroute('services.show', $service->t('slug')) }}">
                <span class="clause-name">{{ $service->t('title') }}</span>
                <span class="clause-text">{{ $service->t('summary') }}</span>
                @if ($service->t('price'))<strong class="price">{{ $service->t('price') }}</strong>@endif
            </a>
        </li>
    @endforeach
</ul>
