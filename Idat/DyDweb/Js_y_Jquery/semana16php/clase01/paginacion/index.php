<?php

try{

  $conexion = new PDO("mysql:host=localhost;dbname=paginacion", "root", "");

  // echo "conectando a la base de datos";

  // Establecemos el numero de la pagina en la que el usuario se encuentra.
  $pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
  // isset($_GET['pagina']): verifica si existe el parametro pagina en la URL de la solicitud (ejm: pagina=2 en la URL http://example.com/?pagina=2)
  // (int)$_GET['pagina']: convierte el valor del parametro "pagina" a un numero entero.
  // si el parametro no existe, se asigna el valor 1 a la variable $pagina.

  // Establecer cuantos post por pagina queremos cargar
  $postPorPagina = 5;
  
  $inicio = ( $pagina > 1 ) ? ( $pagina * $postPorPagina - $postPorPagina ) : 0;
  // supongamos que es la pagina 2, 2 * 5 - 5 = 5, entonces cargamos desde el articulo 5, osea 6, 7, 8, 9, 10
  // supongamos que es la pagina 3, 3 * 5 - 5 = 10, enntonces cargamos desde el articulo 10, osea 11, 12, 13, 14, 15
  // si la pagina es mayor a 1 entonces hacemos un calculo para sabber desde que post cargaremos, sino cargamos desde el articulo 0, osea 1, 2, 3, 4, 5

  // preparamos la consulta SQL
  $articulos = $conexion->prepare("SELECT SQL_CALC_FOUND_ROWS * FROM articulos LIMIT $inicio, $postPorPagina");
  // SQL_CALC_FOUND_ROWS: esta opcion sirve para calcular cuantos tenemos en total en nuestra bd.

  $articulos->execute();
  $articulos = $articulos->fetchAll();
    // fetchAll: traemos todos los articulos y los guardamos en la variable "articulos"

  // print_r($articulos)  ;

  if(!$articulos){
    header('Location: index.php');
  }

  // calculamos el total de articulos, para despues conocer el numero de paginas de la paginacion.
  $totalArticulos = $conexion->query('SELECT FOUND_ROWS() as total ');
  // SELECT FOUND_ROWS(): devuelve el numero total de filas o articulos encontrados por la ultima consulta 
  // as total: devuelve un valor numerico que representa el total de filas encontradas, ese valor se almacennna con el nombre "total" 

  $totalArticulos = $totalArticulos->fetch()['total'];
  // fetch nos lo va traer como si fuese un arreglo
  // echo $totalArticulos;

  // calculamos el numero de paginas que tendra la paginacion
  $numeroPaginas = ceil($totalArticulos / $postPorPagina);
  // ceil: redondea el resultado hacia arriba al numero entero mas cercano. esto asegura que si hay un residuo en la division, se agregue una pagina adicional para mostrar todos los articulos.
  // ejm; 20/5 = 4 paginas, pero si hay 21 articulos seria: 21/5 = 4.2 entonces se redondea a 5 paginas.
  // echo $numeroPaginas;

} catch (PDOException $error){
    echo "Error: " . $error -> getMessage();
    exit;
}


require 'index.view.php';
?>
