<?php

$rate_per_unit = =550;
$subject1_units = 5;
$subject2_units = 3;
$subject3_units = 5;

$discount1 = 0.05;
$discount2 = 0.10;
$discount3 = 0.15;
$discount0 = 0;

$total_units = $subject1_units + $subject2_units + $subject3_units;
$total_tuition = $total_units * $rate_per_unit;

if (total_tuition >= 5000 && $total_tuition <= 7999.99) {
    $discount_applied = $discount1 * $total_tuition;
    $discount_applied;
    echo "<br> Total Units: $total_units";
    echo "<br> Total Tuition: $total_tuition";
    echo "<br> Discount Applied: $discount_applied";
    echo "<br> Final Tuition to pay: $final_tuition";
}
elseif ($total_tuition >= 8000 && $total_tuition <= 9999.99) {
    $discount_applied = $discount2 * $total_tuition;
    $final_tuition = $total_tuition - $discount_applied;
    echo "<br> Total Units: $total_units";
    echo "<br> Total Tuition: $total_tuition";
    echo "<br> Discount Applied";
    echo "<br> Final Tuition to pay: $final_tuition";
}
elseif ($total_tuition >= 10000) {
    $discount_applied = $discount3 * $total_tuition;
    $final_tuition = $total_tuition - $discount_applied;
    echo "<br> Total Units: $total_units";
    echo "<br> Total Tuition: $total_tuition";
    echo "<br> Discount Applied: $discount_applied";
    echo "<br> Final Tuition: $final_tuition";
}
else {
    $discount_applied = $discount0 * $total_tuition;
}

?>