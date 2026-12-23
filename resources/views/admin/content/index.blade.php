@php $heading = in_array($type, ['faqs', 'pages', 'questions'], true) ? __("admin.{$type}") : label($type); @endphp
<x-admin-layout :title="$heading">
    <x-slot:actions><a class="button" href="{{ route('admin.content.create', $type) }}">{{ __('admin.add_new') }}</a></x-slot>
    @include('admin.partials.search')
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
            @php $picture = array_key_exists('photo', $record->getAttributes()) ? $record->photo : ($record->getAttributes()['image'] ?? null); @endphp
            <li class="has-tools">
                <a href="{{ route('admin.content.edit', [$type, $record->id]) }}">
                    @if (in_array($type, ['services', 'team', 'posts'], true))
                        @if ($picture)<img class="row-image" src="{{ media($picture) }}" alt="" loading="lazy">@else<span class="row-image"></span>@endif
                    @endif
                    <span class="what"><strong>{{ $name ?: __('admin.untitled') }}</strong></span>
                    <span @class(['state', 'is-confirmed' => $live])>{{ $state }}</span>
                </a>
                @if ($type !== 'posts')
                    <form method="post" action="{{ route('admin.content.toggle', [$type, $record->id]) }}">
                        @csrf @method('patch')
                        <button class="button is-small is-quiet" aria-label="{{ $record->is_published ? __('admin.hide') : __('admin.show_it') }}: {{ $name }}">{{ $record->is_published ? __('admin.hide') : __('admin.show_it') }}</button>
                    </form>
                @endif
            </li>
        @endforeach
    </ul>
    @if ($search === '') @include('admin.partials.pager') @endif
</x-admin-layout>
