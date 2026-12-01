<?php
// пример1 
$name = "Ульяна";        
$age  = 19;             
$avg  = 4.5;            
$isStudent = true;     

echo "Меня зовут " . $name . "\n";
echo "Мне $age лет" . "\n";          
echo 'Средний балл: ' . $avg . "\n";  

// пример2 
$price = 300;      
$count = 8;       

$total = $price * $count;        
$discount = $total * 0.10;          
$toPay = $total - $discount;    

echo "Сумма: $total руб." . "\n";
echo "Скидка: $discount руб." . "\n";
echo "К оплате: $toPay руб." . "\n";
echo "Остаток от деления 7 на 3: " . (7 % 3) . "\n";

// пример3 
$points = 25;   

if ($points >= 90) {
    $grade = "5 (отлично)";
} elseif ($points >= 75) {
    $grade = "4 (хорошо)";
} elseif ($points >= 50) {
    $grade = "3 (удовлетворительно)";
} else {
    $grade = "2 (неудовлетворительно)";
}

echo "Баллы: $points. Оценка: $grade" . "\n";

// пример4 
$n = 5;
for ($i = 1; $i <= 10; $i++) {
    $res = $n * $i;
    echo "$n × $i = $res" . "\n";
}

// пример5 
$sum = 0;
$i = 1;
while ($i <= 100) {
    $sum += $i;  
    $i++;
}
echo "Сумма чисел от 1 до 100: $sum" . "\n";