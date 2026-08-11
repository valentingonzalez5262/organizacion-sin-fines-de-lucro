<?php

session_start();


// ==================================
// Seguridad de sesión
// ==================================


// Regenerar ID solamente al iniciar sesión

if(!isset($_SESSION["inicio_seguro"])){

    session_regenerate_id(true);

    $_SESSION["inicio_seguro"] = true;

}



// Tiempo máximo de sesión (15 minutos)

$tiempoLimite = 900;



if(isset($_SESSION["ultima_actividad"])){


    $inactividad = time() - $_SESSION["ultima_actividad"];



    if($inactividad > $tiempoLimite){


        session_unset();

        session_destroy();


        header("Location:index.php");

        exit();


    }


}



// Actualizar actividad del usuario

$_SESSION["ultima_actividad"] = time();




// ==================================
// Crear carrito de donaciones
// ==================================


if(!isset($_SESSION["carrito"])){


    $_SESSION["carrito"] = [];


}




// ==================================
// Notificación de campaña
// ==================================


if(!isset($_SESSION["mensaje_inicio"])){


    $_SESSION["mensaje_inicio"] = 
    "Nueva campaña activa: Campaña Invierno Solidario 2026";


}


?>


<!DOCTYPE html>

<html lang="es">


<head>


<meta charset="UTF-8">


<title>
Organización Sin Fines de Lucro
</title>


<link rel="stylesheet" href="estilo.css">


</head>



<body>



<header>


<h1>
Organización Sin Fines de Lucro
</h1>



<nav>

<a href="#inicio">
Inicio
</a>

<a href="#proyectos">
Proyectos
</a>

<a href="#eventos">
Eventos
</a>

<a href="#donaciones">
Donaciones
</a>

<a href="#logros">
Logros
</a>

<a href="registro_proyecto.php">Registrar Proyecto</a>

<a href="ver_proyectos.php">Ver Proyectos</a>

<a href="registro_donante.php">Registrar Donante</a>

<a href="ver_donantes.php">Ver Donantes</a>

<a href="ver_donaciones.php">ver donaciones</a>

<a href="consulta_avanzada.php"> consulta_avanzada</a>


<a class="carrito-menu" href="carrito.php">
🛒 Carrito 
<?php

if(isset($_SESSION["carrito"])){

    echo "(" . count($_SESSION["carrito"]) . ")";

}
else{

    echo "(0)";

}

?>
</a>


<a href="cerrar_sesion.php">
Cerrar sesión
</a>


</nav>


</header>





<?php


// Mostrar notificación

if(isset($_SESSION["mensaje_inicio"])){


echo "

<div class='mensaje'>

<h3>
".$_SESSION["mensaje_inicio"]."
</h3>

</div>


";


unset($_SESSION["mensaje_inicio"]);


}


?>





<section id="inicio">


<h2>
Bienvenidos
</h2>


<p>

Nuestra organización trabaja apoyando a familias vulnerables mediante
proyectos sociales, campañas solidarias y actividades comunitarias.

</p>


</section>







<section id="proyectos">


<h2>
Proyectos
</h2>



<div class="tarjeta">


<h3>
Construcción de Viviendas
</h3>


<p>
Apoyo a familias vulnerables.
</p>


</div>





<div class="tarjeta">


<h3>
Campaña Escolar
</h3>


<p>
Entrega de útiles escolares.
</p>


</div>





<div class="tarjeta">


<h3>
Ayuda Alimentaria
</h3>


<p>
Entrega de alimentos a familias necesitadas.
</p>


</div>



</section>







<section id="eventos">



<h2>
Registrar Evento
</h2>



<form action="guardar_evento.php" method="POST">


<label>
Descripción
</label>


<input 
type="text" 
name="descripcion"
maxlength="100"
required>



<label>
Tipo de evento
</label>


<input 
type="text" 
name="tipo"
maxlength="50"
required>



<label>
Lugar
</label>


<input 
type="text"
name="lugar"
maxlength="50"
required>



<label>
Fecha
</label>


<input 
type="date"
name="fecha"
required>



<label>
Hora
</label>


<input 
type="time"
name="hora"
required>



<input 
type="submit" 
value="Registrar Evento">



</form>


</section>







<section id="donaciones">



<h2>
Realizar Donación
</h2>




<form action="guardar_donacion.php" method="POST">


<label>
Nombre
</label>


<input 
type="text"
name="nombre"
maxlength="50"
required>





<label>
Correo
</label>


<input 
type="email"
name="correo"
required>





<label>
Campaña
</label>



<select name="campania" required>



<option value="Construcción de Viviendas">

Construcción de Viviendas

</option>




<option value="Campaña Escolar">

Campaña Escolar

</option>




<option value="Ayuda Alimentaria">

Ayuda Alimentaria

</option>



</select>





<label>
Monto
</label>


<input 
type="number"
name="monto"
min="1000"
required>




<input 
type="submit"
value="Donar">



</form>




<br>



<a href="carrito.php">


<button type="button">

🛒 Ver Carrito de Donaciones

</button>


</a>



</section>







<section id="logros">


<h2>
Logros y Campañas
</h2>



<ul>


<li>
Más de 500 familias beneficiadas.
</li>


<li>
Campaña Invierno Solidario 2026.
</li>


<li>
Más de $5.000.000 recaudados.
</li>


<li>
150 voluntarios activos.
</li>


</ul>



</section>


<a href="carrito.php" class="carrito-flotante">

🛒

</a>




<footer>


<p>

© 2026 Organización Sin Fines de Lucro

</p>


</footer>




</body>


</html>