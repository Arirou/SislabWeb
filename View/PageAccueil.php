<?php
ob_start();
$titre = "Home page";

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include '../Controller/ControllerAccueil.php';
include '../Model/ClassUtilisateur.php';
include '../Controller/thingsboard_connexion.php';

// Langue et traductions
$lang = $_SESSION['lang'] ?? 'french';
$translations = include '../Controller/translations.php';
$t = $translations[$lang];

function getAllDevices($url, $token) {
    $ch = curl_init("{$url}:8080/api/tenant/devices?pageSize=1000&page=0");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $token
    ]);
    curl_setopt($ch, CURLOPT_HTTPGET, true);
    $response = curl_exec($ch);
    curl_close($ch);
    $data = json_decode($response, true);
    return ['devices' => $data['data'] ?? [], 'total' => $data['totalElements'] ?? count($data['data'] ?? [])];
}

function getLastTelemetryTs($url, $token, $deviceId) {
    $ch = curl_init("{$url}:8080/api/plugins/telemetry/DEVICE/{$deviceId}/values/timeseries?limit=1");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'X-Authorization: Bearer ' . $token
    ]);
    curl_setopt($ch, CURLOPT_HTTPGET, true);
    $response = curl_exec($ch);
    curl_close($ch);
    $data = json_decode($response, true);
    if (!empty($data)) {
        $firstKey = array_key_first($data);
        return $data[$firstKey][0]['ts'] ?? null;
    }
    return null;
}

function isDeviceActive($lastTs) {
    $now = round(microtime(true) * 1000);
    $diff = $now - $lastTs;
    return ($lastTs !== null && $diff <= 5 * 60 * 1000);
}

if (isset($_SESSION['user'])) {
    $user = unserialize($_SESSION['user']);


    $url = "http://ohw.us.to";
    $token = getThingsBoardToken();
    $list  = $token ? getAllDevices($url, $token) : ['devices' => [], 'total' => 0];

    $devices         = $list['devices'];
    $totalDevices    = $list['total'];
    $activeDevices   = 0;
    $inactiveDevices = 0;
    $deviceStates    = [];

    foreach ($devices as $device) {
        $deviceId   = $device['id']['id'] ?? null;
        $deviceName = $device['name'] ?? 'Inconnu';
        if ($deviceId) {
            $lastTs = getLastTelemetryTs($url, $token, $deviceId);
            if (isDeviceActive($lastTs)) {
                $activeDevices++;
                $deviceStates[] = ['name' => $deviceName, 'state' => 'active'];
            } else {
                $inactiveDevices++;
                $deviceStates[] = ['name' => $deviceName, 'state' => 'inactive'];
            }
        }
    }
    ?>

    <main class="container py-5">
        <div class="card p-4" style="background-color: #0f94b4;">
            <h2><?= $t['home_title'] ?></h2>
            <table class="table table-bordered bg-white">
                <thead>
                <tr>
                    <th><?= $t['user'] ?></th>
                    <th><?= $t['total_devices'] ?></th>
                    <th><?= $t['active_devices'] ?></th>
                    <th><?= $t['inactive_devices'] ?></th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td><?= htmlspecialchars($user->getLogin()) ?></td>
                    <td><?= $totalDevices ?></td>
                    <td><?= $activeDevices ?></td>
                    <td><?= $inactiveDevices ?></td>
                </tr>
                </tbody>
            </table>

            <h2 class="mt-5"><?= $t['machine_details'] ?></h2>
            <table class="table table-bordered bg-white">
                <thead>
                <tr>
                    <th><?= $t['name'] ?></th>
                    <th><?= $t['status'] ?></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($deviceStates as $ds): ?>
                    <tr>
                        <td><?= htmlspecialchars($ds['name']) ?></td>
                        <td>
                            <?= $ds['state'] === 'active' ? $t['active'] : $t['inactive'] ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

    <?php
}
$content = ob_get_contents();
ob_end_clean();
require_once "../View/PageLayout.php";
?>
