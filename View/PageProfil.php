<?php
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit();
}

$titre = "Profil";

include '../Model/ClassUtilisateur.php';
include '../Controller/ControllerPageProfil.php';

$lang = $_SESSION['lang'] ?? 'french';
$translations = include '../Controller/translations.php';
$t = $translations[$lang];

$user = unserialize($_SESSION['user']);
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="../public/js/ControllerPageProfilJS.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <title><?= htmlspecialchars($t['profile']) ?></title>
    <style>
        .bg-custom {
            background-color: #0f94b4;
        }
    </style>
</head>

<body>
<form method="POST" id="form" action="PageProfil.php">
    <section>
        <div class="container">
            <div class="card bg-custom">
                <?php $result = getUserProfile($user->getLogin()); ?>
                <div class="card-header text-white">
                    <h2 class="card-title"><?= $t['profile_info'] ?></h2>
                </div>
                <div class="card-body bg-white">
                    <p class="card-text">
                        <strong><?= $t['user'] ?> :</strong> <?= $result["username"] . " " . $result["firstname"]; ?> <br>
                        <strong><?= $t['login'] ?> :</strong> <?= $result['login'] ?><br>
                        <strong><?= $t['email'] ?> :</strong> <?= $result['email']; ?> <br>
                        <strong><?= $t['role'] ?> :</strong> <?= $user->getRole(); ?>
                    </p>
                    <button class="btn btn-primary" type="submit" name="modifierMotdePasse"><?= $t['change_password'] ?></button>
                    <button class="btn btn-primary" type="submit" name="modiferProfil"><?= $t['edit_profile'] ?></button>
                </div>
            </div>
        </div>
    </section>
</form>

<!-- JS pour les dropdown Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"
        integrity="sha384-oBqDVmMz4fnFO9gybBogGzS5DxmK/SdQyF1f6D9R8DFo/IYwK6S0CZLpF6zK3Cz/"
        crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+AMvyTG2xJgZGzBXVf5D0dz8+fMa2"
        crossorigin="anonymous"></script>
</body>
</html>

<?php
$content = ob_get_contents();
ob_end_clean();
require_once "../View/PageLayout.php";
?>
