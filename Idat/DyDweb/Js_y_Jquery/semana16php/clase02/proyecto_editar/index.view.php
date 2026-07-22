<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Document</title>
</head>
<body>
  <h1>Comentarios</h1>

  <div class="comentarios">
    <?php foreach($comentarios as $comentario){  ?>
      <div class="comentario">
        <p><strong> <?php echo $comentario['nombre']; ?> </strong></p>
        <p> <?php echo $comentario['comentario'] ?> </p>
        <a href="editar.php?id=<?php echo $comentario['id'] ?>" class="btn-editar">Editar</a>
      </div>

    <?php } ?>
  </div>
</body>
</html>