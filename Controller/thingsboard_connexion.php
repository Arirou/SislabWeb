<?php
// Paramètres fixes de connexion à ThingsBoard
$url         = "http://ohw.us.to";
$username_tb = "ducmanh.m18@gmail.com";
$password_tb = "!otmanh2022";

// Fonction : récupère le token
function getThingsBoardToken() {
    global $url, $username_tb, $password_tb;

    $ch = curl_init("{$url}:8080/api/auth/login");
    $payload = json_encode(["username" => $username_tb, "password" => $password_tb]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_POST, true);
    $response = curl_exec($ch);
    curl_close($ch);
    $data = json_decode($response, true);
    return $data['token'] ?? null;
}