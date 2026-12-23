{{-- Somebody walked across the page. --}}
<svg class="trail" viewBox="0 0 1200 90" aria-hidden="true" focusable="false">
    <defs>
        <g id="paw">
            <path d="M0-3C5-3 11 4 11 10C11 15 6 16 0 14C-6 16-11 15-11 10C-11 4-5-3 0-3Z"/>
            <ellipse cx="-12" cy="-4" rx="4" ry="6" transform="rotate(-28 -12 -4)"/>
            <ellipse cx="-4.500" cy="-12" rx="4.200" ry="6.500" transform="rotate(-8 -4.500 -12)"/>
            <ellipse cx="4.500" cy="-12" rx="4.200" ry="6.500" transform="rotate(8 4.500 -12)"/>
            <ellipse cx="12" cy="-4" rx="4" ry="6" transform="rotate(28 12 -4)"/>
        </g>
    </defs>
    @for ($step = 0; $step < 16; $step++)
        <use href="#paw" transform="translate({{ 40 + $step * 74 }} {{ round(45 + ($step % 2 ? 17 : -17) + 9 * sin($step / 2.2)) }}) rotate({{ 88 + round(10 * cos($step / 2.2)) }})"/>
    @endfor
</svg>
