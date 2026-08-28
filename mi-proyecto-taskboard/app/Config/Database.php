<?php

namespace App\Config;

use PDO;
use PDOException;

class Database
{
    
    private static string $host = "localhost";
    private static string $puerto = "3307";               // <-- En mi caso XAMPP corre en 3307 (3306 lo usa MySQL Workbench)
    private static string $baseDatos = "mi_taskboard";    
    private static string $usuario = "root";              
    private static string $password = "";                  

    public static function conectar(): PDO
    {
        try {
            $pdo = new PDO(
                "mysql:host=" . self::$host . ";port=" . self::$puerto . ";dbname=" . self::$baseDatos,
                self::$usuario,
                self::$password
            );

            
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $pdo;
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }
}