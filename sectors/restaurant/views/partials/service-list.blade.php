{{-- The menu. A dish without a photo gets an empty plate. --}}
<ul class="dishes">
    @foreach ($services as $service)
        <li>
            <a href="{{ lroute('services.show', $service->t('slug')) }}">
                @if ($service->image)<img class="plate" src="{{ media($service->image) }}" alt="" loading="lazy">@else<span class="plate is-empty"></span>@endif
                <span class="dish-name">{{ $service->t('title') }}</span>
                <span class="dish-price">{{ $service->t('price') }}</span>
                <span class="dish-text">{{ $service->t('summary') }}</span>
            </a>
        </li>
    @endforeach
</ul>
