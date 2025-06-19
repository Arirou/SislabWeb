<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

ob_start();
$titre = "Send emails";
$conn = require "../Model/Database.php";

include '../Model/ClassUtilisateur.php';
session_start();

// Langue et traductions
$lang = $_SESSION['lang'] ?? 'french';
$translations = include '../Controller/translations.php';
$t = $translations[$lang];
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9"
          crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title><?= htmlspecialchars($t['send_mail']) ?></title>
    <style>
        .card {
            background-color: #0f94b4;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"><?= htmlspecialchars($t['mail_info']) ?></div>
                <div class="card-body">
                    <form method="post" action="../Controller/ControllerEnvoieMail.php" enctype="multipart/form-data">
                        <?php if (!empty($feedback)) { ?>
                            <div class="alert alert-info"><?= htmlspecialchars($feedback) ?></div>
                        <?php } ?>

                        <div class="form-group">
                            <label for="email"><?= htmlspecialchars($t['to']) ?></label>
                            <input type="email" id="email" name="email" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="subject"><?= htmlspecialchars($t['subject']) ?></label>
                            <input type="text" id="subject" name="subject" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="message"><?= htmlspecialchars($t['message']) ?></label>
                            <textarea id="message" name="message" class="form-control" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="attachment"><?= htmlspecialchars($t['attachment']) ?></label>
                            <input type="file" id="attachment" name="attachment" class="form-control-file">
                        </div>
                        <button type="submit" class="btn btn-primary"><?= htmlspecialchars($t['send']) ?></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        <?php
        if (isset($_SESSION['message']) && isset($_SESSION['message_type'])) {
            echo "Swal.fire({
                icon: '" . $_SESSION['message_type'] . "',
                title: '" . addslashes($_SESSION['message']) . "',
                showConfirmButton: true
            });";
            unset($_SESSION['message']);
            unset($_SESSION['message_type']);
        }
        ?>
    });
</script>
</body>
</html>

<?php
$content = ob_get_contents();
ob_end_clean();

require_once "../View/PageLayout.php";
?>
