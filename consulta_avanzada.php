<?php

include("conexion.php");


// Consulta avanzada

$sql = "

SELECT

PROYECTO.nombre AS proyecto,

PROYECTO.descripcion,

COUNT(DONACION.id_donacion) AS cantidad_donaciones,

SUM(DONACION.monto) AS total_recaudado


FROM PROYECTO


INNER JOIN DONACION

ON PROYECTO.id_proyecto = DONACION.id_proyecto


GROUP BY 

PROYECTO.id_proyecto


HAVING COUNT(DONACION.id_donacion) > 2


ORDER BY total_recaudado DESC

";



$resultado = $conexion->query($sql);



?>


<!DOCTYPE html>

<html lang="es">


<head>

<meta charset="UTF-8">

<title>
Consulta Avanzada de Donaciones
</title>


<link rel="stylesheet" href="estilo.css">


</head>



<body>


<header>

<h1>
Proyectos con Mayor Recaudación
</h1>

</header>



<section>


<p>

Esta consulta muestra los proyectos que poseen más de dos donaciones registradas,
indicando la cantidad de aportes recibidos y el monto total recaudado.

</p>



<table border="1" cellpadding="10" cellspacing="0">


<tr>


<th>
Proyecto
</th>


<th>
Descripción
</th>


<th>
Cantidad de Donaciones
</th>


<th>
Total Recaudado
</th>


</tr>



<?php



if($resultado->num_rows > 0){



    while($fila = $resultado->fetch_assoc()){



        echo "<tr>";

        echo "<td>".$fila["proyecto"]."</td>";

        echo "<td>".$fila["descripcion"]."</td>";

        echo "<td>".$fila["cantidad_donaciones"]."</td>";

        echo "<td>$ ".number_format($fila["total_recaudado"],0,",",".")."</td>";

        echo "</tr>";



    }



}else{



    echo "<tr>";

    echo "<td colspan='4'>";

    echo "No existen proyectos con más de dos donaciones.";

    echo "</td>";

    echo "</tr>";



}



?>


</table>



<br>



<a href="index.php">

<button>
Volver al Inicio
</button>

</a>



</section>



</body>


</html>



<?php

$conexion->close();

?>