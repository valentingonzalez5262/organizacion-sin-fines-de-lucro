<?php

session_start();

include("evento.php");


// Recibir datos del formulario

$descripcion = $_POST["descripcion"];
$tipo = $_POST["tipo"];
$lugar = $_POST["lugar"];
$fecha = $_POST["fecha"];
$hora = $_POST["hora"];


// Crear objeto Evento

$evento = new Evento(

    $descripcion,

    $tipo,

    $lugar,

    $fecha,

    $hora

);


// Guardar objeto en sesión

$_SESSION["evento"] = $evento;



// Crear notificación

$_SESSION["mensaje_evento"] = 
"El evento fue registrado correctamente. Gracias por participar.";



// Redireccionar para mostrar información

header("Location:evento.php");

exit();


?>