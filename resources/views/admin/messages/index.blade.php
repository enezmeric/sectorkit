<x-admin-layout :title="__('admin.messages')">
    @include('admin.partials.search')
    @if ($messages->isEmpty())<p class="muted">{{ __('admin.empty') }}</p>@endif
    @include('admin.partials.message-rows')
    @include('admin.partials.pager', ['records' => $messages])
</x-admin-layout>
