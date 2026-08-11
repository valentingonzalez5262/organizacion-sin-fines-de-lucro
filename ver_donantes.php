<?php

include("conexion.php");

// Consulta para obtener todos los donantes
$sql = "SELECT * FROM DONANTE ORDER BY id_donante ASC";

$resultado = $conexion->query($sql);

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Lista de Donantes</title>

<link rel="stylesheet" href="estilo.css">

</head>

<body>

<header>

<h1>Donantes Registrados</h1>

</header>

<section>

<table border="1" cellpadding="10" cellspacing="0">

<tr>

    <th>ID</th>
    <th>Nombre</th>
    <th>Correo</th>
    <th>Dirección</th>
    <th>Teléfono</th>

</tr>

<?php

if($resultado->num_rows > 0){

    while($fila = $resultado->fetch_assoc()){

        echo "<tr>";

        echo "<td>".$fila["id_donante"]."</td>";
        echo "<td>".$fila["nombre"]."</td>";
        echo "<td>".$fila["email"]."</td>";
        echo "<td>".$fila["direccion"]."</td>";
        echo "<td>".$fila["telefono"]."</td>";

        echo "</tr>";

    }

}else{

    echo "<tr>";

    echo "<td colspan='5'>No existen donantes registrados.</td>";

    echo "</tr>";

}

?>

</table>

<br>

<a href="registro_donante.php">

<button>Registrar Donante</button>

</a>

<a href="index.php">

<button>Volver al Inicio</button>

</a>

</section>

</body>

</html>

<?php

$conexion->close();

?>