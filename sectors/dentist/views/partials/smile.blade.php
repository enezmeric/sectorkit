{{-- Sixteen teeth above, sixteen below. Each one hangs on the curve of the gum and gets smaller towards the back. --}}
@php
    $gum = fn (float $t) => 26 + 96 * (1 - $t * $t);
    $jaw = fn (float $t) => 26 + 372 * (1 - $t * $t);
    $rows = [
        // Widths from the middle outwards, the share of the open mouth they fill, and where they start.
        ['upper', [1.2, .92, .95, .82, .8, .95, .8, .6], .53],
        ['lower', [.72, .76, .84, .84, .84, 1.12, .95, .7], .40],
    ];
    $teeth = [];

    foreach ($rows as [$row, $widths, $share]) {
        $unit = .965 / array_sum($widths);
        $from = 0;
        foreach ($widths as $width) {
            $to = $from + $width * $unit;
            foreach ([1, -1] as $side) {
                $points = [];
                foreach ([[$from, 0], [$to, 0], [$to, 1], [$from, 1]] as [$t, $end]) {
                    $depth = ($jaw($t) - $gum($t)) * $share * $end;
                    $x = 720 + $side * (690 * $t + ($t === $from ? 7 : -7));
                    $points[] = round($x, 1).','.round($row === 'upper' ? $gum($t) + 4 + $depth : $jaw($t) - 4 - $depth, 1);
                }
                $teeth[] = [$row, implode(' ', $points)];
            }
            $from = $to;
        }
    }
@endphp
<svg class="smile" viewBox="0 0 1440 430" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
    <path class="mouth" d="M12 20Q720 218 1428 20Q720 806 12 20Z"/>
    @foreach ($teeth as [$row, $points])<polygon class="tooth is-{{ $row }}" points="{{ $points }}"/>@endforeach
</svg>
