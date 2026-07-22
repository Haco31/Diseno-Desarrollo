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
  <h2>method</h2>
  <div class="resultados">
    <?php 

      $nombreCliente = "carlos celis ";

      // "strlen"
      echo strlen($nombreCliente);
      // "strlen" nos permite conocer la extension de un string
      echo "<br>";
      var_dump($nombreCliente);
      echo "<br>";

      // "trim"
      $texto = trim($nombreCliente);//"carlos celis"
      // "trim" elimina los espacios en blanco de los extremos
      echo strlen($texto);
      echo "<br>";

      // strtoupper
      // lo convierte a mayuscula
      echo strtoupper($nombreCliente);
      echo "<br>";

      // strtolower
      // lo convierte a minuscula
      echo strtolower($nombreCliente);
      echo "<br>";

      // ejm
      $mail1 = "correo@correo.com";
      $mail2 = "CORREO@correo.com";
      var_dump(strtolower($mail1) === strtolower($mail2));
      echo "<br>";

      // Concatenar
      $nombreUsuario = "Carlos Celis";
      $tipoCliente = "Premium";
      echo "el cliente " . $nombreUsuario . " es " . $tipoCliente;
      echo "<br>";
      echo "el cliente {$nombreUsuario} es {$tipoCliente}";
      ?>
      

  </div>
</body>
</html>