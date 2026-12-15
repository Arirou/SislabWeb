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
        $host = getenv('SISLAB_DB_HOST') ?: '127.0.0.1';
        $port = getenv('SISLAB_DB_PORT') ?: '5432';
        $dbname = getenv('SISLAB_DB_NAME') ?: 'sislab_iot';
        $user = getenv('SISLAB_DB_USER') ?: 'sislab';
        $pass = getenv('SISLAB_DB_PASS') ?: 'Sislab@2025';
        return new PDO("pgsql:host={$host};port={$port};dbname={$dbname}", $user, $pass);
    }

    public function getPDO(): PDO
    {
        return self::$pdo;
    }
}