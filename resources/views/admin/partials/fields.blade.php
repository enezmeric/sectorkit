{{-- $fields, $value (closure: field => stored value), $labels and $hints (translation prefixes), optional $placeholder --}}
@php $locales = App\Support\Locales::codes(); $placeholder ??= fn () => null; @endphp
@foreach ($fields as $field)
    @php
        $text = __("{$labels}.{$field->name}");
        $hint = Lang::has("{$hints}.{$field->name}") ? __("{$hints}.{$field->name}") : null;
        $current = $value($field);
        $required = in_array('required', $field->rules, true);
    @endphp
    @if ($field->translatable)
        <div class="languages">
            @foreach ($locales as $locale)
                @include('admin.partials.input', [
                    'name' => "{$field->name}.{$locale}",
                    'text' => $text.' ('.App\Support\Locales::name($locale).')',
                    'value' => $current[$locale] ?? '',
                    'rows' => ['textarea' => 3, 'markdown' => 14][$field->type] ?? null,
                    'required' => $required && $locale === App\Support\Locales::default(),
                    'lang' => $locale,
                    'placeholder' => $placeholder($field, $locale),
                    'hint' => $loop->first ? ($field->type === 'markdown' ? __('admin.markdown_hint') : $hint) : null,
                ])
            @endforeach
        </div>
    @elseif ($field->type === 'toggle')
        <div class="field">
            <label class="check is-switch"><input type="checkbox" role="switch" name="{{ $field->name }}" value="1" @checked($errors->any() ? old($field->name) : $current)> <span>{{ $text }}</span></label>
            @error($field->name)<p class="error">{{ $message }}</p>@enderror
            @if ($hint)<p class="hint">{{ $hint }}</p>@endif
        </div>
    @elseif ($field->type === 'image')
        <div class="field">
            <label for="{{ $field->name }}">{{ $text }}</label>
            @if ($current)
                <img class="thumb" src="{{ media($current) }}" alt="">
                <label class="check"><input type="checkbox" name="remove_{{ $field->name }}" value="1"> <span>{{ __('admin.remove_image') }}</span></label>
            @endif
            <input id="{{ $field->name }}" name="{{ $field->name }}" type="file" accept="image/jpeg,image/png,image/webp">
            @error($field->name)<p class="error">{{ $message }}</p>@enderror
            <p class="hint">{{ $hint ?? __('admin.hints.image') }}</p>
        </div>
    @elseif ($field->type === 'select')
        <div class="field short">
            <label for="{{ $field->name }}">{{ $text }}</label>
            <select id="{{ $field->name }}" name="{{ $field->name }}">
                @foreach ($field->options as $option => $name)
                    <option value="{{ $option }}" @selected(old($field->name, $current) === $option)>{{ in_array($option, $locales, true) ? App\Support\Locales::name($option) : __($name) }}</option>
                @endforeach
            </select>
            @if ($hint)<p class="hint">{{ $hint }}</p>@endif
        </div>
    @elseif ($field->type === 'team')
        @php $people = App\Models\TeamMember::query()->orderBy('position')->orderBy('id')->get(); $chosen = array_map('intval', $errors->any() ? (array) old($field->name, []) : ($current ?? [])); @endphp
        @if ($people->isNotEmpty())
            <fieldset class="field people">
                <legend>{{ $text }}</legend>
                @foreach ($people as $person)
                    <label class="check"><input type="checkbox" name="{{ $field->name }}[]" value="{{ $person->id }}" @checked(in_array($person->id, $chosen, true))> <span>{{ $person->name }}</span></label>
                @endforeach
                @error("{$field->name}.*")<p class="error">{{ $message }}</p>@enderror
                <p class="hint">{{ $hint }}</p>
            </fieldset>
        @endif
    @elseif ($field->type === 'sections')
        <fieldset class="field sections">
            <legend>{{ $text }}</legend>
            <p class="hint">{{ $hint }}</p>
            @foreach (App\Support\HomeSections::all() as $key => $section)
                <div>
                    <label class="check is-switch"><input type="checkbox" role="switch" name="{{ $field->name }}[{{ $key }}][on]" value="1" @checked($section['on'])> <span>{{ __("admin.sections.{$key}") }}</span></label>
                    <input type="number" name="{{ $field->name }}[{{ $key }}][position]" min="1" max="99" value="{{ $section['position'] }}" aria-label="{{ __('admin.fields.position') }}: {{ __("admin.sections.{$key}") }}">
                </div>
            @endforeach
        </fieldset>
    @else
        <div class="short">
            @include('admin.partials.input', [
                'name' => $field->name,
                'text' => $text,
                'type' => ['datetime' => 'datetime-local', 'slug' => 'text', 'google-map' => 'text'][$field->type] ?? $field->type,
                'value' => $field->type === 'datetime' ? $current?->format('Y-m-d\TH:i') : $current,
                'required' => $required,
                'hint' => $hint,
                'rows' => null,
                'placeholder' => null,
            ])
        </div>
    @endif
@endforeach
