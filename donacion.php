<?php

session_start();


// Crear carrito si no existe

if(!isset($_SESSION["carrito"])){

    $_SESSION["carrito"] = [];

}


?>

<!DOCTYPE html>

<html>

<head>

<title>Donaciones</title>

<link rel="stylesheet" href="estilo.css">

</head>


<body>


<h1>Realizar Donación</h1>


<form action="guardar_donacion.php" method="POST">


<label>
Nombre:
</label>

<input type="text" name="nombre" required>


<br><br>


<label>
Correo:
</label>

<input type="email" name="correo" required>


<br><br>


<label>
Monto de donación:
</label>


<input type="number" 
name="monto" 
min="1000"
required>


<br><br>



<label>
Seleccionar campaña:
</label>


<select name="campania" required>


<option value="Ayuda Alimentaria">
Ayuda Alimentaria
</option>


<option value="Campaña Escolar">
Campaña Escolar
</option>


<option value="Construcción de Viviendas">
Construcción de Viviendas
</option>


</select>


<br><br>



<input type="submit" value="Agregar Donación">


</form>



<br>


<a href="carrito.php">
Ver mis donaciones
</a>



</body>


</html>
