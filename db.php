<?php

$host = "sql210.infinityfree.com";
$usuario = "if0_43666908";
$password = "jjreg099";
$basedatos = "if0_43666908_bullying";

try {

    $conexion = new PDO(
        "mysql:host=$host;dbname=$basedatos;port=3306;charset=utf8mb4",
        $usuario,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_STRINGIFY_FETCHES => false
        ]
    );

} catch (PDOException $e) {

    error_log("Error de conexión MySQL: " . $e->getMessage());

    http_response_code(500);
    exit("No se pudo conectar con el sistema. Intenta más tarde.");

}
