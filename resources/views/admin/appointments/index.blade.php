<x-admin-layout :title="__('admin.appointments')">
    <nav class="tabs">
        @foreach (['upcoming', 'pending', 'past', 'cancelled'] as $key)
            <a href="{{ route('admin.appointments.index', $key === 'upcoming' ? [] : ['show' => $key]) }}" @if ($filter === $key) aria-current="page" @endif>{{ __("admin.show.{$key}") }}</a>
        @endforeach
    </nav>
    @include('admin.partials.search')
    @if ($appointments->isEmpty())<p class="muted">{{ __('admin.empty') }}</p>@endif
    @include('admin.partials.appointment-rows')
    @include('admin.partials.pager', ['records' => $appointments])
</x-admin-layout>
