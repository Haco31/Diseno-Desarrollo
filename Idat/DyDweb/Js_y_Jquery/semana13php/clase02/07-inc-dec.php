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

      $numero1 = 30;
      $numero1 = $numero1 + 1;//30 + 1 = 31
      $numero1 = $numero1 + 1;//31 + 1 = 32
      $numero1++;//33
      $numero1++;//34
      echo $numero1;
      echo "<br>";

      $numero1 = $numero1 + 5; // 34 + 5 = 39
      $numero1 += 5;
      echo $numero1;
      echo "<br>";

      $numero2 = 30;
      $numero2--;
      $numero2--;
      echo $numero2;

    ?>

  </div>
</body>
</html>