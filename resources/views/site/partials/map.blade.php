{{-- The map comes from another company, so it loads only after the visitor opens it. --}}
@if ($map = App\Support\Place::embed())
    <details class="map">
        <summary><span>{{ label('reach.show_map') }}</span> <small>{{ label('reach.map_source', ['source' => parse_url($map, PHP_URL_HOST)]) }}</small></summary>
        <iframe src="{{ $map }}" title="{{ label('reach.map_title', ['name' => setting('name', config('app.name'))]) }}" loading="lazy" allowfullscreen></iframe>
    </details>
@endif
