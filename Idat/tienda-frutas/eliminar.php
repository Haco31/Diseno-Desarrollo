<?php
//Verificar si realmente viene un ID por la URL

if (isset($_GET['id'])) {
    $id_a_eliminar = $_GET['id'];

    try {
        //conexión con la BD
        $conexion = new PDO('mysql:host=localhost;dbname=tienda_frutas;charset=utf8mb4', 'root', '');
        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        //se perapara la orden para eliminar.
        $consulta = $conexion->prepare("DELETE FROM productos WHERE id = :id");

        //se ejecuta la orden pasando el id real
        $consulta->execute([':id' => $id_a_eliminar]);

    } catch (PDOException $e) {
        echo "Error al eliminar: " . $e->getMessage();
        die();
    }
}

//redirigimos al usuario de vuelta a la pagina princupal para que vea los cambios
header("Location: index.php");
exit();
?>