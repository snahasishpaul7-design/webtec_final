<?php
$name = "Nadia Rahman";
$id = "23-45678-1";
$department = "CSE";
$marks = [
    "Programming" => 78,
    "Web Technologies" => 85,
    "Database" => 69,
    "Mathematics" => 74,
    "English" => 81,
];
function average(array $marks): float {
    return array_sum($marks) / count($marks);
}
$average = average($marks);
if ($average >= 80) $grade = "A+";
elseif ($average >= 70) $grade = "A";
elseif ($average >= 60) $grade = "B";
elseif ($average >= 50) $grade = "C";
else $grade = "F";
?>
<!doctype html>
<html lang="en">
<meta charset="utf-8">
<title>Student Result</title>
<h1><?= htmlspecialchars($name) ?> | <?= htmlspecialchars($id) ?> | <?= htmlspecialchars($department) ?></h1>
<table border="1" cellpadding="6">
<tr><th>Course</th><th>Mark</th></tr>
<?php foreach ($marks as $course => $mark): ?>
<tr><td><?= htmlspecialchars($course) ?></td><td><?= $mark ?></td></tr>
<?php endforeach; ?>
</table>
<p>Average: <?= number_format($average, 1) ?></p>
<p>Grade: <?= $grade ?></p>
</html>
