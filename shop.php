<?php
$item = "Notebook";
$quantity = 4;
$price = 12.5;
echo "Item: $item<br>";
echo "Quantity: $quantity<br>";
echo "Total: " . ($quantity * $price) . "<br>";
$quantity = 6;
echo "Total after change: " . ($quantity * $price);
?>
