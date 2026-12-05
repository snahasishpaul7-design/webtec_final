<?php
function total(float $price, float $tax): float {
    return $price + $price * $tax;
}
echo total(100, 0.1);
?>
