<?php
require_once __DIR__ . "/DatabaseGlobal.php";
class DatabaseSecurity extends DatabaseGlobal
{
    public function __construct()
    {
        parent::__construct();
    }
    /**
     * @param $ip : User IP
     * @return mixed
     * This function is used to protect ourselves from the DDOS, she check if there is a high attempt of connection in a limited time
     */

    function securityDDOS($ip)
    {
        $sql = 'SELECT count(*) as nbTentative FROM connectionAttempt
            WHERE date > CURRENT_TIMESTAMP - INTERVAL \'1 hour\'
            AND ip = ?
    ;';
        $req = $this->getPDO()->prepare($sql);
        $req->execute(array($ip));
        $result = $req->fetch();
        return $result;
    }

    /**
     * @param $ip : User IP
     * @return mixed
     * This function recover the number of connection attempts
     */
    function nbTentative($ip)
    {
        $sql = 'SELECT COUNT(*) AS nbTentative
        FROM connectionAttempt
        WHERE CURRENT_TIMESTAMP - INTERVAL \'1 HOUR\' < date
              AND connectPass = false
              AND ip = ?';
        $req = $this->getPDO()->prepare($sql);
        $req->execute(array($ip));
        $nbTentative = $req->fetch();
        return $nbTentative;
    }

    /**
     * @param $ip : User IP
     * @param $bool : Success or fail of the connection attempt
     * @return void
     * This function add the connection attempt to the database
     */
    function addTentativeIp($ip, $bool)
    {
        $sql = 'INSERT INTO connectionAttempt (ip,date,connectPass)
          VALUES (?,CURRENT_TIMESTAMP,?);';
        $req = $this->getPDO()->prepare($sql);
        $req->bindValue(1, $ip, PDO::PARAM_STR);
        $req->bindValue(2, $bool, PDO::PARAM_BOOL);
        $req->execute();
    }

    /**
     * @param $ip : User IP
     * @return void
     * This function delete all the connection attempts of a User
     */
    function deleteTentativeIp($ip)
    {
        $sql = 'DELETE FROM connectionAttempt WHERE connectPass = false AND ip = ? ';
        $req = $this->getPDO()->prepare($sql);
        $req->execute(array($ip));
    }

    /**
     * @param $ip : User IP
     * @return void
     * This function add an expiry time if a User fails too much connection attempt
     */
    function addExpiration($ip)
    {
        $dateExpires = date("Y-m-d H:i:s", time() + 60 * 20); // expiration dans 20 minutes

        $sql = 'INSERT INTO blockIp (ip, expiration)
            VALUES (?, ?)
            ON CONFLICT (ip) DO UPDATE SET expiration = EXCLUDED.expiration;';

        $req = $this->getPDO()->prepare($sql);
        $req->execute([$ip, $dateExpires]);
    }


    /**
     * @param $ip : IP of the user
     * @return void
     * This function delete all the connection attempt of connection from the IP
     */
    function delExpiration($ip)
    {
        $sql = 'DELETE FROM blockIp WHERE ip= ?;';
        $req = $this->getPDO()->prepare($sql);
        $req->execute(array($ip));

    }


}