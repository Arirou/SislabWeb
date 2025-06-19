<?php
ob_start();
$titre = "System details";

session_start();
include '../Model/ClassUtilisateur.php';
include '../Controller/thingsboard_connexion.php';

$user = isset($_SESSION['user']) ? unserialize($_SESSION['user']) : null;

$lang = $_SESSION['lang'] ?? 'french';
$translations = include '../Controller/translations.php';
$t = $translations[$lang];

$thingsboardUrl = 'http://ohw.us.to:8080';
$token = getThingsBoardToken();

$deviceId = $_GET['deviceId'] ?? null;

if (!$deviceId) {
    echo $t['device_not_found'];
    exit;
}

// Infos du device
$ch = curl_init("{$thingsboardUrl}/api/device/{$deviceId}");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "X-Authorization: Bearer $token",
    "Content-Type: application/json"
]);
$response = curl_exec($ch);
curl_close($ch);
$device = json_decode($response, true);

// Clés
$ch = curl_init("{$thingsboardUrl}/api/plugins/telemetry/DEVICE/{$deviceId}/keys/timeseries");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "X-Authorization: Bearer $token",
    "Content-Type: application/json"
]);
$keysResponse = curl_exec($ch);
curl_close($ch);
$keys = json_decode($keysResponse, true);

// Données
$startTs = (time() - 30 * 86400) * 1000;
$endTs = time() * 1000;
$allData = [];
$latestValues = [];

foreach ($keys as $key) {
    $url = "{$thingsboardUrl}/api/plugins/telemetry/DEVICE/{$deviceId}/values/timeseries?keys={$key}&startTs={$startTs}&endTs={$endTs}&interval=3600000&agg=NONE";
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "X-Authorization: Bearer $token",
        "Content-Type: application/json"
    ]);
    $telemetryResponse = curl_exec($ch);
    curl_close($ch);
    $parsed = json_decode($telemetryResponse, true);
    if (isset($parsed[$key])) {
        $allData[$key] = $parsed[$key];
        $latestValues[$key] = end($parsed[$key]);
    }
}
?>

