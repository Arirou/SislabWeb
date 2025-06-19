<?php

abstract class DatabaseGlobal
{
    private static ?PDO $pdo = null;

    /**
     * @throws Exception
     */
    public function __construct()
    {
        if (self::$pdo == null) {
            self::$pdo = self::generatePDO();
        }
    }

    public static function generatePDO(): PDO
    {
        return new PDO("pgsql:host=172.16.10.18;port=5432;dbname=sislab_iot","sislab", "Sislab@2025");
    }

    public function getPDO(): PDO
    {
        return self::$pdo;
    }
}