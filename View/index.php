<?php
ob_start();
$titre = "SISLAB";
error_reporting(E_ALL);
ini_set('display_errors', 1);
$content = ob_get_contents();

ob_end_clean();
require_once __DIR__ . "/PageLayout.php";

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil</title>
</head>
<body>
