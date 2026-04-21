<?php
$cars = ["Mustang", "Corolla", "Model S"];

for ($i = 0; $i < count($cars); $i++) {
    echo $cars[$i] . "<br>";
}



$carPrices = [
    "Mustang" => 50000,
    "Corolla" => 20000,
    "Model S" => 80000
];

foreach ($carPrices as $car => $price) {
    echo "$car: $price <br>";
}



$arr1 = [1, 2];
$arr2 = [3, 4];

array_push($arr1, 5);
array_pop($arr1);

$merged = array_merge($arr1, $arr2);
$sliced = array_slice($merged, 1, 3);
$keys = array_keys($carPrices);

print_r($merged);
echo "<br>";
print_r($sliced);
echo "<br>";
print_r($keys);
?>