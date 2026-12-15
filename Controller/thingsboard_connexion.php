<?php
// Paramètres de connexion à ThingsBoard (avec mode démo/mock activé par défaut si le serveur distant est indisponible)
$url         = "http://ohw.us.to";
$thingsboardBaseUrl = getenv('SISLAB_TB_URL') ?: "{$url}:8080";
$username_tb = getenv('SISLAB_TB_USER') ?: "ducmanh.m18@gmail.com";
$password_tb = getenv('SISLAB_TB_PASS') ?: "!otmanh2022";

function getThingsBoardBaseUrl(): string
{
    global $thingsboardBaseUrl;
    return rtrim($thingsboardBaseUrl, '/');
}

function isThingsBoardMockMode(): bool
{
    $mockEnv = getenv('SISLAB_TB_MOCK');
    if ($mockEnv === false || $mockEnv === '') {
        return true;
    }
    if (in_array(strtolower(trim($mockEnv)), ['0', 'false', 'off', 'no'], true)) {
        return isset($_SESSION['tb_offline_until']) && $_SESSION['tb_offline_until'] > time();
    }
    return true;
}

function initThingsBoardMockStore(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        return;
    }
    if (!isset($_SESSION['tb_mock_devices'])) {
        $_SESSION['tb_mock_devices'] = [
            'demo-cnc-01' => [
                'id' => ['id' => 'demo-cnc-01', 'entityType' => 'DEVICE'],
                'name' => 'CNC Milling Machine #01',
                'type' => 'CNC',
                'label' => 'Hall A - Bay 1',
                'additionalInfo' => [
                    'gateway' => false,
                    'description' => '5-axis CNC machining center',
                ],
                'lastOffsetSec' => 60,
                'telemetry_specs' => [
                    'temperature' => ['base' => 44.5, 'amp' => 3.2],
                    'vibration'   => ['base' => 1.8,  'amp' => 0.45],
                    'power_kw'    => ['base' => 12.4, 'amp' => 2.1],
                ],
            ],
            'demo-press-02' => [
                'id' => ['id' => 'demo-press-02', 'entityType' => 'DEVICE'],
                'name' => 'Hydraulic Press #02',
                'type' => 'Press',
                'label' => 'Hall A - Bay 3',
                'additionalInfo' => [
                    'gateway' => false,
                    'description' => '200T hydraulic stamping press',
                ],
                'lastOffsetSec' => 120,
                'telemetry_specs' => [
                    'pressure_bar' => ['base' => 185.0, 'amp' => 12.0],
                    'temperature'  => ['base' => 51.0,  'amp' => 4.0],
                ],
            ],
            'demo-env-03' => [
                'id' => ['id' => 'demo-env-03', 'entityType' => 'DEVICE'],
                'name' => 'Lab Environment Sensor #03',
                'type' => 'Sensor',
                'label' => 'Cleanroom B',
                'additionalInfo' => [
                    'gateway' => true,
                    'description' => 'Ambient temperature and humidity gateway',
                ],
                'lastOffsetSec' => 30,
                'telemetry_specs' => [
                    'temperature' => ['base' => 22.3, 'amp' => 0.8],
                    'humidity'    => ['base' => 48.0, 'amp' => 3.5],
                ],
            ],
            'demo-lathe-04' => [
                'id' => ['id' => 'demo-lathe-04', 'entityType' => 'DEVICE'],
                'name' => 'Industrial Lathe #04',
                'type' => 'Lathe',
                'label' => 'Hall B - Bay 2',
                'additionalInfo' => [
                    'gateway' => false,
                    'description' => 'Scheduled maintenance unit',
                ],
                'lastOffsetSec' => 7200,
                'telemetry_specs' => [
                    'temperature' => ['base' => 26.0, 'amp' => 1.0],
                    'rpm'         => ['base' => 0.0,  'amp' => 0.0],
                ],
            ],
        ];
    }

    if (!isset($_SESSION['tb_mock_customers'])) {
        $_SESSION['tb_mock_customers'] = [
            ['id' => ['id' => 'cust-01', 'entityType' => 'CUSTOMER'], 'title' => 'Sislab Research Lab'],
            ['id' => ['id' => 'cust-02', 'entityType' => 'CUSTOMER'], 'title' => 'Factory Hall A'],
            ['id' => ['id' => 'cust-03', 'entityType' => 'CUSTOMER'], 'title' => 'Factory Hall B'],
        ];
    }
}

function getMockDevicesMap(): array
{
    initThingsBoardMockStore();
    return $_SESSION['tb_mock_devices'] ?? [];
}

