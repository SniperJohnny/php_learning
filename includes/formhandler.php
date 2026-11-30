<?php
// to get the variant at which the side was accesed var_dump($_SERVER["REQUEST_METHOD"]);
if($_SERVER['REQUEST_METHOD'] == 'POST') {

    header("Location: ../index.php");
        //use this to make sure that the user cant inject malicious code htmlspecialchars()
    $firstname = htmlspecialchars($_POST['firstname']);
    $lastname = htmlspecialchars($_POST['lastname']);
    $favoritepet = htmlspecialchars($_POST['favouritepet']);
    //converts everything to html characters htmlentities()

    if(empty($firstname)){

        header("Location: ../index.php");
        exit();
    } elseif (empty($lastname)){

        header("Location: ../index.php");
        exit();
    }

    echo "These are the data, that the user submitted:";
    echo "<br>";
    echo $firstname;
    echo "<br>";
    echo $lastname;
    echo "<br>";
    echo $favoritepet;

}

header("Location: ../index.php");