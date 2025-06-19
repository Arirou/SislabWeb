<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
$lang = $_SESSION['lang'] ?? 'french';
$translations = include '../Controller/translations.php';
$t = $translations[$lang];

include '../Controller/thingsboard_connexion.php';

$thingsboardUrl = 'http://ohw.us.to:8080';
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


        $curl = curl_init("{$thingsboardUrl}/api/device");
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "X-Authorization: Bearer $thingsboardToken"
            ],
            CURLOPT_POSTFIELDS => json_encode($data),
        ]);

        $response = curl_exec($curl);
        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($httpcode == 200 || $httpcode == 201) {
            $deviceData = json_decode($response, true);
            $deviceId = $deviceData['id']['id'] ?? null;

            if ($deviceId) {
                $assignUrl = "{$thingsboardUrl}/api/customer/{$customerId}/device/{$deviceId}";
                $ch = curl_init($assignUrl);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    "Content-Type: application/json",
                    "X-Authorization: Bearer $thingsboardToken"
                ]);
                curl_exec($ch);
                curl_close($ch);
            }

            $msg = "Device créé avec succès.";
            $success = 1;
        } else {
            $msg = "Erreur lors de la création du device : " . $response;
        }
    }

    $_SESSION['message'] = $msg;
    $_SESSION['success'] = $success;

    header("Location: ../View/DisplayCreationDevice.php");

    exit();
}