function buildMockSeriesForDevice(array $device, string $key): array
{
    $specs = $device['telemetry_specs'] ?? [];
    if (!isset($specs[$key])) {
        return [];
    }
    $base = (float)$specs[$key]['base'];
    $amp  = (float)$specs[$key]['amp'];
    $endSec = time() - (int)($device['lastOffsetSec'] ?? 60);
    $points = [];
    for ($i = 23; $i >= 0; $i--) {
        $ts = ($endSec - $i * 3600) * 1000;
        $val = round($base + $amp * sin(($i + strlen($device['name'])) * 0.65), 2);
        $points[] = ['ts' => $ts, 'value' => (string)$val];
    }
    return $points;
}

/**
 * Exécute une requête HTTP vers ThingsBoard avec timeouts courts pour éviter les blocages.
 */
function tbApiRequest(string $path, string $method = 'GET', ?array $payload = null, ?string $token = null): array
{
    if (empty($token) && $path !== '/api/auth/login') {
        return ['http_code' => 0, 'data' => null, 'raw' => ''];
    }

    $connectTimeout = (int)(getenv('SISLAB_TB_CONNECT_TIMEOUT') ?: 2);
    $timeout = (int)(getenv('SISLAB_TB_TIMEOUT') ?: 3);
    $fullUrl = getThingsBoardBaseUrl() . $path;

    $headers = ['Content-Type: application/json'];
    if (!empty($token)) {
        $headers[] = 'X-Authorization: Bearer ' . $token;
    }

    $ch = curl_init($fullUrl);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_CONNECTTIMEOUT => $connectTimeout,
        CURLOPT_TIMEOUT        => $timeout,
    ]);

    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        if ($payload !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        }
    }

    $raw = curl_exec($ch);
    $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($raw === false || $httpCode === 0) {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION['tb_offline_until'] = time() + 60;
        }
        return ['http_code' => 0, 'data' => null, 'raw' => ''];
    }

    return [
        'http_code' => $httpCode,
        'data'      => json_decode($raw, true),
        'raw'       => $raw,
    ];
}

/**
 * Récupère le token ThingsBoard (ou 'mock-token' en mode démo / fallback hors ligne).
 */
function getThingsBoardToken(): ?string
{
    global $username_tb, $password_tb;

    if (isThingsBoardMockMode()) {
        initThingsBoardMockStore();
        return 'mock-token';
    }

    if (session_status() === PHP_SESSION_ACTIVE
        && !empty($_SESSION['tb_token'])
        && !empty($_SESSION['tb_token_expires_at'])
        && $_SESSION['tb_token_expires_at'] > time()
    ) {
        return $_SESSION['tb_token'];
    }

    $res = tbApiRequest('/api/auth/login', 'POST', [
        'username' => $username_tb,
        'password' => $password_tb,
    ]);

    $token = $res['data']['token'] ?? null;
    if ($token) {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION['tb_token'] = $token;
            $_SESSION['tb_token_expires_at'] = time() + 900;
        }
        return $token;
    }

    initThingsBoardMockStore();
    return 'mock-token';
}

function tbGetAllDevices(?string $token): array
{
    if (empty($token)) {
        return ['devices' => [], 'total' => 0];
    }
    if ($token === 'mock-token' || isThingsBoardMockMode()) {
        $devices = array_values(getMockDevicesMap());
        return ['devices' => $devices, 'total' => count($devices)];
    }

    $res = tbApiRequest('/api/tenant/devices?pageSize=1000&page=0', 'GET', null, $token);
    if ($res['http_code'] === 0) {
        $devices = array_values(getMockDevicesMap());
        return ['devices' => $devices, 'total' => count($devices)];
    }

    $data = $res['data'] ?? [];
    $devices = $data['data'] ?? [];
    return [
        'devices' => $devices,
        'total'   => $data['totalElements'] ?? count($devices),
    ];
}

function tbGetDeviceById(?string $token, string $deviceId): ?array
{
    if (empty($token) || $deviceId === '') {
        return null;
    }
    if ($token === 'mock-token' || isThingsBoardMockMode()) {
        $map = getMockDevicesMap();
        return $map[$deviceId] ?? null;
    }

    $res = tbApiRequest('/api/device/' . rawurlencode($deviceId), 'GET', null, $token);
    if ($res['http_code'] === 0) {
        $map = getMockDevicesMap();
        return $map[$deviceId] ?? null;
    }
    return is_array($res['data']) ? $res['data'] : null;
}

function tbGetLatestTelemetryTs(?string $token, string $deviceId): ?int
{
    if (empty($token) || $deviceId === '') {
        return null;
    }
    if ($token === 'mock-token' || isThingsBoardMockMode()) {
        $map = getMockDevicesMap();
        if (!isset($map[$deviceId])) {
            return null;
        }
        $offset = (int)($map[$deviceId]['lastOffsetSec'] ?? 60);
        return (time() - $offset) * 1000;
    }

    $res = tbApiRequest('/api/plugins/telemetry/DEVICE/' . rawurlencode($deviceId) . '/values/timeseries?limit=1', 'GET', null, $token);
    if ($res['http_code'] === 0) {
        $map = getMockDevicesMap();
        if (isset($map[$deviceId])) {
            return (time() - (int)($map[$deviceId]['lastOffsetSec'] ?? 60)) * 1000;
        }
        return null;
    }

    $data = $res['data'] ?? [];
    if (!is_array($data) || empty($data)) {
        return null;
    }
    $lastTs = null;
    foreach ($data as $values) {
        if (!is_array($values)) {
            continue;
        }
        foreach ($values as $entry) {
            if (isset($entry['ts']) && ($lastTs === null || $entry['ts'] > $lastTs)) {
                $lastTs = (int)$entry['ts'];
            }
        }
    }
    return $lastTs;
}

