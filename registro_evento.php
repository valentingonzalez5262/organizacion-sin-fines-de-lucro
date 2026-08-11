<?php

session_start();

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<title>Registro de Evento</title>

<link rel="stylesheet" href="estilo.css">

</head>


<body>


<header>

<h1>
Registro de Evento Solidario
</h1>

</header>



<section>


<form action="guardar_evento.php" method="POST">


<label>
Descripción del evento:
</label>

<br>

<input type="text" 
name="descripcion" 
required>


<br><br>



<label>
Tipo de evento:
</label>

<br>


<select name="tipo" required>


<option value="Campaña de ayuda">
Campaña de ayuda
</option>


<option value="Recolección">
Recolección
</option>


<option value="Voluntariado">
Voluntariado
</option>


</select>



<br><br>



<label>
Lugar:
</label>

<br>


<input type="text"
name="lugar"
required>



<br><br>



<label>
Fecha:
</label>

<br>


<input type="date"
name="fecha"
required>



<br><br>



<label>
Hora:
</label>

<br>


<input type="time"
name="hora"
required>



<br><br>



<button type="submit">

Registrar evento

</button>


</form>



<br>


<a href="evento.php">

<button>
Ver eventos registrados
</button>

</a>



<br><br>


<a href="index.php">

<button>
Volver al inicio
</button>

</a>



</section>


</body>

</html>