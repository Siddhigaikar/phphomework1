<?php
$str1 = 'Car';
$str2 = "Model";

echo $str1 . " " . $str2 . "<br>";

$car = "Tesla";
$price = "80000";
echo "Car: " . $car . ", Price: " . $price . "<br>";

$text = "This car is electric";
$pos = strpos($text, "car");
echo "Position of 'car': $pos <br>";


$newText = str_replace("electric", "hybrid", $text);
echo $newText . "<br>";


echo strlen($text) . "<br>";
echo strtolower($text) . "<br>";
echo strtoupper($text) . "<br>";
echo trim("   hello   ") . "<br>";
echo substr($text, 5, 3) . "<br>";
?>