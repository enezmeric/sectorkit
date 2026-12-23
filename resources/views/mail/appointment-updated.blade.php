{!! __('mail.hello', ['name' => $appointment->name]) !!}

{!! label("appointment.status.{$appointment->status}.title") !!}.
{!! label("appointment.status.{$appointment->status}.text") !!}

{!! $appointment->starts_at->isoFormat('dddd D MMMM YYYY, HH:mm') !!}
{!! $appointment->teamMember?->name !!}
@if ($appointment->guests)
{!! label('fields.guests') !!}: {{ $appointment->guests }}
@endif
{!! label('appointment.reference') !!}: {{ $appointment->reference }}

{!! __('mail.open_status') !!}
{{ lroute('appointment.show', $appointment->reference) }}

{!! label('appointment.change') !!}
{!! setting('name') !!}
{!! setting('address') !!}
{!! setting('phone') !!}
