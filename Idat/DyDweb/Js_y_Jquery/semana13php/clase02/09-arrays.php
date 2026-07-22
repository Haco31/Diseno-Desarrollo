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
  <h2>Arrays</h2>
  <div class="resultados">
    <?php 

      echo "<br>";
      $carrito = ["tablet", "tv", "computadora"];
      //            0         1        2
      echo "<pre>";
      var_dump($carrito);
      echo "</pre>";

      echo $carrito[1];

      $carrito[3] = "nuevo producto";
      echo "<pre>";
      var_dump($carrito);
      echo "</pre>";

      $carrito[2] = "laptop";
      echo "<pre>";
      var_dump($carrito);
      echo "</pre>";

      // $carrito = ["tablet", "tv", "laptop", nuevo producto];
      //                 0       1      2          3
      
      // $carrito[5] = "audifonos";
      // echo "<pre>";
      // var_dump($carrito);
      // echo "</pre>";

      // array_push
      // agrega un elemento al final
      array_push($carrito, "audifonos");
      echo "<pre>";
      var_dump($carrito);
      echo "</pre>";

      // array_unshift
      // agrega un elemento al inicio
      array_unshift($carrito, "smartwatch");
      echo "<pre>";
      var_dump($carrito);
      echo "</pre>";

      $clientes = array("cliente 1", "cliente 2" , "cliente 3");
      echo "<pre>";
      var_dump($clientes);
      echo "</pre>";
    ?>
      

  </div>
</body>
</html>