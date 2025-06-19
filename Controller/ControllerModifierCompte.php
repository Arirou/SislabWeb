<?php

session_start();



require_once('../Model/database/DatabaseUser.php');
include "../Model/ClassUtilisateur.php";
$user = unserialize($_SESSION['user']);

$databaseUser = new DatabaseUser();



if (!isset($_SESSION['user'])) {
    echo '<script>
        alert("Veuillez vous connecter");
        window.location.href = "../View/PageConnexion.php";
        </script>';
}

function showProfileInfos($login)
{
    global $databaseUser;
    $result = $databaseUser->getInfosLogin($login);
    $role = $databaseUser->getRole($login);
    echo '<div >
                  <h2 class="title"> Utilisateur : ' . $result["username"] . " " . $result["firstname"] . ' </h2>                       
                  <p class="customPolice">  Login : ' . $result['login'] . "
                  <br> " . 'Email : ' . $result['email'] . " 
                  <br> " . 'Mot de passe : ******' . " 
                  <br> " . 'Role : ' . $role . '</p> ' . "   
               </div>";
}

if(isset($_POST['submit'])){
    if (isset($_POST['lastname']) || isset($_POST['firstname']) || isset($_POST['login']) || isset($_POST['mail'])) {
        $validite = true;
        if (isset($_POST['lastname']) && $_POST['lastname'] != '') {
            if (!preg_match('/[^A-Za-z0-9"\'\,\;]/', $_POST['lastname']) && !preg_match("/[0-9]/", $_POST['lastname'])) {
                $databaseUser->modifLastName($user->getLogin(), $_POST['lastname']);
                $user->setLastName($_POST['lastname']);
            } else {
                $validite = false;
                echo '<script>
                    alert("Erreur dans le prenom : caracteres invalides");
                    window.location.href = "../View/PageModifierCompte.php";
                    </script>';
            }

        }
        if (isset($_POST['firstname']) && $_POST['firstname'] != '') {
            if (!preg_match('/[^A-Za-z0-9"\'\,\;]/', $_POST['firstname']) && !preg_match("/[0-9]/", $_POST['firstname'])) {
                $databaseUser->modifFirstName($user->getLogin(), $_POST['firstname']);
                $user->setFirstName($_POST['firstname']);
            } else {
                $validite = false;
                echo '<script>
                        alert("Erreur dans le nom : caracteres invalides");
                        window.location.href = "../View/PageModifierCompte.php";
                        </script>';
            }
        }
        if (isset($_POST['mail'])) {
            if (filter_var($_POST['mail'], FILTER_VALIDATE_EMAIL)) {
                $databaseUser->modifEmail($user->getLogin(), $_POST['mail']);
                $user->setEmail($_POST['mail']);
            }
        }
        if (isset($_POST['login']) &&$_POST['login'] != "") {
            $user->createUser($user->getPassword(), $user->getLastName(), $user->getFirstName(), $user->getEmail(), $_POST['login'], $databaseUser->getIdRoleByName($user->getRole()), $user->getLesFormations());
            $databaseUser->modifLogin($user->getLogin(), $_POST['login']);
            $databaseUser->modifLoginDashboard($user->getLogin(), $_POST['login']);
            $databaseUser->deleteUserByLogin($user->getLogin());
            $user->setLogin($_POST['login']);

            echo '<script>
                alert("Veuillez vous reconnecter");
                window.location.href = "../Controller/logout.php";
                </script>';

        }
        if ($validite) {
            echo '<script>
            alert("Modifications effectuées");
            window.location.href = "../View/PageProfil.php"; // Changed from PageModifierCompte.php to PageProfil.php
          </script>';
        }

    }else{
        echo '<script>
        alert("Aucune modification");
        window.location.href = "../View/PageModifierCompte.php";
        </script>';
    }
}