<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Document</title>
</head>
<body>
  <h1>Editar Comentario</h1>

  <form action="editar.php?id= <?php echo $comentario['id']; ?>  " method="POST">
    <label for="nombre">Nombre:</label>
    <input type="text" name="nombre" id="nombre" value="<?php echo $comentario['nombre']; ?>">

    <label for="comentario">Comentario:</label>
    <textarea name="comentario" id="comentario"> <?php echo $comentario['comentario'];?> </textarea>

    <button type="submit">Actualizar Comentario</button>
  </form>
</body>
</html>