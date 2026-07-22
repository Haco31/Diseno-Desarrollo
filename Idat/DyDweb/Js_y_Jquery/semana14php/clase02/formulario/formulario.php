<?php
  if(isset($_POST["submit"])){
    // verifica si el valor "submit" existe dentro del array $_POST
    $nombre = $_POST["nombre"];
    $correo = $_POST["correo"];

    echo  "tu nombre es: $nombre <br>";
    echo  "tu correo es: $correo <br>";
  }


?>





<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  
  <!-- 
  <form action="valida_envio.php" method="post">
    <input type="text" name="nombre" placeholder="Nombre">
    <input type="email" name="correo" placeholder="Correo">
    <input type="submit" name="submit">
  </form> -->

  <!-- $_SERVER: Es una variable global que php crea automaticamente -->
   <!-- PHP_SELF : es el script que se esta ejecutando actualmente -->
  <form action=" <?php echo htmlspecialchars($_SERVER["PHP_SELF"]) ?> " method="post">
    <input type="text" name="nombre" placeholder="Nombre">
    <input type="email" name="correo" placeholder="Correo">
    <input type="submit" name="submit">
  </form>

</body>
</html>