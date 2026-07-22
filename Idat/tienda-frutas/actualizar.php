<?php
//Verificamos que los datos hayan sido enviados por el método POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    //recolección de los daotos del formulario
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $imagen = !empty($_POST['imagen']) ? $_POST['imagen'] : 'default.png';

    try {
        //conexión a la base de datos
        $conexion = new PDO('mysql:hot=localhost;dbname=tienda_frutas;charset=utf8mb4', 'root', '');
        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        //preparamoos la orden sql para actualizar el producto
        $consulta = $conexion->prepare("UPDATE productos SET nombre = :nombre, descripcion= :descripcion, precio = :precio, stock = :stock, imagen = :imagen WHERE id = :id");

        //ejecutar con los nuevos valores
        $consulta->execute([
            ':nombre' => $nombre,
            ':descripcion' => $descripcion,
            ':precio' => $precio,
            ':stock' => $stock,
            ':imagen' => $imagen,
            ':id' => $id
        ]);

    } catch (PDOException $e) {
        echo "Error al actualizar: " . $e->getMessage();
        die();
    }
}

//volvemos a la pagina principal para ver los cambios
header("Location: index.php");
exit();
?>
