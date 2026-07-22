<?php 

  // try{
  //   // dentro de este bloque se coloca el codigo que se quiere ejecutar.
  //   // si no hay errores, todo el codigo dentro del try se ejecuta normalmente.

  //   $conexion = new PDO("mysql:host=localhost;dbname=clase_php", "root", "");
  //   // PDO: es una clase en php que permite interactuar con una base de datos.'
  //   // new: indica que estamos creando una nuevo molde de este objeto.
  //   echo "conectando a la base de datos <br>";

  //   $resultados = $conexion->query("SELECT * FROM usuarios");
  //   // query: es un metodo de la clase PDO que se utiliza para ejecutar una consulta SQL sobre la bd.

  //   foreach($resultados as $fila){

  //     // print_r($fila);
  //     // echo $fila["nombre"] . "<br>";
  //     echo $fila["id"] . " - " . $fila["nombre"] . "<br>";
  //   }


  // } catch (PDOException $error){
  //   // si ocurre un error dentro del bloque try, el control pasa al bloque catch, donde se maneja el error. 
  //   // PDOException: es una clase de excepcion que se lanza cuando ocurre un error 

  //   echo "Error: " . $error -> getMessage();
  //   exit;
  // }

?>

<?php 

  try{
    // dentro de este bloque se coloca el codigo que se quiere ejecutar.
    // si no hay errores, todo el codigo dentro del try se ejecuta normalmente.

    $conexion = new PDO("mysql:host=localhost;dbname=clase_php", "root", "");
    // PDO: es una clase en php que permite interactuar con una base de datos.'
    // new: indica que estamos creando una nuevo molde de este objeto.

    $resultados = $conexion->prepare('INSERT INTO usuarios VALUES(null, "raul", "raul@gmail.com")');
    // prepare: prepara una consulta que me permite insertar datos

    $resultados->execute();
    // execute(): ejecuta la consulta preparada
   


  } catch (PDOException $error){

    echo "Error: " . $error -> getMessage();
    exit;
  }

?>



