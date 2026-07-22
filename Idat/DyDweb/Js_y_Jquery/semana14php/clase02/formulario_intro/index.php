<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Formulario</title>
</head>
<body>
  <!-- action: Es la URL donde se enviaran los datos del formulario. define la direccion del servidor que procesara los datos recogidos -->
  <!-- method: especificamos como se enviaran los datos del formulario -->
   <!-- POST: es mas adecuado para datos sensibles como contrasenhas y datos personales importantes. este permite enviar grandes cantidades de datos -->
    <!-- GET: util cuando los datos no son sensibles, ya que estos quedan visibles en la url. tiene una longitud limitada de datos -->

  <!-- post -->
  <!-- 
  <form action="recibe.php" method="post">
    <input type="text" placeholder="Nombre" name="nombre">
    <br>
    <label for="hombre">Hombre</label>
    <input type="radio" name="sexo" id="hombre" value="hombre">
    <br>
    <label for="mujer">Mujer</label>
    <input type="radio" name="sexo" id="mujer" value="mujer">
    <br>
    <select name="year" id="year">
      <option value="2000">2000</option>
      <option value="2001">2001</option>
      <option value="2002">2002</option>
    </select>
    <br>
    <br>
    <input type="submit" value="Enviar">
  </form> -->


  <!-- get -->
  <form action="recibe.php" method="get">
    <input type="text" placeholder="Nombre" name="nombre">
    <br>
    <label for="hombre">Hombre</label>
    <input type="radio" name="sexo" id="hombre" value="hombre">
    <br>
    <label for="mujer">Mujer</label>
    <input type="radio" name="sexo" id="mujer" value="mujer">
    <br>
    <select name="year" id="year">
      <option value="2000">2000</option>
      <option value="2001">2001</option>
      <option value="2002">2002</option>
    </select>
    <br>
    <br>
    <input type="submit" value="Enviar">
  </form>

</body>
</html>