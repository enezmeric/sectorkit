@php
    $type ??= 'text'; $required ??= false; $hint ??= null; $autocomplete ??= null; $rows ??= null; $text ??= label("fields.{$name}");
    $describedBy = trim(($errors->has($name) ? "{$name}-error " : '').($hint ? "{$name}-hint" : ''));
@endphp
<div class="field">
    <label for="{{ $name }}">{{ $text }} @unless ($required)<span class="optional">({{ label('form.optional') }})</span>@endunless</label>
    @if ($hint)<p class="hint" id="{{ $name }}-hint">{{ $hint }}</p>@endif
    @if ($rows)
        <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" @required($required) @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif @error($name) aria-invalid="true" @enderror>{{ old($name) }}</textarea>
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" @if ($name === 'answer') maxlength="200" @endif value="{{ old($name) }}" @required($required) @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif @error($name) aria-invalid="true" @enderror>
    @endif
    @error($name)<p class="error" id="{{ $name }}-error">{{ $message }}</p>@enderror
</div>
