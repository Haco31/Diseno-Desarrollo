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
      // Empty
      // sirve para verifiar si una variable esta vacia
      // retorna "true" si la variable esta vacia y "false" si tiene contenido

      // isset()
      // sirve para verifiar si una variable existe y tiene un valor que no sea null.
      // retorna true si la variable existe ccon valor, y false si no existe o es null

      $autenticado = true;
      $admin = false;

      // if(verdadero){
      //   // entre si se cumple la condicion
      // }
      if($autenticado && $admin){
        // true && false = false
        echo "usuario autenticado correctamente";
      } else {
        echo "usuario no autenticado, inicia sesion";
      };
      echo "<hr>";

      // ejm if anidado
      $cliente = [
        'saldo' => 0,
        'nombre' => 'juan',
        'informacion' => [
          'tipo' => 'premium',
        ]
      ];

      var_dump(empty($cliente)); //false
      echo "<br>";

      /* if( !empty($cliente) ){
        // !false = true

        echo "el arreglo del cliente No esta vacio";

      } else {
        echo "el arreglo del cliente esta vacio";
      }; */

      /* if( !empty($cliente) ){
        // !false = true

        echo "el arreglo del cliente No esta vacio";
        echo "<br>";

        if($cliente['saldo'] > 0){
          echo "el cliente tiene saldo disponible";
        } else {
          echo "no hay saldo";
        }

      } else {
        echo "el arreglo del cliente esta vacio";
      } */

        if($cliente['saldo'] > 0){
          echo "el cliente tiene saldo disponible";

        } else if($cliente['informacion']['tipo'] === "regular"){
          echo "el cliente es Regular";

        } else {
          echo "no hay saldo";
        };     
        

        // switch
        $tecnologia = 'html';

        switch($tecnologia){
          case 'php':
            echo "PHP, un excelento lenguaje";
            break;

          case 'html':
            echo "el lenguaje de estructuras";
            break;  

          case 'javascript':
            echo "genial, el lenguuaje de la web";
            break;
        
          default:
            echo "algun lenguaje que no se cual es"  ;
            break;  

        }
        

   

      ?>
      
  </div>
</body>
</html>