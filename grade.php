<?php
function gradeFor(int $mark): string {
    if ($mark >= 80) return "A+";
    elseif ($mark >= 70) return "A";
    elseif ($mark >= 60) return "B";
    elseif ($mark >= 50) return "C";
    else return "F";
}
foreach ([85, 72, 65, 55, 30] as $mark) {
    echo "$mark: " . gradeFor($mark) . "<br>";
}
?>
