<?php 

  try{
    // dentro de este bloque se coloca el codigo que se quiere ejecutar.
    // si no hay errores, todo el codigo dentro del try se ejecuta normalmente.

    $conexion = new PDO("mysql:host=localhost;dbname=prueba_consola", "root", "");
    // PDO: es una clase en php que permite interactuar con una base de datos.'
    // new: indica que estamos creando una nuevo molde de este objeto.
    echo "conectando a la base de datos";

    $resultados = $conexion->query("SELECT * FROM usuarios");
    // query: es un metodo de la clase PDO que se utiliza para ejecutar una consulta SQL sobre la bd.

    foreach($resultados as $fila);
    print_r($fila);


  } catch (PDOException $error){
    // si ocurre un error dentro del bloque try, el control pasa al bloque catch, donde se maneja el error. 
    // PDOException: es una clase de excepcion que se lanza cuando ocurre un error 

    echo "Error: " . $error -> getMessage();
    exit;
  }


?>



