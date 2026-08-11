<?php

session_start();

include("conexion.php");

// Crear carrito si no existe
if (!isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = [];
}

// Verificar que el formulario se envió por POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recibir y limpiar datos
    $nombre = trim($_POST["nombre"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $campania = trim($_POST["campania"] ?? "");
    $monto = $_POST["monto"] ?? "";

    // ======================================
    // Validar nombre
    // ======================================

    if ($nombre === "") {

        $_SESSION["mensaje"] = "Debe ingresar su nombre.";
        header("Location: donacion.php");
        exit();
    }

    // ======================================
    // Validar correo electrónico
    // ======================================

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {

        $_SESSION["mensaje"] = "Debe ingresar un correo electrónico válido.";
        header("Location: donacion.php");
        exit();
    }

    // ======================================
    // Validar monto
    // ======================================

    if (!is_numeric($monto) || $monto < 1000) {

        $_SESSION["mensaje"] =
            "El monto mínimo de donación es de $1.000.";

        header("Location: donacion.php");
        exit();
    }

    $monto = (float) $monto;

    // ======================================
    // Validar campaña
    // ======================================

    if ($campania === "") {

        $_SESSION["mensaje"] =
            "Debe seleccionar una campaña.";

        header("Location: donacion.php");
        exit();
    }

    // ======================================
    // Buscar si el donante ya existe
    // ======================================

    $stmt = $conexion->prepare(
        "SELECT id_donante FROM DONANTE WHERE email = ?"
    );

    $stmt->bind_param("s", $correo);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {

        $fila = $resultado->fetch_assoc();
        $id_donante = $fila["id_donante"];

    } else {

        // Registrar nuevo donante
        $stmt = $conexion->prepare(
            "INSERT INTO DONANTE (nombre, email) VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $nombre, $correo);
        $stmt->execute();

        $id_donante = $conexion->insert_id;
    }

    // ======================================
    // Buscar el proyecto seleccionado
    // ======================================

    $stmt = $conexion->prepare(
        "SELECT id_proyecto FROM PROYECTO WHERE nombre = ?"
    );

    $stmt->bind_param("s", $campania);
    $stmt->execute();

    $resultado = $stmt->get_result();

    // Verificar que la campaña exista
    if ($resultado->num_rows == 0) {

        $_SESSION["mensaje"] =
            "La campaña seleccionada no existe.";

        header("Location: donacion.php");
        exit();
    }

    $fila = $resultado->fetch_assoc();
    $id_proyecto = $fila["id_proyecto"];

    // ======================================
    // Guardar donación en la base de datos
    // ======================================

    $fecha = date("Y-m-d");

    $stmt = $conexion->prepare("
        INSERT INTO DONACION
        (monto, fecha, id_proyecto, id_donante)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "dsii",
        $monto,
        $fecha,
        $id_proyecto,
        $id_donante
    );

    $stmt->execute();

    // ======================================
    // Guardar donación en el carrito
    // ======================================

    $donacion = [
        "nombre" => $nombre,
        "correo" => $correo,
        "campania" => $campania,
        "monto" => $monto
    ];

    $_SESSION["carrito"][] = $donacion;

    // Mensaje de confirmación
    $_SESSION["mensaje"] =
        "Gracias " . $nombre .
        " por apoyar la campaña " . $campania;
}

// Cerrar conexión
$conexion->close();

// Volver al carrito
header("Location: carrito.php");
exit();

?>