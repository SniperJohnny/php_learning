<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arrays PHP</title>
</head>
<body>
<?php
$fruits = ["Apple", "Banana", "Cherry"];

echo $fruits[0];
echo "<br>";

$fruits[] = "Orange";

echo $fruits[3];
echo "<br>";
$fruits[1] = "Aubergene";
//unset($fruits[2]);
echo $fruits[2];

array_slice($fruits, 0, 1);
echo $fruits[1];

$tasks = [
    "laundry" => "Daniel",
    "trash" => "Frida",
    "vacuum" => "Basse",
    "dishes" => "Bella"
];

echo "<br>";
echo $tasks["laundry"];
print_r($tasks);
echo "<br>";
echo count($tasks);
echo "<br>";
sort($tasks);
print_r($tasks);

echo "<br>";
array_push($fruits, "mango");
print_r($fruits);

$tasks["dusting"] = "Tara";
echo "<br>";
array_slice($fruits, 1, 0, "Pear");
print_r($fruits);
?>


</body>
</html>