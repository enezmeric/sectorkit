<ul class="care">
    @foreach ($services as $service)
        <li>
            <a href="{{ lroute('services.show', $service->t('slug')) }}">
                @if ($service->image)<img src="{{ media($service->image) }}" alt="" loading="lazy">@endif
                <span class="care-name">{{ $service->t('title') }}</span>
                <span class="care-summary">{{ $service->t('summary') }}</span>
                @if ($service->t('price'))<strong class="price">{{ $service->t('price') }}</strong>@endif
            </a>
        </li>
    @endforeach
</ul>
