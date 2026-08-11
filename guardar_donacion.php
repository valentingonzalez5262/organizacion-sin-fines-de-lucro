<?php

session_start();

include("conexion.php");

// Crear carrito si no existe
if (!isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = [];
}

// Verificar que el formulario se envió por POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recibir datos
    $nombre = trim($_POST["nombre"]);
    $correo = trim($_POST["correo"]);
    $campania = trim($_POST["campania"]);
    $monto = (float) $_POST["monto"];

    // Validar monto
    if ($monto >= 1000) {

        // ======================================
        // Buscar si el donante ya existe
        // ======================================

        $stmt = $conexion->prepare("SELECT id_donante FROM DONANTE WHERE email = ?");
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {

            $fila = $resultado->fetch_assoc();
            $id_donante = $fila["id_donante"];

        } else {

            // Registrar nuevo donante
            $stmt = $conexion->prepare("INSERT INTO DONANTE (nombre, email) VALUES (?, ?)");
            $stmt->bind_param("ss", $nombre, $correo);
            $stmt->execute();

            $id_donante = $conexion->insert_id;
        }

        // ======================================
        // Buscar el proyecto seleccionado
        // ======================================

        $stmt = $conexion->prepare("SELECT id_proyecto FROM PROYECTO WHERE nombre = ?");
        $stmt->bind_param("s", $campania);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {

            $fila = $resultado->fetch_assoc();
            $id_proyecto = $fila["id_proyecto"];

            // Fecha actual
            $fecha = date("Y-m-d");

            // Guardar donación en la base de datos
            $stmt = $conexion->prepare("
                INSERT INTO DONACION (monto, fecha, id_proyecto, id_donante)
                VALUES (?, ?, ?, ?)
            ");

            $stmt->bind_param("dsii", $monto, $fecha, $id_proyecto, $id_donante);
            $stmt->execute();
        }

        // ======================================
        // Guardar también en el carrito
        // ======================================

        $donacion = [
            "nombre" => $nombre,
            "correo" => $correo,
            "campania" => $campania,
            "monto" => $monto
        ];

        $_SESSION["carrito"][] = $donacion;

        $_SESSION["mensaje"] =
            "Gracias " . $nombre . " por apoyar la campaña " . $campania;

    } else {

        $_SESSION["mensaje"] =
            "El monto mínimo de donación es de $1.000.";

    }

}

// Cerrar conexión
$conexion->close();

// Volver al carrito
header("Location: carrito.php");
exit();

?>