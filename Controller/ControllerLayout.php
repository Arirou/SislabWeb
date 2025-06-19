<?php

global $utilisateur;

require_once("../Model/database/DatabaseAlert.php");

$databaseAlert = new DatabaseAlert();

if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'french'; // Langue par défaut
}
$lang = $_SESSION['lang'];
$translations = include '../Controller/translations.php';
$t = $translations[$lang];

function getAlert($utilisateur)
{
    global $databaseAlert;
    return $databaseAlert->hasPastAlert($utilisateur);
}

