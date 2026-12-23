{{ __('mail.new_request') }}

{{ $appointment->starts_at->isoFormat('dddd D MMMM YYYY, HH:mm') }}
{{ $appointment->teamMember?->name }}

{{ __('mail.no_details') }}

{{ __('mail.open_admin') }}
{{ route('admin.appointments.show', $appointment) }}
