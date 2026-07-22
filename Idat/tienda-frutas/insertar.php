<?php
//verificar que el form se haya enviado por el método POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    //capturar los datos del form
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];

    //si escribe nombre de la fruta, se guarda, sino se genera default.png
    $imagen = !empty($_POST['imagen']) ? $_POST['imagen'] : 'default.png';

    try {
        //conexion con la bd
        $conexion = new PDO('mysql:host=localhost;dbname=tienda_frutas;charset=utf8mb4', 'root', '');
        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        //preparamos la orden sql para insertar, siempre usando marcadores por seguridad
        $consulta = $conexion->prepare("INSERT INTO productos (nombre, descripcion, precio, stock, imagen) VALUES (:nombre, :descripcion, :precio, :stock, :imagen)");

        //ejecutamos la orden
        $consulta->execute ([
            ':nombre' => $nombre,
            ':descripcion' => $descripcion,
            ':precio' => $precio,
            ':stock' => $stock,
            ':imagen' => $imagen
        ]);

    }catch (PDOException $e) {
        echo "Error al insertar: " . $e->getMessage();
        die();
    }
}

//redirigimos de vuelta a la pag principal
header("Location: index.php");
exit();
?>