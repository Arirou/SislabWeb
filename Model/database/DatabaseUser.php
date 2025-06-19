<?php
require_once __DIR__ . "/DatabaseGlobal.php";

class DatabaseUser extends DatabaseGlobal
{

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * @param $login : User login
     * @return mixed
     * This function get the Email of a user using his login
     */
    function searchEmail($login)
    {
        $req = $this->getPDO()->prepare("SELECT email from Utilisateur WHERE login = ?");
        $req->execute(array($login));
        return $req->fetch();
    }

    /**
     * @param $login : User login
     * @param $password : User password
     * @return bool
     * This function will get the user using his login, and then verify if he entered the good password
     */
    function searchUserHash($login, $password)
    {
        $req = $this->getPDO()->prepare("SELECT login, pswrd from Utilisateur WHERE login = ?");
        $req->execute(array($login));
        $result = $req->fetch();

        return password_verify($password, $result['pswrd']);
    }

    /**
     * @param $login : User login
     * @param $newPassword : The new password of the user
     * @return void
     * This function use a SQL request to update the user password
     */
    function updatePassword($login, $newPassword)
    {
        $req = $this->getPDO()->prepare("UPDATE Utilisateur SET pswrd=?, token = NULL, tokenExpiresAt = NULL WHERE login=?");
        $req->execute(array($newPassword, $login));
    }

    /**
     * @param $login : User login
     * @return string
     * @throws Exception
     * This function initialize the user token
     */
    function tokenInit($login)
    {
        $token = bin2hex(random_bytes(16));
        $tokenHash = hash("sha256", $token);
        $tokenExpires = date("Y-m-d H:i:s", time() + 60 * 30);
        $sql = 'UPDATE Utilisateur 
            SET token = ?, 
                tokenExpiresAt = ? 
            WHERE login = ?
    ';
        $req = $this->getPDO()->prepare($sql);
        $req->execute(array($tokenHash, $tokenExpires, $login));
        return $tokenHash;
    }

    /**
     * @param $tokenHash : Hashed token
     * @return mixed
     * This function search all the information about a User using a token
     */
    function tokenSearch($tokenHash)
    {
        $sql = 'SELECT * FROM Utilisateur 
            WHERE token = ?
           ';
        $req = $this->getPDO()->prepare($sql);
        $req->execute(array($tokenHash));
        $result = $req->fetch();
        return $result;
    }

