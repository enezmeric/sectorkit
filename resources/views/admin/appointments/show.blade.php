<x-admin-layout :title="$appointment->name">
    <p class="state is-{{ $appointment->status }}">{{ __("admin.status.{$appointment->status}") }}</p>
    <dl class="facts">
        <div><dt>{{ __('admin.time') }}</dt><dd>{{ $appointment->starts_at->isoFormat('dddd D MMMM YYYY, HH:mm') }} – {{ $appointment->ends_at->format('H:i') }}</dd></div>
        <div><dt>{{ label('appointment.with') }}</dt><dd>{{ $appointment->teamMember?->name }}</dd></div>
        @if ($appointment->guests)<div><dt>{{ label('fields.guests') }}</dt><dd>{{ $appointment->guests }}</dd></div>@endif
        @if ($appointment->service)<div><dt>{{ label('appointment.for') }}</dt><dd>{{ $appointment->service->t('title') }}</dd></div>@endif
        <div><dt>{{ label('fields.phone') }}</dt><dd><a href="tel:{{ preg_replace('/[^0-9+]/', '', $appointment->phone) }}">{{ $appointment->phone }}</a></dd></div>
        @if ($appointment->email)<div><dt>{{ label('fields.email') }}</dt><dd><a href="mailto:{{ $appointment->email }}">{{ $appointment->email }}</a></dd></div>@endif
        @if ($appointment->answer)<div><dt>{{ setting('booking_question') ?: label('fields.answer') }}</dt><dd>{{ $appointment->answer }}</dd></div>@endif
        @if ($appointment->note)<div><dt>{{ label('fields.note') }}</dt><dd class="pre">{{ $appointment->note }}</dd></div>@endif
        <div><dt>{{ label('appointment.reference') }}</dt><dd>{{ $appointment->reference }}</dd></div>
        <div><dt>{{ __('admin.language') }}</dt><dd>{{ App\Support\Locales::name($appointment->locale) }}</dd></div>
        <div><dt>{{ __('admin.received') }}</dt><dd>{{ $appointment->created_at->isoFormat('D MMMM YYYY, HH:mm') }}</dd></div>
    </dl>
    @php
        $next = match ($appointment->status) {
            'pending' => ['confirmed', 'cancelled'],
            'confirmed' => ['completed', 'cancelled'],
            default => ['pending'],
        };
    @endphp
    <form class="buttons" method="post" action="{{ route('admin.appointments.update', $appointment) }}">
        @csrf @method('patch')
        @foreach ($next as $status)
            <button @class(['button', 'is-quiet' => ! $loop->first]) name="status" value="{{ $status }}">{{ __("admin.set_status.{$status}") }}</button>
        @endforeach
    </form>
    <p class="hint">{{ $appointment->email ? __('admin.visitor_mail') : __('admin.visitor_no_mail') }}</p>
    @include('admin.partials.delete', ['action' => route('admin.appointments.destroy', $appointment)])
</x-admin-layout>
