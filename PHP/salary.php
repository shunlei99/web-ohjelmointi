<?php
$hourlysalary = $_POST["hourlysalary"] ?? 0;
$hourlyrate = $_POST["hourlyrate"] ?? 0;
$totalWage = $hourlysalary * $hourlyrate;
echo "Total salary without weekend bonuses: " . $totalWage . "<br>";

$weekendallowance = $_POST["weekendallowance"] ?? 0;
$numberOfWeekends = $_POST["numberOfWeekends"] ?? 0;
$totalSalary = $totalWage + ($weekendallowance * $numberOfWeekends);
echo "Total salary with weekend bonuses: " . $totalSalary;
?>