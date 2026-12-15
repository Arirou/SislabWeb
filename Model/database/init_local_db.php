<?php
/**
 * Idempotent database schema and demo data initializer for SislabWeb.
 */
require_once __DIR__ . '/DatabaseGlobal.php';

try {
    $pdo = DatabaseGlobal::generatePDO();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $ddl = <<<'SQL'
CREATE TABLE IF NOT EXISTS role (
    idrole SERIAL PRIMARY KEY,
    namerole VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS utilisateur (
    login VARCHAR(100) PRIMARY KEY,
    username VARCHAR(100),
    firstname VARCHAR(100),
    idrole INT REFERENCES role(idrole),
    email VARCHAR(255) UNIQUE,
    pswrd VARCHAR(255) NOT NULL,
    token VARCHAR(255),
    tokenexpiresat TIMESTAMP
);

CREATE TABLE IF NOT EXISTS alert (
    idalert SERIAL PRIMARY KEY,
    remindat TIMESTAMP NOT NULL,
    note TEXT
);

CREATE TABLE IF NOT EXISTS alertutilisateur (
    idalert INT REFERENCES alert(idalert) ON DELETE CASCADE,
    login VARCHAR(100) REFERENCES utilisateur(login) ON DELETE CASCADE,
    seen BOOLEAN DEFAULT FALSE,
    PRIMARY KEY (idalert, login)
);

CREATE TABLE IF NOT EXISTS connectionattempt (
    id SERIAL PRIMARY KEY,
    ip VARCHAR(64) NOT NULL,
    date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    connectpass BOOLEAN NOT NULL
);

CREATE TABLE IF NOT EXISTS blockip (
    ip VARCHAR(64) PRIMARY KEY,
    expiration TIMESTAMP NOT NULL
);

CREATE TABLE IF NOT EXISTS formationsutilisateurs (
    loginutilisateur VARCHAR(100),
    nameformation VARCHAR(100)
);

CREATE TABLE IF NOT EXISTS userdashboard (
    login VARCHAR(100)
);
SQL;
    $pdo->exec($ddl);

    $pdo->exec("INSERT INTO role (idrole, namerole) VALUES (1, 'Admin'), (2, 'Technicien'), (3, 'Utilisateur') ON CONFLICT (idrole) DO NOTHING");
    $pdo->exec("SELECT setval(pg_get_serial_sequence('role', 'idrole'), COALESCE((SELECT MAX(idrole) FROM role), 1), true)");

    $hash = password_hash('password', PASSWORD_DEFAULT);
    $stmtUser = $pdo->prepare(
        "INSERT INTO utilisateur (login, username, firstname, idrole, email, pswrd)
         VALUES ('admin', 'Sislab', 'Admin', 1, 'admin@sislab.local', :pswrd)
         ON CONFLICT (login) DO NOTHING"
    );
    $stmtUser->execute([':pswrd' => $hash]);

    $pdo->exec("INSERT INTO alert (idalert, remindat, note) VALUES (1, CURRENT_TIMESTAMP - INTERVAL '1 hour', 'Bienvenue sur SislabWeb (alerte de demonstration)') ON CONFLICT (idalert) DO NOTHING");
    $pdo->exec("SELECT setval(pg_get_serial_sequence('alert', 'idalert'), COALESCE((SELECT MAX(idalert) FROM alert), 1), true)");
    $pdo->exec("INSERT INTO alertutilisateur (idalert, login, seen) VALUES (1, 'admin', FALSE) ON CONFLICT (idalert, login) DO NOTHING");

    echo "[DB] Schema and demo user ready.\n";
    exit(0);
} catch (Throwable $e) {
    fwrite(STDERR, "[DB ERROR] " . $e->getMessage() . "\n");
    exit(1);
}
