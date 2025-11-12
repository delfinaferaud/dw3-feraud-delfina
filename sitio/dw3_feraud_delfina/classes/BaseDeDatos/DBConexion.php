<?php
namespace App\BaseDeDatos;

use PDO;

class DBConexion
{
    public const DB_HOST = '127.0.0.1';
    public const DB_PORT = '3306';
    public const DB_USER = 'root';
    public const DB_PASS = '';
    public const DB_SCHEMA = 'dw3_feraud_delfina';

    private static ?PDO $db = null;

    static public function getConexion(): PDO
    {        
        if(self::$db === null){            
            $dsn = "mysql:host=" . self::DB_HOST . ":" . self::DB_PORT . "; dbname=" . self::DB_SCHEMA . "; charset=utf8mb4";

            try {
                self::$db = new PDO($dsn, self::DB_USER, self::DB_PASS);
            } catch (\Throwable $th) {
                throw new \RuntimeException("Error al conectar con la base de datos: " . $th->getMessage());
            }

        }
        return self::$db;
    }
}