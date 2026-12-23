{{-- One table with its chairs, seen from above. Up to five seats it is round, above that it gets longer. --}}
@php
    $seats = max(1, min(14, $member->seats ?? 4));
    $round = $seats <= 5;
    $radius = $seats <= 2 ? 34 : 44;
    $side = intdiv($seats + 1, 2);
    $length = $side * 46 + 14;
    $width = $round ? 2 * $radius + 46 : $length + 24;
    $height = $round ? $width : 134;
    $chairs = [];

    for ($i = 0; $i < $seats; $i++) {
        if ($round) {
            $angle = 2 * M_PI * $i / $seats + ($seats === 2 ? 0 : M_PI / 4);
            $chairs[] = [$width / 2 + cos($angle) * ($radius + 9), $height / 2 + sin($angle) * ($radius + 9)];
        } else {
            $chairs[] = [($width - $length) / 2 + 30 + 46 * intdiv($i, 2), $i % 2 ? $height - 18 : 18];
        }
    }
@endphp
<svg class="table is-{{ $round ? ($seats <= 2 ? 'small' : 'round') : 'long' }}" viewBox="0 0 {{ $width }} {{ $height }}" width="{{ $width }}" height="{{ $height }}" aria-hidden="true">
    @foreach ($chairs as [$x, $y])<circle class="chair" cx="{{ round($x, 1) }}" cy="{{ round($y, 1) }}" r="13"/>@endforeach
    @if ($round)
        <circle class="cloth" cx="{{ $width / 2 }}" cy="{{ $height / 2 }}" r="{{ $radius }}"/>
    @else
        <rect class="cloth" x="{{ ($width - $length) / 2 }}" y="25" width="{{ $length }}" height="84" rx="5"/>
    @endif
    <text x="{{ $width / 2 }}" y="{{ $height / 2 }}" text-anchor="middle" dominant-baseline="central">{{ preg_match('/\d+/', $member->name, $number) ? $number[0] : Str::limit($member->name, 8, '') }}</text>
</svg>
