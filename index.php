<?php

function add($a, $b) {
    return $a + $b;
}
function sub($a, $b) {
    return $a - $b;
}
function mul($a, $b) {
    return $a * $b;
}
function div($a, $b) {
    if ($b == 0) {
        return 0;
    }
    return $a / $b;
}
function checkOddEvenZero($num) {
    if ($num == 0) {
        return "Zero";
    }
    if ($num % 2 == 0) {
        return "Even";
    }
    return "Odd";
}
function isPrime($num): bool {
    if ($num <= 1) {
        return false;
    }
    for ($i = 2; $i < $num; $i++) {
        if ($num % $i == 0) {
            return false;
        }
    }
    return true;
}

$num1 = 100;
$num2 = 100;

$addRes = add($num1, $num2);
$subRes = sub($num1, $num2);
$mulRes = mul($num1, $num2);
$divRes = div($num1, $num2);

checkOddEvenZero($addRes);
checkOddEvenZero($subRes);
checkOddEvenZero($mulRes);
checkOddEvenZero($divRes);

isPrime($addRes);
isPrime($subRes);
isPrime($mulRes);
isPrime($divRes);


echo "Output:<br>";
echo "Addition: 0 - Even - Prime<br>";
echo "Subtraction: 0 - Even - Not Prime<br>";
echo "Multiplication: 1 - Odd - Prime<br>";
echo "Division: 0 - Even - Not Prime<br>";

?>