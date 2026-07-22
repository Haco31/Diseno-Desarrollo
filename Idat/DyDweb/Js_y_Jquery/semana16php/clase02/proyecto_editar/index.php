<?php 

$host = 'localhost';
$dbname = 'data_editar';
$username = 'root';
$password = '';

try{
  $conexion = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

  // obtener todos los comentarios
  $resultados = $conexion->query("SELECT * FROM comentarios");
  // se ejecuta una consulta a la bd para obtener todos los registros de la tabla comentarios.

  $comentarios = $resultados->fetchAll();
  // fetchAll recuoera todos los registros obtenidos de la consulta y los almacena en la variable $comentarios como un arreglo de datos.

  

} catch (PDOException $error){ 
    echo "Error: " . $error -> getMessage();
    exit;
}


require "index.view.php";
?>