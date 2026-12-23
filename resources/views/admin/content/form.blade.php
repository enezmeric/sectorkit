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

        @include('admin.partials.fields', ['labels' => 'admin.fields', 'hints' => 'admin.hints', 'value' => fn ($field) => $record->{$field->name} ?? $field->default])
        <button class="button">{{ __('admin.save') }}</button>
    </form>
    @if ($record->exists) @include('admin.partials.delete', ['action' => route('admin.content.destroy', [$type, $record->id])]) @endif
</x-admin-layout>
