<?php


require_once("../Model/database/DatabaseUser.php");

$databaseUser = new DatabaseUser();

if (empty($_SESSION['user'])) {
    echo '<script>
        alert("Veuillez vous connecter");
        window.location.href = "../View/index.php";
        </script>';
}


/**
 * @param $login String login du compte
 * @return mixed|null Récupère les informations du compte utilisateur
 */
function getUserProfile($login)
{
    global $databaseUser;
    return $databaseUser->showUserProfile($login);
}

/**
 * @param $login login du compte
 * @return mixed récupère le rôle du compte utilisateur
 */
function ControllerGetRole($login)
{
    global $databaseUser;
    return $databaseUser->getRole($login);
}

if (isset($_POST['retourAccueil'])) {
    header('Location: ../View/PageAccueil.php');
}

if (isset($_POST['modifierMotdePasse'])) {
    header('Location: ../View/PageModifierMotDePasse.php');
}

if(isset($_POST['modiferProfil'])){
    header('Location: ../View/PageModifierCompte.php');
}
