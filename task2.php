<?php
$data = "молоко:80, хлеб:45, сыр:320, яблоки:150, кофе:540";
$names = [];
$prices = [];
$items = explode(",", $data);

foreach ($items as $item) {
    $parts = explode(":", trim($item));
    
    $names[] = $parts[0];
    $prices[] = (int)$parts[1];
}

$totalSum = array_sum($prices);
$maxPrice = max($prices);
$minPrice = min($prices);
$avgPrice = round($totalSum / count($prices));

function formatPrice($p){
    return $p . " руб.";
}

sort($names);
$sortedProductsList = implode(", ", $names);

echo "общая сумма " . formatPrice($totalSum) . "\n";
echo "самый дорогой товар стоит " . formatPrice($maxPrice) . "\n";
echo "самый дешевый товар стоит " . formatPrice($minPrice) . "\n";
echo "средняя цена " . formatPrice($avgPrice) . "\n";
echo "список товаров (по алфавиту): {$sortedProductsList}" . "\n";
