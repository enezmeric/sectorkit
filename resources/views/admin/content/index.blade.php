@php $heading = in_array($type, ['faqs', 'pages'], true) ? __("admin.{$type}") : label($type); @endphp
<x-admin-layout :title="$heading">
    <x-slot:actions><a class="button" href="{{ route('admin.content.create', $type) }}">{{ __('admin.add_new') }}</a></x-slot>
    @if ($records->isEmpty())<p class="muted">{{ __('admin.empty') }}</p>@endif
    <ul class="rows">
        @foreach ($records as $record)
            @php
                $name = is_array($record->{$config['title']}) ? $record->t($config['title']) : $record->{$config['title']};
                [$state, $live] = match (true) {
                    $type !== 'posts' => $record->is_published ? [__('admin.published'), true] : [__('admin.hidden'), false],
                    ! $record->published_at => [__('admin.draft'), false],
                    $record->published_at->isFuture() => [__('admin.scheduled', ['date' => $record->published_at->isoFormat('D MMM')]), false],
                    default => [$record->published_at->isoFormat('D MMMM YYYY'), true],
                };
            @endphp
            <li>
                <a href="{{ route('admin.content.edit', [$type, $record->id]) }}">
                    <span class="what"><strong>{{ $name ?: __('admin.untitled') }}</strong></span>
                    <span @class(['state', 'is-confirmed' => $live])>{{ $state }}</span>
                </a>
            </li>
        @endforeach
    </ul>
    @include('admin.partials.pager')
</x-admin-layout>
