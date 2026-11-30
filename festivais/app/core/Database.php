<?php
/** Ligação PDO única (criada no primeiro uso). */
class Database
{
    private static $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            self::$pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                // mesma collation das tabelas (evita o erro 1267)
                PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci',
            ]);
            // NOW() da base de dados no mesmo fuso horário do PHP
            $desvio = (new DateTime('now', new DateTimeZone(APP_TIMEZONE)))->format('P');
            self::$pdo->exec("SET time_zone = '$desvio'");
        }
        return self::$pdo;
    }
}
