<?php
// este arreglo se llama $_POST
// print_r($_POST);
// echo "<br>";
// $nombre = $_POST["nombre"];
// $sexo = $_POST["sexo"];
// $year = $_POST["year"];
// echo "hola, " . $nombre . " eres " . $sexo . " y naciste en el anho " . $year; 

?>

<?php

  // if($_POST["nombre"] && $_POST["sexo"] && $_POST["year"]){

  //   $nombre = $_POST["nombre"];
  //   $sexo = $_POST["sexo"];
  //   $year = $_POST["year"];

  //   echo "hola, " . $nombre . " eres " . $sexo . " y naciste en el anho " . $year; 

  // } else {
  //   header("Location: http://localhost/idat/desarrollo-2026-I/semana14/clase02/formulario_intro/");
  // }


?>


<?php 

if(!($_GET["nombre"] && $_GET["sexo"] && $_GET["year"])){
  header("Location: http://localhost/idat/desarrollo-2026-I/semana14/clase02/formulario_intro/");
}

print_r($_GET);
$nombre = $_GET["nombre"];
$sexo = $_GET["sexo"];
$year = $_GET["year"];
echo "<br>";

echo $nombre . '<br>';
echo $sexo . '<br>';
echo $year . '<br>';

echo "hola, " . $nombre . " eres " . $sexo . " y naciste en el anho " . $year; 

?>