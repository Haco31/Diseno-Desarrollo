<?php

$host = 'localhost';
$dbname = 'data_editar';
$username = 'root';
$password = '';

try{

  $conexion = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

  // verificar si se pasa un ID para editar
  if(isset($_GET['id'])){
      // comprobar si existe un parametro id en la URL (ejm miweb.com/editar.php?id=1)
      $id = $_GET['id'];
      // si el parametro id existe en la URL, este valor se guarda en la variable $id.

      // obtener los datos de la persona
      $sql = "SELECT * FROM comentarios WHERE id = :id ";
      // se hace una consulta SQL para obtener los datos de una persona especifica de la tabla personas, usado el id como filtro.

      $resultados = $conexion->prepare($sql);
      // se prepara la conexcionn SQL para su ejecucion

      $resultados->execute([ 'id' => $id]);
      // se ejecuta la connsulta pasando el valor del id en el parametro :id

      $comentario = $resultados->fetch();
      // obtiene el primer resultado de la consulta (en este caso, una sola persona, ya que se filtra por el id)

      // verificar si el formulario fue enviado para actualizar
      if($_SERVER['REQUEST_METHOD'] == 'POST'){
        // Se verifica si el formulario ha sido enviado mediante el metodo POST
        // es decir, si el usuario hizo click en el boton para actualizar la persona.

        $nombre = $_POST['nombre'];
        $comentario_texto = $_POST['comentario'];


        // Actualizar la persona
        $sql = "UPDATE comentarios SET nombre = :nombre, comentario = :comentario WHERE id = :id";
        // el UPDATE establece los nuevos valores para las columnas nombre y email donde el id de la persona coincide con el id de proporcionado
        $resultados = $conexion->prepare($sql);
        // se prepara la consulta SQL para su ejecucion

        $resultados->execute([
          'nombre' => $nombre, 
          'comentario' => $comentario_texto, 
          'id' => $id 
        ]);
        // se ejecuta la consulta con los valores de $nombre, $email y $id, que provienen del formulario y la URL.

        header('Location: index.php');
        // redirige a la pagina principal despues de la actulizacion

      }

    
  } else {
    echo "Persona no encontrada.";
  }


} catch (PDOException $error){ 
    echo "Error: " . $error -> getMessage();
    exit;
}



require "editar.view.php"
?>