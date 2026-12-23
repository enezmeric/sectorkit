<form class="search" role="search">
    @if (request('show'))<input type="hidden" name="show" value="{{ request('show') }}">@endif
    <label class="sr-only" for="q">{{ __('admin.search') }}</label>
    <input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="{{ __('admin.search') }}">
    <button class="button is-quiet"><x-icon name="search"/> <span class="sr-only">{{ __('admin.search') }}</span></button>
</form>