function tbGetTelemetryKeys(?string $token, string $deviceId): array
{
    if (empty($token) || $deviceId === '') {
        return [];
    }
    if ($token === 'mock-token' || isThingsBoardMockMode()) {
        $map = getMockDevicesMap();
        if (!isset($map[$deviceId])) {
            return [];
        }
        return array_keys($map[$deviceId]['telemetry_specs'] ?? []);
    }

    $res = tbApiRequest('/api/plugins/telemetry/DEVICE/' . rawurlencode($deviceId) . '/keys/timeseries', 'GET', null, $token);
    if ($res['http_code'] === 0) {
        $map = getMockDevicesMap();
        return isset($map[$deviceId]) ? array_keys($map[$deviceId]['telemetry_specs'] ?? []) : [];
    }
    return is_array($res['data']) ? $res['data'] : [];
}

function tbGetTelemetrySeries(?string $token, string $deviceId, string $key, int $startTs, int $endTs): array
{
    if (empty($token) || $deviceId === '' || $key === '') {
        return [];
    }
    if ($token === 'mock-token' || isThingsBoardMockMode()) {
        $map = getMockDevicesMap();
        if (!isset($map[$deviceId])) {
            return [];
        }
        return buildMockSeriesForDevice($map[$deviceId], $key);
    }

    $path = '/api/plugins/telemetry/DEVICE/' . rawurlencode($deviceId)
        . '/values/timeseries?keys=' . rawurlencode($key)
        . '&startTs=' . $startTs . '&endTs=' . $endTs . '&interval=3600000&agg=NONE';
    $res = tbApiRequest($path, 'GET', null, $token);
    if ($res['http_code'] === 0) {
        $map = getMockDevicesMap();
        return isset($map[$deviceId]) ? buildMockSeriesForDevice($map[$deviceId], $key) : [];
    }
    return $res['data'][$key] ?? [];
}

function tbGetCustomers(?string $token): array
{
    if (empty($token)) {
        return [];
    }
    if ($token === 'mock-token' || isThingsBoardMockMode()) {
        initThingsBoardMockStore();
        return $_SESSION['tb_mock_customers'] ?? [];
    }

    $res = tbApiRequest('/api/customers?pageSize=1000&page=0', 'GET', null, $token);
    if ($res['http_code'] === 0) {
        initThingsBoardMockStore();
        return $_SESSION['tb_mock_customers'] ?? [];
    }
    return $res['data']['data'] ?? [];
}

function tbCreateDevice(?string $token, array $data, string $customerId): array
{
    if (empty($token)) {
        return ['success' => false, 'device' => null, 'error' => 'Token ThingsBoard manquant.'];
    }
    if ($token === 'mock-token' || isThingsBoardMockMode()) {
        initThingsBoardMockStore();
        $id = 'demo-' . substr(md5($data['name'] . microtime(true)), 0, 8);
        $newDevice = [
            'id'             => ['id' => $id, 'entityType' => 'DEVICE'],
            'name'           => $data['name'],
            'type'           => $data['type'] ?? 'default',
            'label'          => $data['label'] ?? '',
            'customerId'     => ['id' => $customerId, 'entityType' => 'CUSTOMER'],
            'additionalInfo' => $data['additionalInfo'] ?? ['description' => '', 'gateway' => false],
            'lastOffsetSec'  => 15,
            'telemetry_specs' => [
                'temperature' => ['base' => 36.5, 'amp' => 2.0],
                'power_kw'    => ['base' => 5.5,  'amp' => 1.2],
            ],
        ];
        $_SESSION['tb_mock_devices'][$id] = $newDevice;
        return ['success' => true, 'device' => $newDevice, 'error' => null];
    }

    $res = tbApiRequest('/api/device', 'POST', $data, $token);
    if ($res['http_code'] === 200 || $res['http_code'] === 201) {
        $deviceData = $res['data'];
        $deviceId = $deviceData['id']['id'] ?? null;
        if ($deviceId && $customerId !== '') {
            tbApiRequest('/api/customer/' . rawurlencode($customerId) . '/device/' . rawurlencode($deviceId), 'POST', null, $token);
        }
        return ['success' => true, 'device' => $deviceData, 'error' => null];
    }

    return ['success' => false, 'device' => null, 'error' => $res['raw']];
}
