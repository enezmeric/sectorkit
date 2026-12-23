@php
    $privacy = App\Models\Page::query()->published()->where('key', 'privacy')->first();
    $link = $privacy
        ? '<a href="'.e(lroute('pages.show', $privacy->t('slug'))).'" target="_blank" rel="noopener">'.e(label('form.privacy')).'</a>'
        : e(label('form.privacy'));
@endphp
<div class="trap" aria-hidden="true">
    <label for="website">{{ label('form.leave_empty') }}</label>
    <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
</div>
<div class="field">
    <label class="check">
        <input type="checkbox" name="consent" value="1" required @checked(old('consent')) @error('consent') aria-invalid="true" aria-describedby="consent-error" @enderror>
        <span>{!! str_replace(':link', $link, e(label('form.consent'))) !!}</span>
    </label>
    @error('consent')<p class="error" id="consent-error">{{ $message }}</p>@enderror
</div>
