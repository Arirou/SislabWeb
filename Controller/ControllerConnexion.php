<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

require_once('../Model/database/DatabaseSecurity.php');
require_once('../Model/database/DatabaseUser.php');
include_once('../Model/ClassUtilisateur.php');


$databaseIP = new DatabaseSecurity();
$databaseUser = new DatabaseUser();


$ip = $_SERVER['REMOTE_ADDR'];
$nbTentative = $databaseIP->nbTentative($ip);
$nbTentativeDDOS = $databaseIP->securityDDOS($ip);


//Cas où les forms sont vides
if ($_POST['login'] == null || $_POST['password'] == null) {
    $_SESSION['erreur'] = 'Login ou Mot de passe non renseignée';
    header('Location: ../View/PageConnexion.php');
    exit();
}


//Cas de tentative de connection trop brutale
if ($nbTentativeDDOS['nbtentative'] >= 20) {
    $_SESSION['erreur'] = 'Tentative DDOS, trop de connection';
    header('Location: ../View/PageConnexion.php');
    exit();
}

//Bloquer la connection s'il y a déjà eu trois tentatives de connection
if ($nbTentative['nbtentative'] >= 3) {
    $databaseIP->addExpiration($ip);
    $databaseIP->deleteTentativeIp($ip);
    $_SESSION['erreur'] = 'Nombre de tentative expirée';
    header('Location: ../View/PageConnexion.php');
    exit();
}


//Cas où le login est erronée
if (!$databaseUser->isLoginExist($_POST['login'])) {
    $databaseIP->addTentativeIp($ip, false);
    $_SESSION['erreur'] = 'Mauvais login';
    header('Location: ../View/PageConnexion.php');
    exit();
}

//Cas où le mot de passe est erronée
if (!$databaseUser->searchUserHash($_POST['login'], $_POST['password'])) {
    $databaseIP->addTentativeIp($ip, false);
    sleep(3);
    $_SESSION['erreur'] = 'Mauvais mot de passe';
    header('Location: ../View/PageConnexion.php');
    exit();
}

$databaseIP->addTentativeIp($ip, true);
$databaseIP->deleteTentativeIp($ip);

$user = $databaseUser->getUserWithId($_POST['login']);

$role = $databaseUser->getRole($_POST['login']);
$userFormation = [];

$userObject = new Utilisateur($_POST['login'], $_POST['password'], $user[0]['firstname'], $user[0]['username'], $role, $user[0]['email'], $userFormation);
$_SESSION['user'] = serialize($userObject);

header("location: ../View/PageAccueil.php");