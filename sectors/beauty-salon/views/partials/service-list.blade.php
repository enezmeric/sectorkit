{{-- The shade card: every treatment in the colour of its nail, with time and price. --}}
<ul class="shades polish">
    @foreach ($services as $service)
        <li>
            <a href="{{ lroute('services.show', $service->t('slug')) }}">
                <span class="shade"></span>
                <span class="shade-name">{{ $service->t('title') }}</span>
                <span class="shade-price">{{ $service->t('price') }}</span>
                <span class="shade-text">{{ $service->t('summary') }} @if ($service->duration)<span class="shade-time">{{ label('minutes', ['count' => $service->duration]) }}</span>@endif</span>
            </a>
        </li>
    @endforeach
</ul>
