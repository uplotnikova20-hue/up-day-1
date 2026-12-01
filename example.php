<?php
//пример1
$name = "  иВАН пЕТРОВ  ";

$name = trim($name);                       
$name = mb_strtolower($name);             
$name = mb_convert_case($name, MB_CASE_TITLE); 

echo "Имя: $name<br>";
echo "Длина имени: " . mb_strlen($name) . " символов" . "\n";
echo "Инициалы: " . mb_substr($name, 0, 1) . "." . "\n";

// пример2
$review = "Товар ужасный, доставка ужасная!";
$clean = str_replace("ужасн", "отличн", $review);
echo $clean . "\n";   

$card = "4276123456789012";
$masked = str_repeat("*", 12) . mb_substr($card, -4);
echo $masked . "\n";

// пример3
$marks = [5, 4, 3, 5, 2, 4, 5, 3, 4];

$count = count($marks);
$avg   = array_sum($marks) / $count;

echo "Оценок: $count" . "\n";
echo "Средний балл: " . round($avg, 2) . "\n";
echo "Лучшая: " . max($marks) . ", худшая: " . min($marks) . "\n";

if (in_array(2, $marks)) {
    echo "В классе есть двойки!" . "\n";
}

rsort($marks);
echo "По убыванию: " . implode(", ", $marks) . "\n";

// пример4
$input = "яблоко,груша,банан,апельсин";

$fruits = explode(",", $input);   
echo "Фруктов: " . count($fruits) . "\n";

$fruits[] = "киви";              
sort($fruits);                    

$list = implode(" | ", $fruits);
echo $list . "\n";

//пример5
$dice = rand(1, 6);                    
echo "На кубике выпало: $dice" . "\n";

$price = 199.99;
echo "Округление: " . round($price) . "\n";      
echo "Вверх: " . ceil($price) . ", вниз: " . floor($price) . "\n";

echo "Сегодня: " . date("d.m.Y") . "\n";
echo "Время: " . date("H:i") . "\n";

function square($x) {
    return $x * $x;
}
echo "Квадрат 9: " . square(9) . "\n";