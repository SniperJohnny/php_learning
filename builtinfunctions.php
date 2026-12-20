<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Built in Functions</title>
</head>
<body>

<?php
//Strings
$string = "Hello World!";

echo strlen($string);
echo "<br>";
echo strpos($string, "o");
echo "<br>";
echo str_replace("World", "PhP Test Server", $string);
echo "<br>";
echo strtolower($string);
echo "<br>";
echo strtoupper($string);
echo "<br>";
echo substr($string, 2, -2);
echo "<br>";
print_r(explode(" ", $string));


//numbers
echo "<br>";
$number = -5.5;
echo abs($number);
echo "<br>";
echo round($number);
echo "<br>";
echo pow(2, 3);
echo "<br>";
echo sqrt(16);
echo "<br>";
echo rand(1, 100);
echo "<br>";
//arrays

$array = ["apple", "banana", "orange"];
$array2 = ["cherry", "tomato"];
echo is_array($array);
echo "<br>";
array_push($array, "kiwi");
print_r($array);

echo "<br>";

array_pop($array);
print_r($array);
echo "<br>";
print_r(array_reverse($array));
echo "<br>";
print_r(array_merge($array, $array2));
echo "<br>";
//dates and time
echo date("d-m-Y H:i:s");
echo "<br>";
echo time();
echo "<br>";
$date = "04-12-2026 12:00:00";
echo strtotime($date);
?>

</body>
</html>