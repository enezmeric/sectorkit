<x-admin-layout :title="__('admin.local_search')">
    <p class="hint is-intro">{{ __('admin.local.intro') }}</p>
    <section class="steps has-reasons">
        <h2>{{ __('admin.local.here') }}</h2>
        <ol>
            @foreach ($checks as $key => $check)
                <li @class(['is-done' => $check['done']])>
                    <span class="step-mark">@if ($check['done'])<x-icon name="check"/><span class="sr-only">{{ __('admin.done') }}</span>@endif</span>
                    <div>
                        @if ($check['link'])<a href="{{ $check['link'] }}">{{ __("admin.local.checks.{$key}.title") }}</a>@else<strong>{{ __("admin.local.checks.{$key}.title") }}</strong>@endif
                        <p>{{ __("admin.local.checks.{$key}.why") }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </section>
    <section>
        <h2>{{ __('admin.local.outside') }}</h2>
        <p class="muted">{{ __('admin.local.outside_intro') }}</p>
        <ul class="reasons">
            @foreach ($outside as $key => $link)
                <li>
                    @if ($link)<a href="{{ $link }}" target="_blank" rel="noopener">{{ __("admin.local.places.{$key}.title") }}</a>@else<strong>{{ __("admin.local.places.{$key}.title") }}</strong>@endif
                    <p>{{ __("admin.local.places.{$key}.why", ['sitemap' => route('sitemap')]) }}</p>
                </li>
            @endforeach
        </ul>
    </section>
</x-admin-layout>