    /**
     * @param $login : user login
     * @return void
     * This function get the first name of a user using his login
     */
    function getFirstName($login)
    {
        try {
            $sql = 'SELECT firstName FROM utilisateur WHERE login = ?;';
            $req = $this->getPDO()->prepare($sql);
            $req->execute(array($login));
            $resultat = $req->fetch();
            echo $resultat[0];
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }

    /**
     * @param $login : User login
     * @return mixed|void
     * This function show all the required information of a user using his login
     */
    function showUserProfile($login)
    {
        try {
            $sql = 'SELECT * FROM utilisateur WHERE login = ?;';
            $req = $this->getPDO()->prepare($sql);
            $req->execute(array($login));
            $result = $req->fetch();
            return $result;
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }

    /**
     * @param $login : User login
     * @param $password
     * @return mixed
     * This function get the hashed password of the user using his login
     */
    function getUserHash($login)
    {
        $req = $this->getPDO()->prepare("SELECT login, pswrd from Utilisateur WHERE login = ?");
        $req->execute(array($login));
        $result = $req->fetch();

        return $result;
    }

    /**
     * @param $idUser String
     *  PDO
     * @return mixed
     * this function take in parameter the id of a user and a connection to the database
     * return the user
     */
    function getUserWithId($idUser)
    {
        $sql = "SELECT * FROM Utilisateur WHERE login = ?";
        $req = $this->getPDO()->prepare($sql);
        $req->execute(array($idUser));
        return $req->fetchall();
    }


    /**
     *  PDO
     * @param $role int
     * @return array|false
     * get the login for all the user with an id give
     */
    function getAllPeopleWithRole($role)
    {
        $sql = "SELECT login FROM utilisateur where idRole = ? ";
        $req = $this->getPDO()->prepare($sql);
        $req->execute($role);
        return $req->fetchall();
    }

    /**
     * @param $login String
     *  PDO
     * @return mixed
     * this function take in parameter the login of a user and a connection to the database
     * return the user
     */
    function getUserWithLogin($login)
    {
        $sql = "SELECT login FROM Utilisateur WHERE login = ?";
        $req = $this->getPDO()->prepare($sql);
        $params = array($login);
        $req->execute($params); // Pass the parameter as an array
        return $req->fetch();
    }

    /**
     * @param $login : User login
     * @return bool
     * This function verify if the login already exists in the database
     */
    function isLoginExist($login)
    {
        $req = $this->getPDO()->prepare("SELECT login FROM Utilisateur WHERE login = ?");
        $req->execute(array($login));
        $result = $req->fetch();
        return $result != null;
    }

    function getInfosLogin($login)
    {
        $req = $this->getPDO()->prepare("SELECT * FROM Utilisateur WHERE login=?");
        $req->execute(array($login));
        $result = $req->fetch();
        return $result;
    }

    function getRole($login)
    {
        $reqObtenirIdRole = $this->getPDO()->prepare("SELECT idRole FROM Utilisateur WHERE login=?");
        $reqObtenirIdRole->execute(array($login));
        $idRole = $reqObtenirIdRole->fetchColumn();

        $reqObtenirNomRole = $this->getPDO()->prepare("SELECT nameRole FROM Role WHERE idRole=?");
        $reqObtenirNomRole->execute(array((int)$idRole));
        $result = $reqObtenirNomRole->fetchColumn();

        return $result;
    }

    function verfication($mail, $login)
    {
        //on vérifie que la personne existe bien dans l'adresse

        $request0 = "Select email,login from utilisateur where email = ? OR login = ?";

        $res = $this->getPDO()->prepare($request0);
        $res->execute(array($mail, $login));
        if ($res->rowCount() == 0) {
            return false;
        } else {
            return true;
        }
    }

    function modifLastName($login, $lastName)
    {
        $pdo = $this->getPDO();
        $req = $pdo->prepare("UPDATE utilisateur SET username = :lastName WHERE login = :login");
        $req->bindParam(':lastName', $lastName, PDO::PARAM_STR);
        $req->bindParam(':login', $login, PDO::PARAM_STR);
        $req->execute();
    }

    function modifFirstName($login, $firstName)
    {
        $pdo = $this->getPDO();
        $req = $pdo->prepare("UPDATE utilisateur SET firstname = :firstName WHERE login = :login");
        $req->bindParam(':firstName', $firstName, PDO::PARAM_STR);
        $req->bindParam(':login', $login, PDO::PARAM_STR);
        $req->execute();
    }


    /**
     * @param $id int
     * @return mixed
     * return the candidate pass in parameter if it's in active search
     */
    function isInActiveSearch($id)
    {
        $sql = "Select isInActiveSearch from candidate where idCandidate=?";
        $req = $this->getPDO()->prepare($sql);
        $req->execute(array($id));
        return $req->fetch();
    }

    /**
     * @param $id int
     * @param $cvPath String
     * @return true
     * Change the path that represent his cv in the database by a new path pass in parameter
     */
    function updateCVCandidate($id, $cvPath)
    {
        $sql = "UPDATE Candidate SET cv = ? WHERE idCandidate = ?";
        $stmt = $this->getPDO()->prepare($sql);
        $stmt->execute(array($cvPath, $id));
        return true;
    }

    function adduserbdd($pswrd, $lastname, $firstname, $email, $login, $role)
    {
        $requete = "Insert into utilisateur VALUES (?,?,?,?,?,?,null,null)";
        $newpswrd = password_hash($pswrd, PASSWORD_DEFAULT);
        $res = $this->getPDO()->prepare($requete);
        try {
            $res->execute(array($login, $lastname, $firstname, $role, $email, $newpswrd));
        } catch (PDOException $e) {
            echo "Erreur de requête SQL : " . $e->getMessage();
        }
    }

    function isLoginandEmailExist($login, $email)
    {
        $req = $this->getPDO()->prepare("SELECT login FROM Utilisateur WHERE login = ? or email = ?");
        $req->execute(array($login, $email));
        $result = $req->fetch();
        return $result != null;
    }


    function modifLoginDashboard($oldLogin, $newLogin)
    {
        $req = $this->getPDO()->prepare("UPDATE userdashboard SET login = ? WHERE login = ?");
        $req->execute(array($newLogin, $oldLogin));
    }

    function deleteUserByLogin($login)
    {
        $req = $this->getPDO()->prepare("DELETE FROM utilisateur WHERE login = ?");
        $req->execute(array($login));
    }

    function modifEmail($login, $mail)
    {
        $pdo = $this->getPDO();
        $req = $pdo->prepare("UPDATE Utilisateur SET email = :mail WHERE login = :login");
        $req->bindParam(':mail', $mail, PDO::PARAM_STR);
        $req->bindParam(':login', $login, PDO::PARAM_STR);
        $req->execute();
    }


    /**
     * @param $login String
     * @param $formations Array
     * @return void
     * This function insert all the formations with the correct login
     */
    function addrolesbdd($login, $formations)
    {
        $requete = "Insert into formationsutilisateurs (loginutilisateur, nameFormation) values (?,?)";
        $res = $this->getPDO()->prepare($requete);
        try {
            for ($x = 0; $x < count($formations); $x++) {
                $res->execute(array($login, $formations[$x]));
            }
        } catch (Exception $e) {
            echo '<script>
            alert("Veuillez vous reconnecter");
            window.location.href = "../Controller/logout.php";
            </script>';
        }
    }

    function modifLogin($oldLogin, $newLogin)
    {
        $req = $this->getPDO()->prepare("UPDATE formationsutilisateurs SET loginutilisateur = ? WHERE loginutilisateur = ?");
        $req->execute(array($newLogin, $oldLogin));
    }

    function getIdRoleByName($nameRole)
    {
        $sql = "SELECT idRole FROM role WHERE nameRole = ?";
        $req = $this->getPDO()->prepare($sql);
        $req->execute(array($nameRole));
        return $req->fetchColumn();
    }

    /**
     *  PDO
     * @return array|false
     * Return all the idRole that are in the database
     */
    function getAllRole()
    {
        $sql = "SELECT * FROM role ";
        $req = $this->getPDO()->prepare($sql);
        $req->execute();
        return $req->fetchall();
    }

    function getallusers()
    {
        $sql = "SELECT login FROM utilisateur WHERE idrole < 4";
        $req = $this->getPDO()->prepare($sql);
        $req->execute();
        return $req->fetchAll();
    }
}
