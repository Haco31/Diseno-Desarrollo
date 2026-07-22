<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="estilos.css">
  <title>Document</title>
</head>
<body>
  <div class="contenedor">
    <h1>Articulos</h1>
    <section class="articulos">
      <ul>
        <?php foreach($articulos as $articulo){  ?>
          <li> <?php echo $articulo['id'] . ' - ' . $articulo['descripcion']; ?> </li>
        <?php }  ?>
      </ul>
    </section>
    
    <section class="paginacion">
      <ul>
        <li class="disabled">&laquo;</li>
        <li class="active"><a href="#">1</a></li>
        <li><a href="#">2</a></li>
        <li><a href="#">3</a></li>
        <li><a href="#">4</a></li>
        <li><a href="">&raquo;</a></li>
      </ul>
    </section>
  </div>

</body>
</html>