<?php
$fizzCount = 0; 

for ($i = 1; $i <= 30; $i++) {
    $num = ($i % 2 === 0) ? 'чётное' : 'нечётное';

    if ($i % 3 === 0 && $i % 5 === 0) {
        $output = "FizzBuzz ({$num}, тк {$i})";
    } elseif ($i % 3 === 0) {
        $output = "Fizz ({$num}, тк {$i})";
        $fizzCount++; 
    } elseif ($i % 5 === 0) {
        $output = "Buzz ({$num}, тк {$i})";
    } else {
        $output = "{$i} ({$num})";
    }

    echo $output . "\n";
}

echo "Fizz было напечатано раз: {$fizzCount}" . "\n";