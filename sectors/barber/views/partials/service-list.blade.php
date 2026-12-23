{{-- The letter board on the wall: what it is, how long it takes and what it costs. --}}
<ul class="board">
    @foreach ($services as $service)
        <li>
            <a href="{{ lroute('services.show', $service->t('slug')) }}">
                <span class="board-name">{{ $service->t('title') }}</span>
                <span class="board-line"></span>
                <span class="board-price">{{ $service->t('price') }}</span>
                @if ($service->duration)<span class="board-time">{{ label('minutes', ['count' => $service->duration]) }}</span>@endif
            </a>
        </li>
    @endforeach
</ul>
