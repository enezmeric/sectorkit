{{-- Pictures cut in the shape of a tooth. --}}
<ul class="treatments">
    @foreach ($services as $service)
        <li>
            <a href="{{ lroute('services.show', $service->t('slug')) }}">
                @if ($service->image)<img src="{{ media($service->image) }}" alt="" loading="lazy">@else<span class="no-photo"></span>@endif
                <span class="treatment-text">
                    <span class="treatment-name">{{ $service->t('title') }}</span>
                    <span class="treatment-summary">{{ $service->t('summary') }}</span>
                    @if ($service->t('price'))<strong class="price">{{ $service->t('price') }}</strong>@endif
                </span>
            </a>
        </li>
    @endforeach
</ul>
