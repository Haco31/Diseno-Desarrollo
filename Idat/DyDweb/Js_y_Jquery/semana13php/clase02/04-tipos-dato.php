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
  <h2>Tipos de datos</h2>
  <div class="resultados">
    <?php 
      // Boolean
      $logueado = true;
      var_dump($logueado);      
      echo "<br>";

      // Enteros
      $numero = 200;
      var_dump($numero);
      echo "<br>";

      // floats
      $float = 200.5;
      var_dump($float);
      echo "<br>";
      
      // strigs
      $nombre = "juan";
      var_dump($nombre);
      echo "<br>";
      
      // array
      $array = [];
      var_dump($array);

    ?>

  </div>
</body>
</html>