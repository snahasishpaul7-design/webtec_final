<?php
$student = ["name" => "Nadia Rahman", "id" => "23-45678-1", "dept" => "CSE", "cgpa" => 3.8];
echo $student["name"] . "<br>";
foreach ($student as $key => $value) {
    echo "$key: $value<br>";
}
$student["semester"] = "Fall 2026-27";
$student["cgpa"] = 3.9;
foreach ($student as $key => $value) {
    echo "$key: $value<br>";
}
?>
