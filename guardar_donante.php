<?php

include("conexion.php");

// Verificar que el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recibir datos
    $nombre = trim($_POST["nombre"]);
    $email = trim($_POST["email"]);
    $direccion = trim($_POST["direccion"]);
    $telefono = trim($_POST["telefono"]);

    // Validar que no estén vacíos
    if ($nombre != "" && $email != "" && $direccion != "" && $telefono != "") {

        // Verificar si el correo ya existe
        $stmt = $conexion->prepare("SELECT id_donante FROM DONANTE WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {

            echo "<h2>El donante ya está registrado.</h2>";

        } else {

            // Insertar nuevo donante
            $stmt = $conexion->prepare("
                INSERT INTO DONANTE
                (nombre, email, direccion, telefono)
                VALUES (?, ?, ?, ?)
            ");

            $stmt->bind_param(
                "ssss",
                $nombre,
                $email,
                $direccion,
                $telefono
            );

            if ($stmt->execute()) {

                echo "<h2>Donante registrado correctamente.</h2>";

            } else {

                echo "<h2>Error al registrar el donante.</h2>";

            }

        }

        $stmt->close();

    } else {

        echo "<h2>Debe completar todos los campos.</h2>";

    }

}

$conexion->close();

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Registro de Donante</title>

<link rel="stylesheet" href="estilo.css">

</head>

<body>

<br>

<a href="registro_donante.php">

<button>Registrar otro donante</button>

</a>

<a href="index.php">

<button>Volver al inicio</button>

</a>

</body>

</html>