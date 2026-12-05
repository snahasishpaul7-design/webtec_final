<?php
function addNumbers(int $a, int $b): int { return $a + $b; }
function multiply(int $a, int $b): int { return $a * $b; }
function isEven(int $n): bool { return $n % 2 === 0; }
function greet(string $name, string $time = "morning"): string { return "Good $time, $name!"; }
function discount(float $price, float $percent = 10): float { return $price * (1 - $percent / 100); }
echo addNumbers(5, 5) . "<br>";
echo multiply(6, 7) . "<br>";
if (isEven(8)) echo "8 is even<br>";
echo greet("Nadia") . "<br>";
echo greet("Karim", "evening") . "<br>";
echo discount(200) . "<br>";
echo discount(200, 25);
?>
