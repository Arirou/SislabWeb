<?php
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mot de passe oublié</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <link rel="stylesheet" href="../public/css/style_connexion.css">
</head>

<body>
<section class="login">
    <fieldset>
        <header>
            <h1 class="title">Mot de passe oubliée</h1>
        </header>
        <form method="post" action="../Controller/ControllerSendEmail.php">
            <input type="text" placeholder="Entrez login" name="login" id="login">
            <br><br>
            <button type="submit" class="btn btn-primary">Send</button>
            <br>
            <?php
            $titre = "Réinitialisation password";
            session_start();
            echo "<br>";
            if (isset($_SESSION["erreur"])) {
                ?>
                <div class="alert alert-danger">
                    <?php echo $_SESSION["erreur"]; ?>
                </div>
                <?php
                unset($_SESSION["erreur"]);
            }
            if (isset($_SESSION["success"])) { ?>
                <div class="alert alert-success">
                    <?php ec
                    ho $_SESSION["success"] ?>
                </div>
                <?php
                unset($_SESSION["success"]);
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

<?php
$content = ob_get_contents();
ob_end_clean();

require_once "../View/PageLayout.php";
?>
