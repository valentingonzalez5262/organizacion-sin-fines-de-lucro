<?php

include("conexion.php");

// Consulta para obtener todos los proyectos
$sql = "SELECT * FROM PROYECTO ORDER BY id_proyecto ASC";

$resultado = $conexion->query($sql);

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Lista de Proyectos</title>

<link rel="stylesheet" href="estilo.css">

</head>

<body>

<header>

<h1>Proyectos Registrados</h1>

</header>

<section>

<table border="1" cellpadding="10" cellspacing="0">

<tr>

    <th>ID</th>
    <th>Nombre</th>
    <th>Descripción</th>
    <th>Presupuesto</th>
    <th>Fecha Inicio</th>
    <th>Fecha Fin</th>

</tr>

<?php

if($resultado->num_rows > 0){

    while($fila = $resultado->fetch_assoc()){

        echo "<tr>";

        echo "<td>".$fila["id_proyecto"]."</td>";

        echo "<td>".$fila["nombre"]."</td>";

        echo "<td>".$fila["descripcion"]."</td>";

        echo "<td>$ ".number_format($fila["presupuesto"],0,",",".")."</td>";

        echo "<td>".$fila["fecha_inicio"]."</td>";

        echo "<td>".$fila["fecha_fin"]."</td>";

        echo "</tr>";

    }

}else{

    echo "<tr>";

    echo "<td colspan='6'>No existen proyectos registrados.</td>";

    echo "</tr>";

}

?>

</table>

<br>

<a href="registro_proyecto.php">

<button>Registrar Proyecto</button>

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