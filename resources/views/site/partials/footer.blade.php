@php $pages = App\Models\Page::query()->published()->get(); @endphp
<footer class="footer">
    <div class="wrap footer-row">
        <div>
            <strong>{{ setting('name', config('app.name')) }}</strong>
            <p>{{ setting('address') }}</p>
        </div>
        <div class="footer-links">
            @if (setting('phone'))
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', setting('phone')) }}">{{ setting('phone') }}</a>
            @endif
            @if (setting('email'))
                <a href="mailto:{{ setting('email') }}">{{ setting('email') }}</a>
            @endif
            @foreach (App\Support\Profiles::all() as $name => $url)
                <a href="{{ $url }}" rel="me noopener">{{ $name }}</a>
            @endforeach
        </div>
        <div class="footer-links">
            @foreach ($pages as $page)
                <a href="{{ lroute('pages.show', $page->t('slug')) }}">{{ $page->t('title') }}</a>
            @endforeach
            @if (setting('show_credit', true))
                <span class="credit">{{ label('credit') }} <a href="https://github.com/enezmeric/sectorkit">SectorKit</a></span>
            @endif
        </div>
    </div>
</footer>
