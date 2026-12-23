<?php

/* Made-up requests for the live demo on the project website. The answers follow the order of "questions" in content.php. */

return [
    ['service' => 4, 'answers' => ["Salon ve koridor boyanacak.\nTavanda bir çatlak var.", 'Örnek Mah., Çukurova', 70, 0, 1, today()->addDays(24)->format('Y-m-d')]],
    ['service' => null, 'answers' => ["Two shelves\nA dripping tap\nThe door of the oven\nA lamp in the hall", 'Deneme Mah., Seyhan', null, 0, 0, today()->addDays(10)->format('Y-m-d')]],
    ['service' => 5, 'answers' => ['Banyonun yer fayansları değişecek.', 'Örnek Mah., Yüreğir', 6, 1, 0, today()->addDays(18)->format('Y-m-d')], 'price' => '9.800 ₺', 'message' => 'Söküm, su yalıtımı ve derz dahil, fayans hariç. Beş gün sürer.', 'status' => 'offered'],
];
