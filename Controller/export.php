<?php


$data = $_SESSION['telemetry_data'];
$format = $_GET['format'];
$filename = "export_" . date("Y-m-d_H-i-s");

if ($format === 'json') {
    header('Content-Type: application/json');
    header("Content-Disposition: attachment; filename={$filename}.json");
    echo json_encode($data, JSON_PRETTY_PRINT);
    exit;
}

if ($format === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header("Content-Disposition: attachment; filename={$filename}.csv");

    $output = fopen('php://output', 'w');
    fputcsv($output, ['Key', 'Date', 'Time', 'Value'], ';');

    foreach ($data as $key => $entries) {
        foreach ($entries as $entry) {
            $ts = $entry['ts'] / 1000;
            fputcsv($output, [
                $key,
                date('d/m/Y', $ts),
                date('H:i:s', $ts),
                $entry['value'] ?? ''
            ], ';');
        }
    }

    fclose($output);
    exit;
}

if ($format === 'pdf') {
    require_once '../lib/tcpdf/tcpdf.php';

    $pdf = new TCPDF();
    $pdf->AddPage();
    $pdf->SetFont('helvetica', '', 10);

    foreach ($data as $key => $entries) {
        $pdf->SetFont('', 'B', 12);
        $pdf->Write(0, "Key: $key", '', 0, 'L', true);
        $pdf->SetFont('', '', 10);

        foreach ($entries as $entry) {
            $ts = $entry['ts'] / 1000;
            $line = date('d/m/Y H:i:s', $ts) . " → " . $entry['value'];
            $pdf->Write(0, $line, '', 0, 'L', true);
        }

        $pdf->Ln();
    }

    $pdf->Output("{$filename}.pdf", 'D');
    exit;
}

http_response_code(400);
echo "Unsupported format.";
