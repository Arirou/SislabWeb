<?php

require_once __DIR__ . "/../../vendor/autoload.php";

session_start();
global $database;
global $utilisateur;
$utilisateur = null;

//Si l'utilisateur ne s'est pas connecté
if (isset($_SESSION["user"]) && $_SESSION["user"] != "") {
    $utilisateur = $_SESSION["user"];
}
require_once("../view/index.php");

if ($utilisateur != null) {
    //Si l'utilisateur est une secrétaire
    if ($utilisateur->getRole()->getIdRole() == 1) {
        require_once("../view/rechercheEtudiant.php");
        require_once("../controller/etudiants_list.php");
    }
}
?>