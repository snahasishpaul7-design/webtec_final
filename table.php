<?php
$evens = [];
echo "<table border='1'><tr><th>Number</th><th>Type</th></tr>";
for ($number = 1; $number <= 10; $number++) {
    $type = $number % 2 === 0 ? "even" : "odd";
    echo "<tr><td>$number</td><td>$type</td></tr>";
    if ($type === "even") $evens[] = $number;
}
echo "</table>";
echo "Total of even numbers: " . array_sum($evens);
?>
