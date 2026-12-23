@if (sector()->actions() || setting('phone'))
    <section class="closing">
        <div class="wrap">
            <h2>{{ label('closing.title') }}</h2>
            <p>{{ label('closing.text') }}</p>
            <p class="actions">
                @foreach (sector()->actions() as $action)<a class="button is-light" href="{{ $action['url'] }}">{{ $action['text'] }}</a>@endforeach
                @if (setting('phone'))<a class="closing-phone" href="tel:{{ preg_replace('/[^0-9+]/', '', setting('phone')) }}">{{ setting('phone') }}</a>@endif
            </p>
        </div>
    </section>
@endif
