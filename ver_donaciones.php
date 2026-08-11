<?php

include("conexion.php");


// Consulta con relación entre tablas

$sql = "

SELECT 

DONACION.id_donacion,
DONACION.monto,
DONACION.fecha,
PROYECTO.nombre AS proyecto,
DONANTE.nombre AS donante,
DONANTE.email

FROM DONACION

INNER JOIN PROYECTO

ON DONACION.id_proyecto = PROYECTO.id_proyecto

INNER JOIN DONANTE

ON DONACION.id_donante = DONANTE.id_donante

ORDER BY DONACION.id_donacion ASC

";



$resultado = $conexion->query($sql);


?>


<!DOCTYPE html>

<html lang="es">


<head>


<meta charset="UTF-8">


<title>
Donaciones Registradas
</title>


<link rel="stylesheet" href="estilo.css">


</head>



<body>


<header>

<h1>
Donaciones Registradas
</h1>

</header>




<section>



<table border="1" cellpadding="10" cellspacing="0">


<tr>

<th>
ID Donación
</th>

<th>
Donante
</th>

<th>
Correo
</th>

<th>
Proyecto
</th>

<th>
Monto
</th>

<th>
Fecha
</th>


</tr>



<?php


if($resultado->num_rows > 0){


    while($fila = $resultado->fetch_assoc()){


        echo "<tr>";

        echo "<td>".$fila["id_donacion"]."</td>";

        echo "<td>".$fila["donante"]."</td>";

        echo "<td>".$fila["email"]."</td>";

        echo "<td>".$fila["proyecto"]."</td>";

        echo "<td>$ ".number_format($fila["monto"],0,",",".")."</td>";

        echo "<td>".$fila["fecha"]."</td>";

        echo "</tr>";

    }



}else{


    echo "<tr>";

    echo "<td colspan='6'>";
    echo "No existen donaciones registradas.";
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