<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="css/style.css">
  <title>Document</title>
</head>
<body>
  <h1>Desarrollo web</h1>
  <h2>metodos de arreglos</h2>
  <div class="resultados">
    <?php 
      echo "<br>";
      
      // multiplos 3 imprimir fizz
      // multiplos 5 imprimir buzz
      // multiplos 3 y 5 imprimir fizz buzz

      for($i = 1; $i <= 50; $i++){
        if($i % 3 === 0 && $i % 5 === 0){
          echo $i . " - fizz buzz";
          echo "<br>";

        } else if ($i % 3 === 0){
          echo $i . " - fizz";
          echo "<br>";

        } else if ($i % 5 === 0){
          echo $i . " - buzz";
          echo "<br>";
        }
        else {
          echo $i;
          echo "<br>";
        }

      }
      echo "<hr>";

      // for Each
      $clientes = ["pedro", "juan", "karen"];

      foreach($clientes as $cliente){
        echo $cliente . "<br>";
      }
   
      // numero de elementos
      echo sizeof($clientes);
      echo "<br>";
      echo "<hr>";

      $usuarios = [
        'saldo' => 200,
        'nombre' => 'juan',
        'tipo' => 'premium',
      ];

      foreach( $usuarios as $usuario){
        echo $usuario . "<br>";
      };

      $productos = [
        [
          'nombre' => "tablet",
          'precio' => 200,
          'disponible' => true
        ],
        [
          'nombre' => "tv 24 ",
          'precio' => 300,
          'disponible' => true
        ],
        [
          'nombre' => "monitor",
          'precio' => 400,
          'disponible' => false
        ],
      ];

      foreach($productos as $producto){
        echo "<pre>";
        var_dump($producto);
        echo "</pre>";
      }

      foreach($productos as $producto){ ?>
        <li>
          <p>Producto: <?php echo $producto['nombre']; ?>  </p>
          <p>Precio: <?php echo $producto['precio']; ?> </p>
          <p>Disponible</p>
        </li>
      
      <?php } ?>  
      

    

      
  </div>
</body>
</html>