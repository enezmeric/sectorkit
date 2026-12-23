<?php

// Rewords the panel for this trade. Keys that are missing here come from lang/en/admin.php.
return [
    'appointments' => 'Reservations',
    'today_empty' => 'No reservations today.',
    'today_count' => '{1} :count reservation today|[2,*] :count reservations today',
    'tiles' => ['week' => 'reservations in the next 7 days'],
    'set_status' => ['cancelled' => 'Cancel reservation'],
    'slot_reused' => 'This table now belongs to another reservation at that time.',
    'booking_title' => 'Online reservations',
    'visit_minutes' => 'How long a table is kept (minutes)',
    'visit_minutes_hint' => 'The table can be reserved again after this time.',
    'setting_groups' => ['requests' => 'Reservations and messages'],
    'sections' => ['next' => 'Next free tables', 'services' => 'Menu', 'team' => 'Tables'],
    'fields' => ['name' => 'Name or number', 'room' => 'Area', 'category' => 'Part of the menu', 'credentials' => 'Good to know, one per line'],
    'hints' => ['category' => 'For example Starters or Desserts. Dishes with the same name here stand together.'],
    'settings' => ['menu_services' => 'Menu in the navigation', 'menu_team' => 'Tables in the navigation', 'booking_enabled' => 'Take reservations online'],
    'settings_hints' => ['booking_enabled' => 'When off, the reservation pages and buttons disappear. Existing reservations stay here.'],
];
