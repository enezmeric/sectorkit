<x-admin-layout :title="now()->isoFormat('dddd D MMMM')">
    @if (sector()->has('appointments'))
        <section>
            <h2>{{ $today->isEmpty() ? __('admin.today_empty') : trans_choice('admin.today_count', $today->count()) }}</h2>
            @include('admin.partials.appointment-rows', ['appointments' => $today, 'timeOnly' => true])
        </section>
        <section>
            <h2>{{ __('admin.pending_title') }}</h2>
            @if ($pending->isEmpty())<p class="muted">{{ __('admin.pending_empty') }}</p>@endif
            @include('admin.partials.appointment-rows', ['appointments' => $pending])
        </section>
    @endif
    <section>
        <h2>{{ __('admin.unread_title') }}</h2>
        @if ($unread->isEmpty())<p class="muted">{{ __('admin.unread_empty') }}</p>@endif
        @include('admin.partials.message-rows', ['messages' => $unread])
    </section>
</x-admin-layout>
