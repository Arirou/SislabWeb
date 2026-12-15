<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
$lang = $_SESSION['lang'] ?? 'french';
$translations = include '../Controller/translations.php';
$t = $translations[$lang];

include '../Controller/thingsboard_connexion.php';

$thingsboardToken = getThingsBoardToken();

$msg = '';
$success = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $deviceName = !empty($_POST['deviceName']) ? trim($_POST['deviceName']) : null;
    $label = !empty($_POST['label']) ? trim($_POST['label']) : null;
    $description = !empty($_POST['description']) ? trim($_POST['description']) : null;
    $isGateway = isset($_POST['isGateway']) ? true : false;
    $customerId = !empty($_POST['customerId']) ? trim($_POST['customerId']) : null;

    if (!$deviceName || !$customerId) {
        $msg = "Le nom du device et le client sont obligatoires.";
    } else {
        $data = [
            "name" => $deviceName,
            "type" => "default",
            "label" => $label,
            "additionalInfo" => [
                "description" => $description,
                "gateway" => $isGateway
            ]
        ];


        $res = tbCreateDevice($thingsboardToken, $data, $customerId);
        if ($res['success']) {
            $msg = "Device créé avec succès.";
            $success = 1;
        } else {
            $msg = "Erreur lors de la création du device : " . ($res['error'] ?? '');
        }
    }

    $_SESSION['message'] = $msg;
    $_SESSION['success'] = $success;

    header("Location: ../View/DisplayCreationDevice.php");

    exit();
}
