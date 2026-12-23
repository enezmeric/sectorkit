<ul class="rows">
    @foreach ($appointments as $appointment)
        <li>
            <a href="{{ route('admin.appointments.show', $appointment) }}">
                <span class="when"><strong>{{ $appointment->starts_at->format('H:i') }}</strong> @unless ($timeOnly ?? false)<span>{{ $appointment->starts_at->isoFormat('ddd D MMM') }}</span>@endunless</span>
                <span class="what"><strong>{{ $appointment->name }}</strong> <span>{{ collect([$appointment->teamMember?->name, $appointment->service?->t('title')])->filter()->join(', ') }}</span></span>
                <span class="state is-{{ $appointment->status }}">{{ __("admin.status.{$appointment->status}") }}</span>
            </a>
        </li>
    @endforeach
</ul>
