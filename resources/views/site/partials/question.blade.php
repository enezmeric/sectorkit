{{-- One question of the quote form. The owner chooses its kind in the panel. --}}
@php
    $id = "answer-{$question->id}"; $key = "answers.{$question->id}"; $options = $question->options(); $hint = $question->t('hint');
    $describedBy = trim(($errors->has($key) ? "{$id}-error " : '').($hint ? "{$id}-hint" : ''));
    $attributes = new Illuminate\View\ComponentAttributeBag(array_filter([
        'id' => $options ? null : $id, 'name' => "answers[{$question->id}]", 'required' => $question->is_required,
        'aria-describedby' => $describedBy ?: null, 'aria-invalid' => $errors->has($key) ? 'true' : null,
    ]));
@endphp
<{{ $options ? 'fieldset' : 'div' }} @class(['field', 'is-wide' => $options || $question->kind === 'long'])>
    <{{ $options ? 'legend' : 'label' }} @unless ($options) for="{{ $id }}" @endunless>{{ $question->t('question') }} @unless ($question->is_required)<span class="optional">({{ label('form.optional') }})</span>@endunless</{{ $options ? 'legend' : 'label' }}>
    @if ($hint)<p class="hint" id="{{ $id }}-hint">{{ $hint }}</p>@endif
    @if ($options)
        <div class="options">
            @foreach ($options as $value => $option)
                <label><input type="radio" value="{{ $value }}" @checked(old($key) !== null && (string) old($key) === (string) $value) {{ $attributes }}> <span>{{ $option }}</span></label>
            @endforeach
        </div>
    @elseif ($question->kind === 'long')
        <textarea rows="3" maxlength="1000" {{ $attributes }}>{{ old($key) }}</textarea>
    @elseif ($question->kind === 'number')
        <input type="number" min="0" max="1000000" inputmode="numeric" value="{{ old($key) }}" {{ $attributes }}>
    @elseif ($question->kind === 'date')
        <input type="date" min="{{ today()->format('Y-m-d') }}" value="{{ old($key) }}" {{ $attributes }}>
    @else
        <input type="text" maxlength="200" value="{{ old($key) }}" {{ $attributes }}>
    @endif
    @error($key)<p class="error" id="{{ $id }}-error">{{ $message }}</p>@enderror
</{{ $options ? 'fieldset' : 'div' }}>
