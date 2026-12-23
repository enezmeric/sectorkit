<x-admin-layout :title="__('admin.quotes')">
    <nav class="tabs">
        @foreach (['all', ...App\Models\Quote::STATUSES] as $key)
            <a href="{{ route('admin.quotes.index', $key === 'all' ? [] : ['show' => $key]) }}" @if ($filter === $key) aria-current="page" @endif>{{ __("admin.quote_status.{$key}") }}</a>
        @endforeach
    </nav>
    @include('admin.partials.search')
    @if ($quotes->isEmpty())<p class="muted">{{ __('admin.empty') }}</p>@endif
    @include('admin.partials.quote-rows')
    @include('admin.partials.pager', ['records' => $quotes])
</x-admin-layout>
