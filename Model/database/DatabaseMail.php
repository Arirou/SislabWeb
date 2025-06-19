<?php

class DatabaseMail extends DatabaseGlobal
{
    public function __construct()
    {
        parent::__construct();
    }

    function exist($mail, $login)
    {

        $existence = verfication($mail, $login);
        //$existence = verfication($_POST['email'],$_POST['login']);
        return $existence;
    }
}