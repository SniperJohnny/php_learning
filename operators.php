<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operators</title>
</head>
<body>

<?php
//String Operators
$a = "Hello";
$b = "World";
// . between variables adds them
$c = $a . " " . $b;
echo $c;
echo "<br>";
//arithmetic operators -> Math
echo 1 + 2;
echo "<br>";
echo 10 % 3;
// Assignment operators
$a = 2;
$a += 4;
echo "<br>";

//logical operators
$value1 = 2;
$value2 = "2";
//values, that would be true i guess????
if($value1 == $value2) {
    echo "This statement is True";
}
//this would be false, here is checked for datatypes
if($value1 === $value2) {}

if($value1 !=$value2 && ($value1 === $value2) || $a === $b) {}
?>


</body>
</html>