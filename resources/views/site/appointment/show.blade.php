<x-site-layout :title="label('appointment.title')" :noindex="true">
    <div class="page wrap narrow">
        <h1>{{ label("appointment.status.{$appointment->status}.title") }}</h1>
        <p class="lead">{{ label("appointment.status.{$appointment->status}.text") }}</p>
        <dl class="ticket">
            <div><dt>{{ label('appointment.at') }}</dt><dd>{{ $appointment->starts_at->isoFormat('dddd D MMMM YYYY, HH:mm') }}</dd></div>
            @if ($appointment->teamMember)<div><dt>{{ label('appointment.with') }}</dt><dd>{{ $appointment->teamMember->name }}</dd></div>@endif
            @if ($appointment->guests)<div><dt>{{ label('fields.guests') }}</dt><dd>{{ $appointment->guests }}</dd></div>@endif
            <div><dt>{{ label('appointment.reference') }}</dt><dd class="reference">{{ $appointment->reference }}</dd></div>
        </dl>

        {{-- Calendar download is unavailable for cancelled appointments. --}}
        @if ($appointment->status !== 'cancelled')
            <p>
                <a class="button" href="{{ lroute('appointment.calendar', $appointment->reference) }}">
                    {{ label('appointment.calendar_download') }}
                </a>
            </p>
        @endif

        @if (in_array($appointment->status, ['pending', 'confirmed'], true))
            <p>{{ label('appointment.change') }}</p>
            @include('site.partials.reach')
        @else
            <p><a class="button" href="{{ lroute('appointment') }}">{{ label('book') }}</a></p>
        @endif
    </div>
</x-site-layout>