{{-- The tool for a service, found by words in its title in any language. Add your own words here; without a match it is a spanner. --}}
@php
    $tool = collect([
        'wrench' => ['plumb', 'pipe', 'water', 'drain', 'tesisat', 'musluk', 'tıkan', 'kaçak'],
        'driver' => ['electr', 'light', 'lamp', 'elektr', 'aydınlat', 'avize'],
        'roller' => ['paint', 'wallpaper', 'boya', 'badana', 'duvar kâğıdı'],
        'trowel' => ['tile', 'plaster', 'floor', 'fayans', 'seramik', 'sıva', 'alçı', 'parke'],
        'drill' => ['mount', 'shel', 'assembl', 'carpent', 'montaj', 'raf', 'mobilya', 'marangoz'],
    ])->search(fn (array $known) => Str::contains(Str::lower($words), $known)) ?: 'spanner';

    $shape = [
        'wrench' => '<path class="metal" d="M34 8h28c14 0 22 9 22 22v62H70V34c0-6-3-10-9-10H34zM46 126V84L30 72V44h14l10 12h16v70z"/><path class="dark" d="M64 62h28v15H64z"/><rect class="grip" x="46" y="116" width="28" height="118" rx="14"/>',
        'driver' => '<path class="metal" d="M54 98h12v118l3 6-3 14H54l-3-14 3-6z"/><path class="grip" d="M46 10h28a10 10 0 0 1 10 10v64L72 104H48L36 84V20a10 10 0 0 1 10-10z"/><path class="dark" d="M49 24h5v52h-5zM66 24h5v52h-5z"/>',
        'roller' => '<path class="wire" d="M96 32h14v42H60v50"/><rect class="metal" x="8" y="12" width="90" height="40" rx="8"/><path class="paint" d="M8 34h90v10a8 8 0 0 1-8 8H16a8 8 0 0 1-8-8z"/><rect class="grip" x="47" y="116" width="26" height="118" rx="13"/>',
        'trowel' => '<path class="wire" d="M60 98v36"/><path class="metal" d="M20 126h80L60 236z"/><rect class="grip" x="46" y="10" width="28" height="100" rx="14"/>',
        'drill' => '<path class="metal" d="M84 50h14v32H84zM98 61h20v9H98z"/><path class="grip" d="M14 38h62a12 12 0 0 1 12 12v32a12 12 0 0 1-12 12H56l10 106H26L22 94h-8A12 12 0 0 1 2 82V50a12 12 0 0 1 12-12z"/><path class="dark" d="M56 102h12v24H59zM16 196h60v36H16z"/>',
        'spanner' => '<path class="metal" fill-rule="evenodd" d="M60 8a28 28 0 0 0-10 54v116a30 30 0 0 0-16 26v32l16-10v-22h20v22l16 10v-32a30 30 0 0 0-16-26V62A28 28 0 0 0 60 8zm0 14a14 14 0 1 1 0 28 14 14 0 0 1 0-28z"/>',
    ][$tool];
@endphp
<svg class="tool" viewBox="-6 0 132 244" aria-hidden="true" focusable="false"><g class="outline">{!! $shape !!}</g><g class="real">{!! $shape !!}</g></svg>
