<?php
session_start();
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <title> Connexion ! </title>
    <meta charset="UTF-8">
    <link rel="icon" href="../public/img/logo_ico.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <link rel="stylesheet" href="../public/css/style_connexion.css">
</head>

<body>
<section>
    <fieldset>
        <a href="index.php">
            <img src="../public/img/logo-couleur-bleu.png" title="SISLAB"/>
        </a>
        <form method="post" action="../Controller/ControllerConnexion.php">
            <h1 class="title">Log in to your account :</h1>
            <div class="textbox mb-3">
                <input class="input_text_login" type="text" id="login" name="login" placeholder="login"> <br>
            </div>

            <div class="textbox mb-3">
                <input class="input_text" type="password" id="password" name="password" placeholder="password">
                <br>
            </div>

            <div class="mb-3">
                <button class="submit" type="submit" id="submit" name="submit">Connexion</button>
            </div>

            <?php
            if (isset($_SESSION["erreur"])) {
                ?>
                <div class="alert alert-danger">
                    <?php echo $_SESSION["erreur"]; ?>
                </div>
                <?php
                unset($_SESSION["erreur"]);
            }
            ?>
        </form>
    </fieldset>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm"
        crossorigin="anonymous"></script>
</body>
</html>

