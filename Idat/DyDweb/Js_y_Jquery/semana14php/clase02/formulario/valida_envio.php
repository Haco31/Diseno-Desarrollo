<?php 

  // $_SERVER: Es una variable global que php crea automaticamente y contiene informacion sobre el servidor y la solitud actual: url, metodo usado, la ip del usuario, etc.
  // $_SERVER["REQUEST_METHOD"]: estamos accediendo al metodo de envio para ccomprobar si lo estamos enviando mediante get o post.

  // if($_SERVER["REQUEST_METHOD"] == "POST" ){
  //   echo "se enviaron por POST";

  // } else{
  //   echo "se enviaron por GET";
  // }

?>

<?php
    // isset()
    // sirve para verifiar si una variable existe y tiene un valor que no sea null.
    // retorna true si la variable existe con valor, y false si no existe o es null
  // print_r($_POST);

  if(isset($_POST["submit"])){
    // verifica si el valor "submit" existe dentro del array $_POST
    echo "se han enviado los datos correctamente" . "<br>";
    print_r($_POST["submit"]);
  }

?>