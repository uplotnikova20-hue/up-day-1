<?php
$login = "uplu";
$specialChars = ["!", "#", "$", "%"];

$prefix = mb_strtoupper(mb_substr($login, 0, 3)); 
$randomNumber = rand(100, 999); 
$randomChar = $specialChars[rand(0, count($specialChars) - 1)]; 

$password = $prefix . $randomNumber . $randomChar;

$length = mb_strlen($password);
echo "сгенерированный пароль: {$password}" . "\n";
echo "длина пароля: {$length}" . "\n";

if ($length < 8) {
    $missingChars = 8 - $length;
    $password .= str_repeat("!", $missingChars);
    echo "пароль дополнен до 8 символов: {$password}" . "\n";
}

$visiblePart = mb_substr($password, 0, 2);
$maskedPart = str_repeat("*", mb_strlen($password) - 2);
$maskedPassword = $visiblePart . $maskedPart;

echo "зашифрованный пароль: {$maskedPassword}" . "\n";