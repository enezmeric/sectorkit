<?php

/* Made-up requests for the live demo on the project website. The answers follow the order of "questions" in content.php. */

return [
    ['service' => 1, 'answers' => ['Örnek Mah., Konyaaltı', 110, 0, 2, 0, 1, today()->addDays(12)->format('Y-m-d'), 'Yer yer boya lekesi var, camlarda etiketler duruyor.']],
    ['service' => 0, 'answers' => ['Deneme Mah., Muratpaşa', 85, 1, 0, 0, 0, today()->addDays(6)->format('Y-m-d'), 'The bathroom, and the cat hair.']],
    ['service' => 3, 'answers' => ['Örnek Mah., Kepez', 20, 0, 1, 0, 1, today()->addDays(4)->format('Y-m-d'), 'Köşe koltuk, bir yanına kahve döküldü.'], 'price' => '1.900 ₺', 'message' => 'Koltuk ve iki berjer birlikte. Dört saatte kurur.', 'status' => 'offered'],
    ['service' => 4, 'answers' => ['Sample Business Park, Muratpaşa', 240, 4, 0, 0, 1, today()->addDays(15)->format('Y-m-d')], 'price' => '₺14,500 a month', 'message' => 'Three evenings a week, two people. Refills are billed separately.', 'status' => 'accepted'],
];
