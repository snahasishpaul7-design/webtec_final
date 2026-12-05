<?php
$i = 1;
while ($i <= 10) { echo "$i<br>"; $i++; }
$i = 1;
$sum = 0;
while ($i <= 100) { $sum += $i; $i++; }
echo "Sum: $sum<br>";
$i = 5;
while ($i >= 1) { echo "$i "; $i--; }
echo "Go!<br>";
for ($i = 1; $i <= 10; $i++) echo "7 x $i = " . (7 * $i) . "<br>";
for ($i = 2; $i <= 20; $i += 2) echo "$i ";
echo "<br>";
echo "<ul>";
foreach (["red", "green", "blue", "yellow"] as $color) echo "<li>$color</li>";
echo "</ul>";
$marks = ["Math" => 80, "English" => 75, "Physics" => 90];
$total = 0;
foreach ($marks as $subject => $mark) { echo "$subject: $mark<br>"; $total += $mark; }
echo "Total: $total<br>";
$total = 0;
foreach ([4, 8, 12, 16] as $n) { if ($n == 8) continue; $total += $n; }
echo "Continue total: $total<br>";
for ($i = 1; $i <= 10; $i++) { if ($i % 2 === 0) continue; echo "$i "; }
?>
