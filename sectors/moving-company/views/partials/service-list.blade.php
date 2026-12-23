{{-- Boxes with a label: what it is, what is in it, what it costs. --}}
<ul class="boxes">
    @foreach ($services as $service)
        <li>
            <a href="{{ lroute('services.show', $service->t('slug')) }}">
                @if ($service->image)<img src="{{ media($service->image) }}" alt="" loading="lazy">@endif
                <span class="box-label">
                    <span class="box-name">{{ $service->t('title') }}</span>
                    <span>{{ $service->t('summary') }}</span>
                    @if ($service->t('price'))<strong class="price">{{ $service->t('price') }}</strong>@endif
                </span>
            </a>
        </li>
    @endforeach
</ul>
