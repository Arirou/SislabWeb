<?php

//import des requêtes et des connections
include "../View/PageReinitialisation.php";
$mail = require '../Controller/ControllerMailConfig.php';

require_once("../Model/database/DatabaseUser.php");

$databaseUser = new DatabaseUser();


//Fonction d'envoie de mail
/**
 * @param $login String login du compte
 * @param $mail PHPMailer\PHPMailer\PHPMailer Un objet mail
 * @param $email String l'adresse email du destinataire
 * @return void Envoie un mail avec les instructions pour réinitialiser son mot de passe
 * @throws Exception
 */
function sendReinitialisationPasswordMail($login, $mail, $email)
{
    global $databaseUser;
    //Génère le token unique de la page de redirection
    $token = $databaseUser->tokenInit($login);

    //Création et envoie du mail
    $mail->setFrom('bncorp.auto@gmail.com');
    $mail->addAddress($email['email']);
    $mail->isHTML(true);
    $mail->Subject = 'Reinitialisation mot de passe, utilisateur : ' . $login;
    $mail->Body = "Pour reinitialiser votre mot de passe : <a href='http://iutrefca.tech/View/PageReinitialisationPassword.php?token=$token'> Cliquez ici </a>";
    try {
        $mail->send();
    } catch (Exception $exception) {
        print_r($exception->getMessage());
    }
}

//Gestion de l'envoie de mail
if (isset($_POST['login'])) { //Test de présence du login dans le champ
    $login = $_POST['login'];
    if ($databaseUser->isLoginExist($login)) { //Test d'existence du login dans notre base de donnée
        $email = $databaseUser->searchEmail($login);
        try {
            sendReinitialisationPasswordMail($_POST['login'], $mail, $email);
            $_SESSION["success"] = "Envoie du mail";
            header("Location: ../View/PageReinitialisation.php");
        } catch (Exception $exception) {
            print_r($exception->getMessage());
        }
    } else {
        $_SESSION["erreur"] = "Login inexistant";
        header("Location: ../View/PageReinitialisation.php");
    }
} else {
    $_SESSION["erreur"] = "Veuillez remplir le champ";
    header("Location: ../View/PageReinitialisation.php");
}
