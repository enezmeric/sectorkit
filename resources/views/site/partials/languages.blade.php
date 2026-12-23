@if (count($links) > 1)
    <ul class="langs" aria-label="{{ label('language') }}">
        @foreach ($links as $code => $url)
            <li>
                <a href="{{ $url }}" hreflang="{{ $code }}" lang="{{ $code }}" aria-label="{{ App\Support\Locales::name($code) }}" @if ($code === app()->getLocale()) aria-current="true" @endif>
                    @if (App\Support\Locales::flag($code))<img src="{{ App\Support\Locales::flag($code) }}" alt="" width="24" height="16">@endif
                    <span>{{ Str::upper($code) }}</span>
                </a>
            </li>
        @endforeach
    </ul>
@endif
