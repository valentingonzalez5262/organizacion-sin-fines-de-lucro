<?php

session_start();

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<title>Carrito de Donaciones</title>

<link rel="stylesheet" href="estilo.css">

</head>


<body>


<header>

<h1>
Carrito de Donaciones
</h1>

</header>



<section>


<?php


// Mostrar mensaje de confirmación

if(isset($_SESSION["mensaje"])){

echo "

<div class='tarjeta'>

<h3>
".$_SESSION["mensaje"]."
</h3>

</div>

";


unset($_SESSION["mensaje"]);

}



$total = 0;



if(isset($_SESSION["carrito"]) && count($_SESSION["carrito"]) > 0){



foreach($_SESSION["carrito"] as $donacion){



echo "

<div class='tarjeta'>


<h3>
".htmlspecialchars($donacion["campania"])."
</h3>


<p>
<strong>Donante:</strong> 
".htmlspecialchars($donacion["nombre"])."
</p>



<p>
<strong>Monto:</strong>
$".number_format($donacion["monto"],0,",",".")."
</p>



</div>


";



$total += $donacion["monto"];



}



echo "

<h2>
Total Donado: $".number_format($total,0,",",".")."
</h2>


";



}

else{


echo "

<h2>
No existen donaciones registradas.
</h2>

";


}


?>


<br>


<a href="donacion.php">

<button>
Agregar otra donación
</button>

</a>



<br><br>


<a href="cerrar_sesion.php">

<button>
Cerrar sesión
</button>

</a>


<br><br>


<a href="index.php">

<button>
Volver al Inicio
</button>

</a>



</section>



</body>

</html>