<?php

/* Made-up requests for the live demo on the project website. The answers follow the order of "questions" in content.php. */

return [
    ['service' => 0, 'answers' => ['Örnek Mah., Bornova', 'Deneme Mah., Karşıyaka', 2, 4, 1, 1, today()->addDays(16)->format('Y-m-d'), 'Buzdolabı iki kapılı, bir de çalışma masası var.']],
    ['service' => 0, 'answers' => ['Sample St, Alsancak', 'Örnek Mah., Buca', 0, 1, 0, 0, today()->addDays(9)->format('Y-m-d')]],
    ['service' => 2, 'answers' => ['Deneme Mah., Konak', 'Örnek Mah., Konak', 4, 0, 1, 0, today()->addDays(3)->format('Y-m-d'), 'Yalnız bir piyano.'], 'price' => '9.500 ₺', 'message' => 'Üç kişi ve dış cephe asansörüyle. Fiyat ayın sonuna kadar geçerli.', 'status' => 'offered'],
    ['service' => 1, 'answers' => ['Sample Business Park, Bayraklı', 'Örnek Mah., Bornova', 3, 1, 0, 3, today()->addDays(23)->format('Y-m-d'), '22 desks and a server cabinet.'], 'price' => '₺48,000', 'message' => 'Friday evening to Sunday noon, packing of the cables included.', 'status' => 'accepted'],
];
