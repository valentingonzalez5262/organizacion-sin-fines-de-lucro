<?php

// ======================================
// Conexión a la Base de Datos
// Base de datos: ORGANIZACION
// ======================================

$servidor = "localhost";
$usuario = "root";
$password = "";
$basedatos = "ORGANIZACION";

// Crear conexión
$conexion = new mysqli($servidor, $usuario, $password, $basedatos);

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Configurar caracteres UTF-8
$conexion->set_charset("utf8");

?>