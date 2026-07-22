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
  <h2>metodos de arreglos</h2>
  <div class="resultados">
    <?php 
      echo "<br>";

      // in_array: busca elementos en un arreglo
        $carrito = ["tablet", "ccomputadora", "televisor"];
        var_dump(in_array("tablet", $carrito));
        echo "<br>";
        var_dump(in_array("audifonos", $carrito));

      // ordenar elementos de un arreglo
      $numeros = array(1, 3, 4, 5, 1, 2);
      sort($numeros); //ordena de menor a mayor
      rsort($numeros); //ordena de mayor a menor

      echo "<pre>";
      var_dump($numeros);
      echo "</pre>";

      // ordenar arreglos asociativos
      $cliente = array(
        'saldo' => 200,
        'tipo' => 'premium',
        'nombre' => 'juan',
      );

      echo "<pre>";
      var_dump($cliente);
      echo "</pre>";

      asort($cliente); //ordena primeros numeros, luego orden alfabetio
      arsort($cliente); //de la z a la A y luego numeros
      ksort($cliente); //ordena por llaves, orden alfabetico
      krsort($cliente); //ordena las llaves, orden alfabetico de Z a la A

      echo "<pre>";
      var_dump($cliente);
      echo "</pre>";

      ?>
      
  </div>
</body>
</html>