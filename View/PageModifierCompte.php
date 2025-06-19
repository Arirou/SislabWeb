<?php
require_once '../Controller/ControllerModifierCompte.php';
require_once '../Model/ClassUtilisateur.php';

session_start();
$user = unserialize($_SESSION['user']);

// Langue et traductions
$lang = $_SESSION['lang'] ?? 'french';
$translations = include '../Controller/translations.php';
$t = $translations[$lang];
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <link rel="stylesheet" href="../public/css/ModifierCompte.css">
    <link rel="stylesheet" href="../public/css/style_compte.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <title><?= htmlspecialchars($t['modify_password_title']) ?></title>
</head>
<body>

<br>
<fieldset class="custom-fieldset">
    <div class="text-center">
        <a href="PageAccueil.php">
            <img src="../public/img/logo-couleur-bleu.png" class="img-fluid" alt="Logo SISLAB" title="SISLAB"/>
        </a>
        <?php showProfileInfos($user->getLogin()) ?>
    </div>
</fieldset>

<br>
<fieldset class="custom-fieldset">
    <div class="rounded-box2">
        <div class="text-center">
            <p class="title"><?= $t['modify_password_instruction'] ?></p>
            <form action="../Controller/ControllerModifierCompte.php" method="post">
                <input type="text" id="lastname" name="lastname" class="form-control form-control-sm custom-input"
                       placeholder="<?= $t['first_name'] ?>">
                <br>
                <input type="text" id="firstname" name="firstname" class="form-control form-control-sm custom-input"
                       placeholder="<?= $t['last_name'] ?>">
                <br>
                <input type="text" id="login" name="login" class="form-control form-control-sm custom-input"
                       placeholder="<?= $t['login'] ?>">
                <br>
                <input type="email" id="mail" name="mail" class="form-control form-control-sm custom-input"
                       placeholder="<?= $t['email'] ?>">
                <br>
                <button class="btn btn-primary" type="submit" name="submit" id="submit">
                    <?= $t['submit_changes'] ?>
                </button>
            </form>
        </div>
    </div>
</fieldset>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm"
        crossorigin="anonymous"></script>

</body>
</html>
