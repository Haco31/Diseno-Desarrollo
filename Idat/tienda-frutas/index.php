<?php

try {
  
    //conexion a la base de datos, servidor MySQL local, usuario root, sin contraseña y charset utf8mb4
    $conexion = new PDO('mysql:host=localhost;dbname=tienda_frutas;charset=utf8mb4', 'root', '');

    //configuración por si presenta un error la BD.
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //sentencia SQL para traer los datos de la tabla frutas.
    $consulta = $conexion->prepare("SELECT * FROM productos");

    //ejecutamos la consulta.
    $consulta->execute();

    //Acá se guarda los resultados en la variable $frutas como un arreglo asociativo
    $frutas = $consulta->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    //Si el server esta apagado o el nombre sta mal, mostrará error.
    echo "Error de conexión!: " . $e->getMessage();
    die();
}

//cargar la vista
require "index.view.php";
?>