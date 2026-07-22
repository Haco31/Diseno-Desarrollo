<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Document</title>
</head>
<body>

  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

  <div class="btn-toggle-container">
    <button id="btn-mostrar-formulario" class="btn-canasta">
      <span class="material-icons">shopping_basket</span> 
      Agregar fruta a la tienda
    </button>
  </div>

  <div class="form-container oculto" id="formulario-fruta">
    <h2>Agregar nueva fruta</h2>
    <form action="insertar.php" method="POST">
      <input type="text" name="nombre" placeholder="Nombre de la fruta" required>
      <textarea name="descripcion" placeholder="Descripción" required></textarea>
      <input type="number" name="precio" step="0.01" placeholder="Precio" required>
      <input type="number" name="stock" placeholder="Stock" required>
      <input type="text" name="imagen" placeholder="Nombre de la imagen (ej: sandia.jpg)">
      <button type="submit" class="btn-agregar">Agregar fruta</button>
    </form>
  </div>
  <hr>

  <div class="cards-container">
    <?php foreach($frutas as $fruta): ?>
    <div class="card">
      <img src="img/<?php echo $fruta['imagen']; ?>" alt="Foto de <?php echo $fruta['nombre']; ?>" class="card-img">
      <h2><?php echo $fruta['nombre']; ?></h2>
      <p><?php echo $fruta['descripcion']; ?></p>
      <p class="precio-tag"><strong>Precio:</strong> S/ <?php echo $fruta['precio']; ?></p>
      <small>Stock disponible: <?php echo $fruta['stock']; ?></small>
      <div class="card-actions">
        <a href="eliminar.php?id=<?php echo $fruta['id']; ?>" class="btn-eliminar" onclick="return confirm('¿Estas seguro de eliminar esta fruta?');">Eliminar</a>
        <a href="editar.php?id=<?php echo $fruta['id']; ?>" class="btn-editar">Editar</a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <script>
      // Seleccionamos el botón y el formulario mediante sus IDs
      const boton = document.getElementById('btn-mostrar-formulario');
      const formulario = document.getElementById('formulario-fruta');

      // Escuchamos cuando el usuario hace clic en el botón
      boton.addEventListener('click', function() {
          // La función "toggle" quita la clase 'oculto' si está puesta, o la pone si no está.
          formulario.classList.toggle('oculto');
      });
    </script>


</body>
</html>