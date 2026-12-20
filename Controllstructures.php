<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LocalPhPTestServer</title>
</head>
<body>

    <?php
    //we have if and else statements plus switch statements like in java
    $a = 1;
    $result = match($a) {
        1 => "Variable a is equal to one!",
        2 => "Variable a is equal to two!",
        default => "None were a match",
    };
    echo $result;

    ?>
</body>
</html>