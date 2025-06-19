<?php

session_start();
$lang = $_SESSION['lang'] ?? 'french';
$translations = include '../Controller/translations.php';
$t = $translations[$lang];

error_reporting(E_ALL);
ini_set('display_errors', 1);

$mail = require '../Controller/ControllerMailConfig.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $mail->addAddress($_POST['email']);
        $mail->isHTML(true);
        $mail->Subject = $_POST['subject'];
        $mail->Body = $_POST['message'];
        $mail->AltBody = strip_tags($_POST['message']);

        if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
            $tmpName = $_FILES['attachment']['tmp_name'];
            $originalName = $_FILES['attachment']['name'];
            $maxSize = 10 * 1024 * 1024; // 10 Mo

            if ($_FILES['attachment']['size'] > $maxSize) {
                $zipPath = sys_get_temp_dir() . '/' . pathinfo($originalName, PATHINFO_FILENAME) . '.zip';

                $zip = new ZipArchive();
                if ($zip->open($zipPath, ZipArchive::CREATE) === TRUE) {
                    $zip->addFile($tmpName, $originalName);
                    $zip->close();
                    $mail->addAttachment($zipPath, pathinfo($originalName, PATHINFO_FILENAME) . '.zip');
                } else {
                    throw new Exception("Impossible de créer l'archive ZIP.");
                }
            } else {
                $mail->addAttachment($tmpName, $originalName);
            }
        }

        $mail->send();
        $_SESSION['message'] = 'Mail envoyé avec succès !';
        $_SESSION['message_type'] = 'success';

        // Nettoyage du zip temporaire s'il existe
        if (isset($zipPath) && file_exists($zipPath)) {
            unlink($zipPath);
        }
    } catch (Exception $e) {
        $_SESSION['message'] = 'Erreur rencontrée lors de l\'envoi : ' . $mail->ErrorInfo;
        $_SESSION['message_type'] = 'error';
    }

    header('Location: ../View/PageEnvoieMail.php');
    exit;
}
?>
