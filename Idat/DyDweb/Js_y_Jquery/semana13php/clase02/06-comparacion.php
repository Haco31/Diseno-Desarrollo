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
  <h2>Operadores</h2>
  <div class="resultados">
    <?php 

      $numero1=20;
      $numero2=30;
      $numero3=30;
      $numero4="30";

      var_dump($numero1 > $numero2);
      echo "<br>";

      var_dump($numero1 < $numero2);
      echo "<br>";
      
      var_dump($numero1 >= $numero2);
      echo "<br>";

      var_dump($numero1 <= $numero2);
      echo "<br>";

      var_dump($numero2 == $numero3);
      echo "<br>";

      var_dump($numero2 == $numero4);
      // el doble = SOLO compara el valor
      echo "<br>";

      var_dump($numero2 === $numero4);
      // el triple = compara el valor Y el tipo de dato
      echo "<br>";

      var_dump($numero1 <=> $numero2);
      // -1 si el valor de la izquierda es menor, 0 si son iguales, 1 si el valor de la izquierda es mayor.
      echo "<br>";

      var_dump($numero2 <=> $numero3);
      echo "<br>";

      var_dump($numero2 <=> $numero1);
      echo "<br>";
    ?>

  </div>
</body>
</html>