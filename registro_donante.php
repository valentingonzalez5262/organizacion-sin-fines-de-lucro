<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Registrar Donante</title>

    <link rel="stylesheet" href="estilo.css">

    <script>

        function validarDonante() {

            let nombre = document.getElementById("nombre").value.trim();
            let email = document.getElementById("email").value.trim();
            let direccion = document.getElementById("direccion").value.trim();
            let telefono = document.getElementById("telefono").value.trim();

            if (nombre == "") {
                alert("Ingrese el nombre del donante");
                return false;
            }

            if (email == "") {
                alert("Ingrese el correo electrónico");
                return false;
            }

            let expresion = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!expresion.test(email)) {
                alert("Ingrese un correo válido");
                return false;
            }

            if (direccion == "") {
                alert("Ingrese la dirección");
                return false;
            }

            if (telefono == "") {
                alert("Ingrese el teléfono");
                return false;
            }

            return true;
        }

    </script>

</head>

<body>

<header>

    <h1>Registrar Donante</h1>

</header>

<section>

<form action="guardar_donante.php" method="POST" onsubmit="return validarDonante();">

    <label>Nombre</label>

    <input
        type="text"
        id="nombre"
        name="nombre"
        maxlength="100"
        required>

    <label>Correo Electrónico</label>

    <input
        type="email"
        id="email"
        name="email"
        maxlength="100"
        required>

    <label>Dirección</label>

    <input
        type="text"
        id="direccion"
        name="direccion"
        maxlength="150"
        required>

    <label>Teléfono</label>

    <input
        type="text"
        id="telefono"
        name="telefono"
        maxlength="20"
        required>

    <br><br>

    <input
        type="submit"
        value="Guardar Donante">

</form>

<br>

<a href="index.php">

    <button type="button">Volver al Inicio</button>

</a>

</section>

</body>

</html>