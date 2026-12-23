@php
    $titleColumn = App\Admin\ContentTypes::all()[$type]['title'];
    $heading = $record->exists
        ? (is_array($record->{$titleColumn}) ? $record->t($titleColumn) : $record->{$titleColumn})
        : __('admin.add_new');
    $public = ['services' => 'services.show', 'team' => 'team.show', 'posts' => 'posts.show', 'pages' => 'pages.show'][$type] ?? null;
    $isLive = $record->exists && ($type === 'posts' ? $record->published_at?->isPast() : $record->is_published);
    $locales = App\Support\Locales::codes();
@endphp
<x-admin-layout :title="$heading ?: __('admin.untitled')">
    @if ($public && $isLive)
        <x-slot:actions><a href="{{ lroute($public, $record->t('slug')) }}" target="_blank" rel="noopener">{{ __('admin.view_page') }}</a></x-slot>
    @endif
    <form method="post" enctype="multipart/form-data" action="{{ $record->exists ? route('admin.content.update', [$type, $record->id]) : route('admin.content.store', $type) }}">
        @csrf
        @if ($record->exists) @method('put') @endif

        @if (count($locales) > 1)<p class="hint">{{ __('admin.fallback_hint', ['language' => App\Support\Locales::name(App\Support\Locales::default())]) }}</p>@endif

        @foreach ($fields as $field)
            @php
                $text = __("admin.fields.{$field->name}");
                $hint = Lang::has("admin.hints.{$field->name}") ? __("admin.hints.{$field->name}") : null;
            @endphp
            @if ($field->translatable)
                <div class="languages">
                    @foreach ($locales as $locale)
                        @include('admin.partials.input', [
                            'name' => "{$field->name}.{$locale}",
                            'text' => $text.' ('.App\Support\Locales::name($locale).')',
                            'value' => $record->{$field->name}[$locale] ?? '',
                            'rows' => ['textarea' => 4, 'markdown' => 14][$field->type] ?? null,
                            'required' => $locale === App\Support\Locales::default() && in_array('required', $field->rules, true),
                            'lang' => $locale,
                            'hint' => $loop->first ? ($field->type === 'markdown' ? __('admin.markdown_hint') : $hint) : null,
                        ])
                    @endforeach
                </div>
            @elseif ($field->type === 'toggle')
                <div class="field">
                    <label class="check"><input type="checkbox" name="{{ $field->name }}" value="1" @checked($errors->any() ? old($field->name) : ($record->{$field->name} ?? true))> <span>{{ $text }}</span></label>
                </div>
            @elseif ($field->type === 'image')
                <div class="field">
                    <label for="{{ $field->name }}">{{ $text }}</label>
                    @if ($record->{$field->name})
                        <img class="thumb" src="{{ Storage::disk('public')->url($record->{$field->name}) }}" alt="">
                        <label class="check"><input type="checkbox" name="remove_{{ $field->name }}" value="1"> <span>{{ __('admin.remove_image') }}</span></label>
                    @endif
                    <input id="{{ $field->name }}" name="{{ $field->name }}" type="file" accept="image/jpeg,image/png,image/webp">
                    @error($field->name)<p class="error">{{ $message }}</p>@enderror
                    <p class="hint">{{ $hint }}</p>
                </div>
            @else
                <div class="short">
                    @include('admin.partials.input', [
                        'name' => $field->name,
                        'text' => $text,
                        'type' => ['number' => 'number', 'datetime' => 'datetime-local'][$field->type] ?? 'text',
                        'value' => $field->type === 'datetime' ? $record->{$field->name}?->format('Y-m-d\TH:i') : $record->{$field->name},
                        'required' => in_array('required', $field->rules, true),
                        'hint' => $hint,
                    ])
                </div>
            @endif
        @endforeach
        <button class="button">{{ __('admin.save') }}</button>
    </form>
    @if ($record->exists) @include('admin.partials.delete', ['action' => route('admin.content.destroy', [$type, $record->id])]) @endif
</x-admin-layout>
