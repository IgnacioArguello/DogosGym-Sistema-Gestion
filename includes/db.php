<?php
/**
 * Conexión a la base de datos dogos_gym
 * Usamos mysqli con conexión orientada a objetos.
 */

$DB_HOST = "localhost";
$DB_USER = "root";      // usuario por defecto de XAMPP
$DB_PASS = "";          // contraseña por defecto de XAMPP (vacía)
$DB_NAME = "dogos_gym";

$conexion = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($conexion->connect_error) {
    die("Error de conexión a la base de datos: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");
