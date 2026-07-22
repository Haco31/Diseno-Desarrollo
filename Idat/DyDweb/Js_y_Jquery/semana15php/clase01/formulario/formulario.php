<?php

  $errores = "";

  if(isset($_POST["submit"])){
    // verifica si el valor "submit" existe dentro del array $_POST
    $nombre = $_POST["nombre"];
    $correo = $_POST["correo"];

    // Empty
    // sirve para verifiar si una variable esta vacia
    // retorna "true" si la variable esta vacia y "false" si tiene contenido
    
    //   !false = true
    if(!empty($nombre)){
      // si el campo nombre tiene contenido

      $nombre = trim($nombre);
      $nombre = filter_var($nombre, FILTER_SANITIZE_STRING);
      // Se ejecuta si el nombre no esta vacio y lo que hace es limpiar cualquier cosa peligros que el usuarioo haya escrito

      echo  "tu nombre es: $nombre <br>";

    } else {
      $errores = $errores . "Por favor agrega un nombre <br>";
      // echo $errores . "<br>";
    }

    if(!empty($correo)){
      // si el campo correo tiene contenido

      $correo = filter_var($correo, FILTER_SANITIZE_EMAIL);
      // su trabajo es eliminar caracteres que no deberian estar en un correo, pero sin verificar si el correo es valido.

      // echo $correo;

      if(!filter_var($correo, FILTER_VALIDATE_EMAIL)){
        // Su trabajo es verificar si el correo tiene el formato correcto, que tenga @, un dominio, un punto.
        $errores = $errores . "Por favor ingrese un correo valido <br>";

      } else{
        echo  "tu correo es: $correo <br>";
      }

    } else {
      $errores = $errores . "Por favor agrega un correo";

    }

    
  }


?>

<!-- POST = [nombre, correo] -->



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<style>
  .error{
    color:red
  }
</style>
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
    <input type="text" name="correo" placeholder="Correo">
    <!-- cambio el type del correo para que no aplique las validaciones del input -->

    <?php if( !empty($errores) ){ ?>
      <div class="error"> <?php echo $errores ?>  </div>

    <?php } ?>

    <input type="submit" name="submit">
  </form>

</body>
</html>