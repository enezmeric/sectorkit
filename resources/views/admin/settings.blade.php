@php $hint = fn ($key) => Lang::has("admin.settings_hints.{$key}") ? __("admin.settings_hints.{$key}") : null; @endphp
<x-admin-layout :title="__('admin.settings_title')">
    <form method="post" action="{{ route('admin.settings.update') }}">
        @csrf @method('put')
        @foreach ($translated as $key)
            <div class="languages">
                @foreach (App\Support\Locales::codes() as $locale)
                    @include('admin.partials.input', [
                        'name' => "{$key}.{$locale}",
                        'text' => __("admin.settings.{$key}").' ('.App\Support\Locales::name($locale).')',
                        'value' => $settings->raw($key)[$locale] ?? '',
                        'rows' => in_array($key, ['intro', 'directions', 'meta_description', 'notice'], true) ? 3 : null,
                        'required' => $key === 'name' && $loop->first,
                        'lang' => $locale,
                        'hint' => $loop->first ? $hint($key) : null,
                    ])
                @endforeach
            </div>
        @endforeach
        <div class="short">
            @foreach ($plain as $key)
                @include('admin.partials.input', [
                    'name' => $key,
                    'text' => __("admin.settings.{$key}"),
                    'type' => ['email' => 'email', 'notification_email' => 'email', 'map_url' => 'url', 'retention_months' => 'number'][$key] ?? 'text',
                    'value' => $settings->raw($key) ?? ($key === 'retention_months' ? 12 : ''),
                    'hint' => $hint($key),
                ])
            @endforeach
        </div>
        <button class="button">{{ __('admin.save') }}</button>
    </form>
</x-admin-layout>
