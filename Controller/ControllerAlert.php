<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
$lang = $_SESSION['lang'] ?? 'french';
$translations = include '../Controller/translations.php';
$t = $translations[$lang];

include '../Model/ClassUtilisateur.php';
include '../Model/database/DatabaseAlert.php';

require_once("../Model/database/DatabaseAlert.php");

$databaseAlert = new DatabaseAlert();


if (empty($_SESSION['user'])) {
    echo '<script>
        alert("Veuillez vous connecter");
        window.location.href = "../View/index.php";
        </script>';
}

$user = unserialize($_SESSION['user']);

/**
 * @param string $login
 * @return void
 * This function launch a notification, indicating there are reminders
 */
function RemindAlert(string $login)
{
    global $databaseAlert;
    if ($databaseAlert->hasPastAlert($login)) {
        echo "<script>";
        echo "alertToShow();";
        echo "</script>";
    }
}

/**
 * @param string $login
 * @param boolean $future
 * @return array|Exception|false|PDOException
 * This function put all the alerts for a given user depending on future (if true all the alerts/false only past ones)
 */
function ListAlert(string $login, bool $future)
{
    global $databaseAlert;
    if ($future) {
        $results = $databaseAlert->selectAlert($login, true);
    } else {
        $results = $databaseAlert->selectAlert($login, false);
    }
    return $results;
}


if (isset($_POST['Apply'])) {
    $_SESSION["Future"] = $_POST["Future"];
    header('Location: ../View/PageAlertes.php');
    die();
}

if (isset($_POST['Add'])) {

    if ($_POST['Note'] === 'Astley') {
        header('Location: https://www.youtube.com/watch?v=dQw4w9WgXcQ');
        die();
    }

    if ($_POST['Global']) {

        $databaseAlert->addAlert("global", $_POST['Date'], $_POST['Note']);
    } else {

        $databaseAlert->addAlert($user->getLogin(), $_POST['Date'], $_POST['Note']);
    }
    header('Location: ../View/PageAlertes.php');
    die();
}

if (isset($_POST['Delete'])) {
    $databaseAlert->deleteAlert($_POST['id'], $user->getLogin());
    header('Location: ../View/PageAlertes.php');
    die();
}


?>

<script>
    function createPopup() {
        // Création des éléments HTML
        var overlay = document.createElement("div");
        overlay.id = "overlay";

        var popup = document.createElement("div");
        popup.id = "popup";

        var closeBtn = document.createElement("span");
        closeBtn.id = "closeBtn";
        closeBtn.innerHTML = "×";
        closeBtn.onclick = closePopup;

        var h2 = document.createElement("h2");
        h2.innerHTML = "Alerte !";

        var p = document.createElement("p");
        p.innerHTML = "Vous avez une alerte à vérifier.";

        var closePopupBtn = document.createElement("button");
        closePopupBtn.innerHTML = "Fermer";
        closePopupBtn.onclick = closePopup;

        var redirectBtn = document.createElement("button");
        redirectBtn.innerHTML = "Aller vers une autre page";
        redirectBtn.onclick = redirectToPage;

        // Construction de la structure
        popup.appendChild(closeBtn);
        popup.appendChild(h2);
        popup.appendChild(p);
        popup.appendChild(closePopupBtn);
        popup.appendChild(redirectBtn);

        overlay.appendChild(popup);

        // Ajout au DOM
        document.body.appendChild(overlay);

        // Affichage du pop-up
        overlay.style.display = "flex";
    }

    function closePopup() {
        document.getElementById("overlay").style.display = "none";
    }

    function redirectToPage() {
        window.location.href = "../View/PageAlertes.php";
    }


</script>



