<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LocalPhPTestServer</title>
</head>
<body>
<main>
    <form action="includes/formhandler.php" method="post">
        <label for="firstname">Firstname?</label>
        <input id="firstname" type="text" name="firstname" placeholder="Firstname...">

        <label for="lastname">Lastname=</label>
        <input if="lastname" type="text" name="lastname" placeholder="Lastname...">

        <label for="favouritepet">Favourite Pet</label>
        <select id="favouritepet" name="favouritepet">
            <option value="none">None</option>
            <option value="cat">Cat</option>
            <option value="dog">Dog</option>
            <option value="bird">Bird</option>
        </select>

        <button type="submit">Submit</button>

    </form>
</main>
<!--
<?php
$name = "Dani Krossing";
$arrayexample = ["Test", "ligma", "true"];
echo "test, Hello World!";
echo "<br>";
echo $name;
echo "<br>";
echo $_SERVER["DOCUMENT_ROOT"];
echo "<br>";
echo $_SERVER["PHP_SELF"];
echo "<br>";
echo $_SERVER["HTTP_HOST"];
echo "<br>";
echo $_SERVER["SERVER_ADMIN"];
echo "<br>";
echo $_SERVER["SERVER_NAME"];
// $_REQUEST and $_GET are both used to get stuff out of the url and write stuff
echo "<br>";
// Data about uploaded files echo $_FILES["name"];
$_SESSION["username"] = "SniperJohnny";
// get values of cookies echo $_COOKIE["name"];
echo "<br>";
echo $_SESSION["username"]
// $_ENV[] Are data that you dont want the user to have such as api keys or login credentials

?>
-->
</body>
</html>