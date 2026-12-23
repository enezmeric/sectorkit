{{-- A pile of folded cloths, one per job. --}}
<ul class="cloths">
    @foreach ($services as $service)
        <li>
            <a href="{{ lroute('services.show', $service->t('slug')) }}">
                <span class="cloth">
                    <span class="cloth-name">{{ $service->t('title') }}</span>
                    <span class="cloth-text">{{ $service->t('summary') }}</span>
                    @if ($service->t('price'))<strong class="price">{{ $service->t('price') }}</strong>@endif
                </span>
                @if ($service->image)<img src="{{ media($service->image) }}" alt="" loading="lazy">@endif
            </a>
        </li>
    @endforeach
</ul>
