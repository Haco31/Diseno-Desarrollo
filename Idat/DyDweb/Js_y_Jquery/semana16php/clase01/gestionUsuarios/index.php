<?php 

$host = 'localhost';
$dbname = 'gestion';
$username = 'root';
$password = '';

// $_POST = [nombre, email]

try {
  $conexion = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

  if($_SERVER['REQUEST_METHOD'] === 'POST'){
    // verificar si el metodo de la solicitud HTTP es POST.

    $nombre = $_POST['nombre'];
    $email = $_POST['email'];

    $sql = 'INSERT INTO personas VALUES(null, :nombre, :email)';
    $resultados = $conexion->prepare($sql);
    // prepare: prepara una consulta que me permite insertar datos
    // $sql contiene la consulta SQL con dos parametros :nombre y :email que se reemplazaran mas tarde por los valores que hemos recibido del formulario.

    $resultados->execute(['nombre' => $nombre, 'email' => $email]);
    // execute(): ejecuta la consulta preparada
    // En esta linea los valores de :nombre y :emai se pasan en un arreglo asopciativo
    // El valor de nommbre y email sera reemplazado por las variables $nombre y $email que obtuviste del formulario

  }

  // obtener todos los usuarios
  // el $resultados llega actualizado con los nuevos datos
  // en el caso no entre al if, se ejecuta esta primera
  $resultados = $conexion->query("SELECT * FROM personas");
  // ejecuta la consulta SQL que selecciona todos los registros de la tabla personas.

  $usuarios = $resultados->fetchAll();
  // obtiene todos los resultados de la consulta y los almacena en un arreglo llamado $usuarios


} catch (PDOException $error){ 
    echo "Error: " . $error -> getMessage();
    exit;
}

require "index.view.php"
?>