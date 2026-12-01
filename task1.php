<?php
$rub = 10;
$usdRate = 82.8;
$eurRate = 90.4;

$usd = $rub / $usdRate;
$usd *= 0.98;

$eur = $rub / $eurRate;
$eur *= 0.98;

$eurForm = round($eur,2);
$usdForm = round($usd,2);

echo "{$rub} руб. = {$usdForm} долларов (с учётом комиссии)" . "\n";

if($usdForm < 100){
    echo "сумма слишком мала для обмена" . "\n";
}

echo "{$rub} руб. = {$eurForm} евро (с учётом комиссии)" . "\n";

