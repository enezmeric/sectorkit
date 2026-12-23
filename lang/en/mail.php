<?php

return [
    'message_subject' => 'New message on :name',
    'received_subject' => 'New appointment request: :time',
    'updated_subject' => [
        'pending' => ':name: we have your appointment request',
        'confirmed' => ':name: your appointment is confirmed',
        'cancelled' => ':name: your appointment is cancelled',
        'completed' => ':name: your appointment',
    ],
    'hello' => 'Hello :name,',
    'open_admin' => 'Open in the admin panel:',
    'open_status' => 'See the current status:',
    'new_message' => 'A visitor sent a message through the website.',
    'new_request' => 'A visitor asked for an appointment through the website.',
    'no_details' => 'Personal details are left out of this email on purpose.',
];
