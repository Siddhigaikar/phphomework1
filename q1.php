<?php
$cars = [
    "Mustang" => "Ford",
    "Corolla" => "Toyota",
    "Model S" => "Tesla",
    "Civic" => "Honda",
    "X5" => "BMW"
];

foreach ($cars as $model => $brand) {
    echo "Car Model: $model, Brand: $brand <br>";
}
?>