{{ __('mail.new_request') }}

{{ $appointment->starts_at->isoFormat('dddd D MMMM YYYY, HH:mm') }}
{{ $appointment->teamMember?->name }}
@if ($appointment->guests)
{{ trans_choice('admin.guests', $appointment->guests) }}
@endif

{{ __('mail.no_details') }}

{{ __('mail.open_admin') }}
{{ route('admin.appointments.show', $appointment) }}
