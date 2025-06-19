<?php
$parsed = json_decode($telemetryResponse, true);
if (isset($parsed[$key])) {
    $allData[$key] = $parsed[$key];               Toutes les données pour le graphique
    $latestValues[$key] = end($parsed[$key]);     Dernière valeur pour affichage séparé
}
