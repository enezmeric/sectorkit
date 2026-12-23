{!! '<'.'?xml version="1.0" encoding="UTF-8"?'.'>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
@foreach ($entries as $entry)
@foreach ($entry['urls'] as $url)
    <url>
        <loc>{{ $url }}</loc>
@if ($entry['updated'])
        <lastmod>{{ $entry['updated']->toDateString() }}</lastmod>
@endif
@foreach ($entry['urls'] as $code => $alternate)
        <xhtml:link rel="alternate" hreflang="{{ $code }}" href="{{ $alternate }}"/>
@endforeach
    </url>
@endforeach
@endforeach
</urlset>
