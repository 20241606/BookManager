<?php

class Database
{
    private string $host;
    private string $dbname;
    private string $user;
    private string $password;

    // Constructor de la clase
    public function __construct()
    {
        // Seleccionar la configuracion disponible
        if (file_exists(__DIR__ . '/database.local.php')) {
            $ruta = __DIR__ . '/database.local.php';
        } elseif (file_exists(__DIR__ . '/database.hosting.php')) {
            $ruta = __DIR__ . '/database.hosting.php';
        } else {
            exit('No se encontro la configuracion de la base de datos.');
        }

        $config = require $ruta;

        $this->host = $config['host'];
        $this->dbname = $config['dbname'];
        $this->user = $config['user'];
        $this->password = $config['password'];
    }

    // Conexion con la base de datos
    public function conectar(): PDO
    {
        try {
            $conexion = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4",
                $this->user,
                $this->password
            );

            // Manejo de errores
            $conexion->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            $conexion->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

            // Utilizar sentencias preparadas nativas
            $conexion->setAttribute(
                PDO::ATTR_EMULATE_PREPARES,
                false
            );

            return $conexion;

        } catch (PDOException $e) {
            exit('Error al conectar con la base de datos.');
        }
    }
}