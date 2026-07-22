<?php
  $host = 'localhost';
  $dbname = 'gestion';
  $username = 'root';
  $password = '';

  $conexion = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

  if(isset($_GET['id'])){
    // verificar si el parametro id ha sido enviado a traves de la URL, utilizando el metodo GET.
    $id = $_GET['id'];

    $sql = "DELETE FROM personas WHERE id = $id ";
    $conexion->query($sql);
    // estamos ejecutando la consulta SQL usando el metodo query() del objeto $conexion
  }

  header('Location: index.php');
  // redirige de vuelta al index
?>