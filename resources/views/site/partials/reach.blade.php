<dl class="reach">
    @if (setting('address'))
        <div>
            <dt>{{ label('reach.address') }}</dt>
            <dd>
                {{ setting('address') }}
                @if (setting('directions'))<p class="muted">{{ setting('directions') }}</p>@endif
                @if ($map = App\Support\Place::link())<a href="{{ $map }}" rel="noopener">{{ label('reach.map') }}</a>@endif
                @if ($route = App\Support\Place::directions())<a class="route" href="{{ $route }}" rel="noopener">{{ label('reach.directions') }}</a>@endif
            </dd>
        </div>
    @endif
    @if (setting('phone'))
        <div><dt>{{ label('reach.phone') }}</dt><dd><a href="tel:{{ preg_replace('/[^0-9+]/', '', setting('phone')) }}">{{ setting('phone') }}</a></dd></div>
    @endif
    @if (setting('whatsapp'))
        <div><dt>{{ label('reach.whatsapp') }}</dt><dd><a href="https://wa.me/{{ preg_replace('/\D/', '', setting('whatsapp')) }}" rel="noopener">{{ setting('whatsapp') }}</a></dd></div>
    @endif
    @if (setting('email'))
        <div><dt>{{ label('reach.email') }}</dt><dd><a href="mailto:{{ setting('email') }}">{{ setting('email') }}</a></dd></div>
    @endif
</dl>