<section class="container mt-5">
    <div class="d-flex justify-content-between mb-4">
        <a href="PageMachines.php" class="btn btn-secondary"><?= $t['back_to_list'] ?></a>
        <div class="dropdown">
            <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown"><?= $t['export_button'] ?></button>
            <ul class="dropdown-menu">
                <li><button class="dropdown-item" onclick="exportData('json')"><?= $t['export_json'] ?></button></li>
                <li><button class="dropdown-item" onclick="exportData('csv')"><?= $t['export_csv'] ?></button></li>
                <li><button class="dropdown-item" onclick="exportData('pdf')"><?= $t['export_pdf'] ?></button></li>
            </ul>

        </div>
    </div>

    <h2><?= $t['device_details_title'] ?></h2>

    <?php if ($device): ?>
        <div class="card mb-4 p-3">
            <p><strong><?= $t['device_name'] ?> :</strong> <?= htmlspecialchars($device['name']) ?></p>
            <p><strong><?= $t['device_type'] ?> :</strong> <?= htmlspecialchars($device['type']) ?></p>
            <p><strong><?= $t['device_label'] ?> :</strong> <?= htmlspecialchars($device['label'] ?? '-') ?></p>
            <p><strong><?= $t['device_gateway'] ?> :</strong> <?= $device['additionalInfo']['gateway'] ?? 'Non spécifié' ?></p>
            <p><strong><?= $t['device_description'] ?> :</strong> <?= htmlspecialchars($device['additionalInfo']['description'] ?? '-') ?></p>
        </div>

        <?php if (!empty($allData)): ?>
            <h4><?= $t['last_30_days_data'] ?></h4>
            <?php foreach ($allData as $key => $values): ?>
                <?php
                $isNumeric = is_numeric($values[0]['value'] ?? null);
                if (!$isNumeric) continue;
                $last = $latestValues[$key];
                $lastVal = htmlspecialchars($last['value']);
                $lastTime = date('d/m/Y H:i:s', $last['ts'] / 1000);
                $chartId = "chart_" . preg_replace('/[^a-zA-Z0-9_]/', '_', $key);
                ?>
                <div class="chart-container mb-5">
                    <h5><?= htmlspecialchars($key) ?></h5>
                    <canvas id="<?= $chartId ?>"></canvas>
                    <div class="latest-value mt-2">
                        <?= $t['last_value'] ?> <strong><?= $lastVal ?></strong> (<?= $lastTime ?>)
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-muted"><?= $t['no_data_found'] ?></p>
        <?php endif; ?>
    <?php else: ?>
        <p class="text-danger"><?= $t['device_not_found'] ?></p>
    <?php endif; ?>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
    const telemetryData = <?= json_encode($allData) ?>;

    function triggerDownload(blob, filename) {
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = filename;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    }

    function exportData(format) {
        const filename = 'telemetrie_<?= addslashes($device['name']) ?>';

        if (format === 'json') {
            const blob = new Blob([JSON.stringify(telemetryData, null, 2)], { type: 'application/json' });
            triggerDownload(blob, filename + '.json');
        } else if (format === 'csv') {
            let csv = '\uFEFFClé;Date;Heure;Valeur\n';
            const sortedKeys = Object.keys(telemetryData).sort();

            for (const key of sortedKeys) {
                const sortedValues = telemetryData[key].sort((a, b) => a.ts - b.ts);
                for (const entry of sortedValues) {
                    const ts = entry.ts;
                    const dateObj = new Date(ts);
                    const date = dateObj.toLocaleDateString("fr-FR");
                    const time = dateObj.toLocaleTimeString("fr-FR");
                    const value = entry.value ?? '';
                    csv += `${key};${date};${time};${value}\n`;
                }
            }

            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            triggerDownload(blob, filename + '.csv');
        } else if (format === 'pdf') {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();
            doc.setFontSize(16);
            doc.text("<?= addslashes($t['pdf_report_title']) ?> - <?= addslashes($device['name']) ?>", 10, 10);
            let y = 20;
            const charts = document.querySelectorAll('canvas');
            let chartIndex = 0;

            for (const key in telemetryData) {
                if (y > 230) {
                    doc.addPage();
                    y = 10;
                }
                const canvas = charts[chartIndex++];
                const imgData = canvas.toDataURL('image/png');
                doc.addImage(imgData, 'PNG', 10, y, 180, 60);
                y += 65;

                doc.setFontSize(10);
                doc.text(`Clé : ${key}`, 10, y);
                y += 5;

                const values = telemetryData[key];
                for (let i = 0; i < Math.min(values.length, 10); i++) {
                    const val = values[i];
                    const time = new Date(val.ts).toLocaleString();
                    const text = `- ${time} → ${val.value}`;
                    doc.text(text, 12, y);
                    y += 4;
                    if (y > 280) {
                        doc.addPage();
                        y = 10;
                    }
                }
                y += 5;
            }

            doc.save(filename + '.pdf');
        }
    }
</script>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        <?php foreach ($allData as $key => $values):
        $isNumeric = is_numeric($values[0]['value'] ?? null);
        if (!$isNumeric) continue;
        $chartId = "chart_" . preg_replace('/[^a-zA-Z0-9_]/', '_', $key);
        ?>
        new Chart(document.getElementById("<?= $chartId ?>").getContext('2d'), {
            type: 'line',
            data: {
                labels: <?= json_encode(array_map(fn($v) => date('d/m H:i', $v['ts'] / 1000), $values)) ?>,
                datasets: [{
                    label: "<?= $key ?>",
                    data: <?= json_encode(array_map(fn($v) => floatval($v['value']), $values)) ?>,
                    borderColor: 'rgba(75, 192, 192, 1)',
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: true }},
                scales: { x: { ticks: { autoSkip: true, maxTicksLimit: 12 } } }
            }
        });
        <?php endforeach; ?>
    });
</script>

<?php
$content = ob_get_clean();
require_once "../View/PageLayout.php";
?>
