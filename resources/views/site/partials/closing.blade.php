@if (sector()->has('appointments') || setting('phone'))
    <section class="closing">
        <div class="wrap">
            <h2>{{ label('closing.title') }}</h2>
            <p>{{ label('closing.text') }}</p>
            <p class="actions">
                @if (sector()->has('appointments'))<a class="button is-light" href="{{ lroute('appointment') }}">{{ label('book') }}</a>@endif
                @if (setting('phone'))<a class="closing-phone" href="tel:{{ preg_replace('/[^0-9+]/', '', setting('phone')) }}">{{ setting('phone') }}</a>@endif
            </p>
        </div>
    </section>
@endif
