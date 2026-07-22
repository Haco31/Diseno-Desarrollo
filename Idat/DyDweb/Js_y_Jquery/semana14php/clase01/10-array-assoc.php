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

      $cliente = [
        'nombre' => "juan",
        'saldo' => 200,
        'informacion' => [
          'tipo' => 'premium',
          'disponible' => 100
        ]
      ];

      echo "<pre>";
      var_dump($cliente);
      echo "</pre>";

      // para ver el valor de una propiedad
      echo "<pre>";
      var_dump($cliente["nombre"]);
      echo "</pre>";

      echo "<pre>";
      var_dump($cliente["informacion"]);
      echo "</pre>";

      echo "<pre>";
      var_dump($cliente["informacion"]['disponible']);
      echo "</pre>";

      // siq uiero agregar una propiedad
      $cliente['codigo'] = 120992012;
      echo "<pre>";
      var_dump($cliente);
      echo "</pre>";
    ?>
      
  </div>
</body>
</html>