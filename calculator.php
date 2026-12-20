<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator PHP</title>
</head>
<body>

<form action="<?php
echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
<input type="number" name="num01" placeholder="?(1,2,3)">
    <select name="operator">
        <option value="add">+</option>
        <option value="subtract">-</option>
        <option value="multiply">*</option>
        <option value="divide">/</option>
    </select>
    <input type="number" name="num02" placeholder="?(1,2,3)">
    <button>Calculate</button>
</form>

<?php
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $num01 = filter_input(INPUT_POST, "num01", FILTER_SANITIZE_NUMBER_FLOAT);
    $num02 = filter_input(INPUT_POST, "num02", FILTER_SANITIZE_NUMBER_FLOAT);
    $operator = htmlspecialchars($_POST['operator']);

    //Error handlers
    $errors = false;

    if(empty($num01) || empty($num02) || empty($operator)) {
        echo "You are required to fill in all fields before submitting!";
        $errors = true;
    }

    if(!is_numeric($num01) || !is_numeric($num02)) {
        echo "Only numbers are allowed!";
        $errors = true;
    }

    //calculate the numbers if no errors
    if($errors == false) {
        $result = 0;
        switch ($operator) {
            case "add":
                $result = $num01 + $num02;
                break;
            case "subtract":
                $result = $num01 - $num02;
                break;
            case "multiply":
                $result = $num01 * $num02;
                break;
            case "divide":
                $result = $num01 / $num02;
                break;
            default:
                echo "Something went wrong on the server side!";

        }

        echo "<p class='''result'>Result = " . $result . "</p>";
    }
}
?>
</body>
</html>