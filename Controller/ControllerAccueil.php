<?php


require_once("../Model/database/DatabaseAlert.php");



require_once("../Model/database/DatabaseUser.php");

global $databaseAlert;
$databaseAlert = new DatabaseAlert();



$databaseUser = new DatabaseUser();





if (!isset($_SESSION['user'])) {
    echo '<script>
        alert("Veuillez vous connecter");
        window.location.href = "../View/index.php";
        </script>';
}

function getActualAlert($login)
{
    global $databaseAlert;
    return $databaseAlert->selectAlert($login, 0);
}


?>