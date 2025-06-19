<?php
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
    <title><?= htmlspecialchars($t['reset_password_title']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <link rel="stylesheet" href="../public/css/style_connexion.css">
</head>
<body>

<section class="login">
    <fieldset>
        <a href="PageAccueil.php">
            <img src="../public/img/logo-couleur-bleu.png" title="SISLAB"/>
        </a>
        <h1 class="title"><?= htmlspecialchars($t['reset_password_title']) ?> :</h1>
        <form method="post" action="../Controller/ControllerModificationMotDePasse.php">
            <div class="textbox">
                <input class="input_text" type="password" id="password" name="password" placeholder="<?= htmlspecialchars($t['password']) ?>">
            </div>
            <div class="textbox">
                <input class="input_text" type="password" id="passwordConfirm" name="passwordConfirm" placeholder="<?= htmlspecialchars($t['confirm_password']) ?>">
            </div>
            <br>
            <div class="boutonReset">
                <button class="submit" type="submit" id="submit" name="resetPswd">
                    <?= htmlspecialchars($t['reset_password_button']) ?>
                </button>
            </div>

            <?php if (isset($_SESSION["erreur"])): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($_SESSION["erreur"]) ?>
                </div>
                <?php unset($_SESSION["erreur"]); ?>
            <?php endif; ?>
        </form>
    </fieldset>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm"
        crossorigin="anonymous"></script>
</body>
</html>
