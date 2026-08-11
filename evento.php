<?php

session_start();



class Evento{


    public $descripcion;

    public $tipo;

    public $lugar;

    public $fecha;

    public $hora;



    public function __construct($descripcion,$tipo,$lugar,$fecha,$hora){


        $this->descripcion=$descripcion;

        $this->tipo=$tipo;

        $this->lugar=$lugar;

        $this->fecha=$fecha;

        $this->hora=$hora;


    }



    public function mostrarEvento(){


        echo "<div class='tarjeta'>";


        echo "<h2>Evento Registrado</h2>";


        echo "<p><strong>Descripción:</strong> "
        .htmlspecialchars($this->descripcion).
        "</p>";


        echo "<p><strong>Tipo:</strong> "
        .htmlspecialchars($this->tipo).
        "</p>";


        echo "<p><strong>Lugar:</strong> "
        .htmlspecialchars($this->lugar).
        "</p>";


        echo "<p><strong>Fecha:</strong> "
        .htmlspecialchars($this->fecha).
        "</p>";


        echo "<p><strong>Hora:</strong> "
        .htmlspecialchars($this->hora).
        "</p>";


        echo "</div>";


    }


}


// Mostrar mensaje de sesión

if(isset($_SESSION["mensaje_evento"])){

    echo "

    <div class='tarjeta'>

    <h3>
    ".$_SESSION["mensaje_evento"]."
    </h3>

    </div>

    ";


    unset($_SESSION["mensaje_evento"]);

}



// Mostrar evento guardado

if(isset($_SESSION["evento"])){


    $evento = $_SESSION["evento"];


    $evento->mostrarEvento();



}

else{


    echo "

    <h2>
    No existen eventos registrados.
    </h2>

    ";


}



?>


<br>


<a href="registro_evento.php">

<button>
Registrar otro evento
</button>

</a>


<br><br>


<a href="index.php">

<button>
Volver al inicio
</button>

</a>