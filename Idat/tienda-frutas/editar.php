<?php
//verificar si llega un id
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

try {
    //nos conectamos a la base de datos para traer la info de la fruta a editar
    $conexion = new PDO('mysql:host=localhost;dbname=tienda_frutas;charset=utf8mb4', 'root', '');
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $consulta = $conexion->prepare("SELECT * FROM productos WHERE id = :id LIMIT 1");
    $consulta->execute([':id' => $id]);
    $fruta = $consulta->fetch(PDO::FETCH_ASSOC);

    //si el Id no existe en la base de datos, regresamos al index
    if (!$fruta) {
        header("Location: index.php");
        exit();
    }

} catch (PDOException $e) {
    echo"Error: " . $e->getMessage();
    die();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Editar Fruta</title>
</head>
<body>

    <div class="form-container">
        <h2>Editar Fruta: <?php echo $fruta['nombre']; ?></h2>

        <form action="actualizar.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $fruta['id']; ?>">
            <label>Nombre:</label>
            <input type="text" name="nombre" value="<?php echo $fruta['nombre']; ?>" required>
            <label>Descripcińo:</label>
            <textarea name="descripcion" required><?php echo $fruta['descripcion']; ?></textarea>
            <label>Precio:</label>
            <input type="number" name="precio" step="0.01" min="0" value="<?php echo $fruta['precio']; ?>" required>
            <label>Stock:</label>
            <input type="number" name="stock" value="<?php echo $fruta['stock']; ?>" required>
            <label>Nombre de la imagen (archivo):</label>
            <input type="text" name="imagen" value="<?php echo $fruta['imagen']; ?>">
            <button type="submit">Guardar Cambios</button>
            <a href="index.php">Cancelar</a>
        </form>    
    </div>
    
</body>
</html>
