<?php

require_once __DIR__ . "/DatabaseGlobal.php";

class DatabaseAlert extends DatabaseGlobal
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * @param string $login The login of a user
     * @return array|Exception|false|PDOException
     * This function set all the alert for a user that needs a reminder to 'seen', meaning he saw them and don't need any more reminder.
     */
    function selectPastAlert(string $login)
    {
        try {
            $sql = 'SELECT note,remindAt,idAlert FROM Alert JOIN ALERTUTILISATEUR USING (IDALERT) WHERE login = ? AND remindAT<CURRENT_TIMESTAMP';
            $req = $this->getPDO()->prepare($sql);
            $req->execute(array($login));
        } catch (PDOException $e) {
            return $e;
        }
        foreach ($req as $row) {
            $this->setAlertSeen($row[2], $login);
        }
    }


    function setAlertSeen(int $idAlert, string $login)
    {
        try {
            $sql = "UPDATE alertUtilisateur set seen=true WHERE idalert = ? and login = ?";
            $req = $this->getPDO()->prepare($sql);
            $req->execute(array($idAlert, $login));
        } catch (PDOException $e) {
            return $e;
        }
        return $req->fetchAll();
    }

    /**
     * @param string $login The login of a user
     * @param boolean $future A boolean, on which depends if all user's alert are shown or only the outdated ones
     * @return array|Exception|false|PDOException
     * This function put in an array all the alert for a user (depending on the future param)
     */
    function selectAlert(string $login, bool $future)
    {
        try {
            $sql = "SELECT IDAlert,note,remindAt FROM alert join AlertUTILISATEUR USING (IDALERT) WHERE login = ? ";
            if (!$future) {
                $sql = $sql . "AND remindAt<=Current_DATE ";
            }
            $sql = $sql . "ORDER BY RemindAt DESC";
            $req = $this->getPDO()->prepare($sql);
            $req->execute(array($login));
            $res = $req->fetchAll();
        } catch (PDOException $e) {
            return $e;
        }

        return $res;
    }

    /**
     * @param string $login The login of a user
     * @return bool|Exception|PDOException
     * This function returns true if the user has at least one alert that needs reminder
     */
    function hasPastAlert(string $login)
    {
        $req = $this->getPDO()->prepare("SELECT COUNT(alert.idalert) FROM alert JOIN ALERTUTILISATEUR ON alert.idalert = ALERTUTILISATEUR.idalert WHERE login = ? AND remindAT<=CURRENT_DATE and seen= false");
        try {
            $req->execute(array($login));
            return $req->fetchAll();
        } catch (PDOException $e) {
            return $e;
        }
    }

    /**
     * @param string $login The login of a user
     * @param string $remindAt A date
     * @param string $note A string
     * @return Exception|PDOException|void
     * This function add an alert to the given user, or to all users
     */
    function addAlert(string $login, string $remindAt, string $note)
    {
        try {

            $date = date('Y-m-d', strtotime($remindAt));
            $request = "Insert into alert (remindAt,note) VALUES (?,?);";
            $result = $this->getPDO()->prepare($request);
            $result->execute(array($date, $note));
            $id = $this->getPDO()->lastInsertId();

            if ($login == "global") {

                $request2 = "SELECT LOGIN from UTILISATEUR;";
                $result2 = $this->getPDO()->prepare($request2);
                $result2->execute();
                foreach ($result2 as $row) {
                    $request3 = "INSERT INTO ALERTUTILISATEUR VALUES (?,?,false);";
                    $result3 = $this->getPDO()->prepare($request3);
                    $result3->execute(array($id, $row[0]));
                }
            } else {
                $request4 = "INSERT INTO ALERTUTILISATEUR VALUES (?,?,false);";
                $result4 = $this->getPDO()->prepare($request4);
                $result4->execute(array($id, $login));
            }
        } catch (PDOException $e) {
            return $e;
        }
    }

    /**
     * @param int $id The id of an alert
     * @param string $login The login of a user
     * @return Exception|PDOException|void
     * This function delete an alert for a user, then search if this alert is still link with other users, if not it delete it globally
     */
    function deleteAlert(int $id, string $login)
    {
        try {
            $request = "DELETE from AlertUtilisateur WHERE idalert = ? and login = ?;";
            $result = $this->getPDO()->prepare($request);
            $result->execute(array($id, $login));

            $request2 = "SELECT idalert from Alert LEFT JOIN AlertUtilisateur using (idalert) group by idalert HAVING count(login)=0;";
            $result2 = $this->getPDO()->prepare($request2);
            $result2->execute();

            foreach ($result2 as $row) {
                $request3 = "DELETE from Alert where idalert = ?;";
                $result3 = $this->getPDO()->prepare($request3);
                $result3->execute(array($row[0]));
            }
        } catch (PDOException $e) {
            return $e;
        }
    }


}