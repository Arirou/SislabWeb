<?php
ob_start();
$titre = "Création d'un utilisateur";
session_start();
include '../Controller/ControllerCreation.php';

$result = getAllFormation();

$user = unserialize($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">

    <link rel="stylesheet" href="../public/css/style_alerte.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

    <title>Page création utilisateur</title>


</head>

<body>



<div class="rounded-box">
    <section name="formInscription" class="mt-5">
        <div class="container">
            <form id="form_creation">

                <!-- création du formulaire-->
                <div name="divNom">

                    <!-- partie nom de l'inscription -->
                    <label for="lastName">Nom</label>
                    <input type="text" name="lastName" placeholder="Doe" id="lastName"
                           value="<?php echo isset($_SESSION['lastName']) ? $_SESSION['lastName'] : ''; ?>" required>
                    <div class="invalid-feedback">Veuillez saisir un nom.</div>
                </div>
                <br>

                <!-- partie prénom de l'inscription-->
                <div name="divPrenom" id="divPrenom">
                    <label for="firstName">Prenom</label>
                    <input type="text" name="firstName" placeholder="John" id="firstName"
                           value="<?php echo isset($_SESSION['firstName']) ? $_SESSION['firstName'] : ''; ?>" required>
                    <div class="invalid-feedback">Veuillez saisir un prénom.</div>
                </div>
                <br>

                <!--partie e mail de l'inscription-->
                <div name="divEmail">
                    <label for="email">Mail</label>
                    <input type="email" name="email" placeholder="JohnDoe@gmail.com" id="email"
                           value="<?php echo isset($_SESSION['email']) ? $_SESSION['email'] : ''; ?>" required>
                    <div class="invalid-feedback">Veuillez saisir une adresse e-mail valide.</div>
                </div>
                <br>

                <!--partie identifiant de l'inscription-->
                <div name="divLogin">
                    <label for="login">Login</label>
                    <input type="text" name="login" placeholder="JohnDoe2430" id="login"
                           value="<?php echo isset($_SESSION['login']) ? $_SESSION['login'] : ''; ?>" required>
                    <div class="invalid-feedback">Veuillez saisir un login.</div>
                </div>
                <br>


                <!--partie role de l'inscription-->
                <div name="divRole">
                    <label for="role">Rôle</label>
                    <select id="idRole" name="selectRole" size="1" required>
                        <option value="">Sélectionnez un rôle</option>
                        <option id="idSecretaire" value=2>Secrétaire</option>
                        <option id="idChefDepartement" value=4>Chef de département</option>
                        <option id="idChargeDev" value=3>Chargé de développement</option>
                        <option id="admin" value=1>admin</option>
                    </select>
                    <div class="invalid-feedback">Veuillez sélectionner un rôle.</div>
                </div>
                <br>


                <!--partie mot de passe de l'inscription-->
                <div name="divPassword">
                    <label for="password">Mot de passe</label>
                    <input type="password" name="pswd" placeholder="MOTDEPASSE1234#" id="pswd" oninput="checkPasswordStrength()" required>
                    <div class="invalid-feedback">Veuillez saisir un mot de passe conforme.</div>
                </div>
                <br>

                <!--partie confirmation de mot de passe de l'inscription-->
                <div name="divConfirmation">
                    <label for="confirmation">Confirmation mot de passe</label>
                    <input type="password" name="confirmation" id="confirmation" placeholder="MOTDEPASSE1234#" required>
                    <div class="invalid-feedback">Veuillez confirmer votre mot de passe.</div>
                </div>
                <br>

                <div class="text-center">
                    <button class="btn btn-outline-primary" id="inscription" name="buttonInscription" onclick="verifalert()"  type="button">Inscription</button>
                </div>



            <!--btn outline primary correspond à un bouton normal modifié par boostrap -->

                <?php

                //affichage du message en sortie selon les critères rentrés par l'utilisateur
                if (isset($_SESSION['message'])) {
                $message = $_SESSION['message'];
                if ($message === "Enregistré avec succès") {
                // si le message correspond à "Enregistré avec succès" alors on crée  une alert success qui génère une boite de couleur verte
                ?>

                <div class="alert alert-success" name="messageSuccesInscription">
                    <?php
                    } else {
                    //dans le cas ou le message est une erreur alors on crée une alert danger sui génère une boite de couleur rouge
                    ?>

                    <div class="alert alert-danger" name="messageErreurInscription">
                        <?php
                        }
                        if ($_SESSION['message'] != null) {
                            echo $_SESSION['message'];
                        }
                        unset($_SESSION["message"]);
                        ?>
                    </div>
                    <?php
                    }
                    ?>
                </div>
            </form>
        </div>
    </section>
    <script src="../public/js/jsCreationUser.js"></script>
    <script src="../public/js/jsCreation.js"></script>
    <!-- script de liaison a bootstrap-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm"
            crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/zxcvbn/4.2.0/zxcvbn.js"></script>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
</div>
</body>

</html>

<?php
$content = ob_get_contents();
ob_end_clean();

require_once "../View/PageLayout.php";

?>