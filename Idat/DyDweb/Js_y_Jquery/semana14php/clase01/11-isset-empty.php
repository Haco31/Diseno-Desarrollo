<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="css/style.css">
  <title>Document</title>
</head>
<body>
  <h1>Desarrollo web</h1>
  <h2>Arrays Asociativos</h2>
  <div class="resultados">
    <?php 
      echo "<br>";

      // Empty
      // sirve para verifiar si una variable esta vacia
      // retorna "true" si la variable esta vacia y "false" si tiene contenido
      $nombre = "";
      $numero = 0;
      $booleano = false;
      $arreglo = [];
      $valor = null;
      // $nota = 15;
      // echo $nota;

      // isset()
      // sirve para verifiar si una variable existe y tiene un valor que no sea null.
      // retorna true si la variable existe ccon valor, y false si no existe o es null

      // true
      $apellido = "";
      $number = 0;
      $bool = false;
      $array = [];

      // false
      $value = null; 

      // ejm
      // usamos isset() cuando te importa saber si "la variable llego", es decir, si alguien o algo te envio el dato, sin importar su contenido
      // el usuario hizo click en enviar y mando el ampo email??
      if(isset($_POST["email"])){
      // el campo llego, ahora puedo trabajar con el
      }

      
      $cliente = [];
      $cliente2 = array();
      $cliente3 = array("pedro", "juan", "karen");
      $cliente4 = [
        'nombre' => "juan",
        'saldo' => 200,
      ];

      // empty()
      var_dump(empty($cliente));
      echo "<br>";
      var_dump(empty($cliente3));
      echo "<br>";
      var_dump(empty($cliente2));
      echo "<br>";

      // isset
      var_dump(isset($cliente4));
      echo "<br>";
      var_dump(isset($cliente));
      echo "<br>";
      var_dump(isset($cliente2));
      echo "<br>";
      var_dump(isset($cliente3));
      ?>
      
  </div>
</body>
</html>