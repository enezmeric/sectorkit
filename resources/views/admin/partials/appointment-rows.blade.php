<ul class="rows">
    @foreach ($appointments as $appointment)
        <li class="has-tools">
            <a href="{{ route('admin.appointments.show', $appointment) }}">
                <span class="when"><strong>{{ $appointment->starts_at->format('H:i') }}</strong> @unless ($timeOnly ?? false)<span>{{ $appointment->starts_at->isoFormat('ddd D MMM') }}</span>@endunless</span>
                <span class="what"><strong>{{ $appointment->name }}</strong> <span>{{ collect([$appointment->teamMember?->name, $appointment->service?->t('title'), $appointment->guests ? trans_choice('admin.guests', $appointment->guests) : null, $appointment->answer])->filter()->join(', ') }}</span></span>
                <span class="state is-{{ $appointment->status }}">{{ __("admin.status.{$appointment->status}") }}</span>
            </a>
            @if ($appointment->status === 'pending' && $appointment->starts_at->isFuture())
                <form method="post" action="{{ route('admin.appointments.update', $appointment) }}">
                    @csrf @method('patch')
                    <button class="button is-small" name="status" value="confirmed" aria-label="{{ __('admin.set_status.confirmed') }}: {{ $appointment->name }}">{{ __('admin.set_status.confirmed') }}</button>
                </form>
            @endif
        </li>
    @endforeach
</ul>
