<?php
ob_start();
$titre = "List of machines";
session_start();

if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit();
}

include '../Model/ClassUtilisateur.php';
include '../Controller/thingsboard_connexion.php';

$lang = $_SESSION['lang'] ?? 'french';
$translations = include '../Controller/translations.php';
$t = $translations[$lang];

$user = unserialize($_SESSION['user']);

$thingsboardUrl = 'http://ohw.us.to:8080';
$token = getThingsBoardToken();

// Récupérer tous les devices
$ch = curl_init("{$thingsboardUrl}/api/tenant/devices?pageSize=1000&page=0");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "X-Authorization: Bearer $token",
    "Content-Type: application/json"
]);
$response = curl_exec($ch);
curl_close($ch);
$data = json_decode($response, true);
$devices = $data['data'] ?? [];

// Récupérer la dernière télémétrie pour chaque device
$deviceStates = [];

foreach ($devices as $device) {
    $deviceId = $device['id']['id'];
    $url = "{$thingsboardUrl}/api/plugins/telemetry/DEVICE/{$deviceId}/values/timeseries?limit=1";

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "X-Authorization: Bearer $token",
        "Content-Type: application/json"
    ]);
    $telemetryResponse = curl_exec($ch);
    curl_close($ch);
    $telemetry = json_decode($telemetryResponse, true);

    $lastTs = null;
    foreach ($telemetry as $key => $values) {
        foreach ($values as $entry) {
            if ($lastTs === null || $entry['ts'] > $lastTs) {
                $lastTs = $entry['ts'];
            }
        }
    }

    $deviceStates[$deviceId] = $lastTs;
}
?>

<section class="container mt-5">
    <h2 class="mb-4 text-center"><?= $t['machine_list_title'] ?> 🛠️</h2>

    <div class="d-flex flex-wrap justify-content-center">
        <?php foreach ($devices as $device): ?>
            <?php
            $deviceId = $device['id']['id'];
            $lastTs = $deviceStates[$deviceId] ?? null;
            $isActive = $lastTs && $lastTs > (time() - 300) * 1000;
            $statusClass = $isActive ? 'active' : 'inactive';
            $lastDate = $lastTs ? date('d/m/Y H:i:s', intval($lastTs / 1000)) : $t['no_data'];
            ?>
            <div class="card m-2 p-3 text-center device-card"
                 onclick="location.href='PageMachineDetail.php?deviceId=<?= urlencode($deviceId) ?>'">
                <div class="mb-2">
                    <span class="status-dot <?= $statusClass ?>"></span>
                </div>
                <div class="fw-bold"><?= htmlspecialchars($device['name']) ?></div>
                <div class="text-muted" style="font-size: 0.85em"><?= $lastDate ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<style>
    .device-card {
        width: 200px;
        cursor: pointer;
        background-color: #0f94b4;
        color: black;
    }

    .status-dot {
        width: 15px;
        height: 15px;
        border-radius: 50%;
        display: inline-block;
    }

    .active {
        background-color: green;
    }

    .inactive {
        background-color: red;
    }
</style>

<?php
$content = ob_get_contents();
ob_end_clean();
require_once "../View/PageLayout.php";
?>
