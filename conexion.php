<?php
function conexion(){
$host = "localhost";
$user = "root";
$pass = ""; 

$db = "empresa";









  $connect = mysqli_connect($host, $user, $pass, $db);

  mysqli_select_db($connect, $db);

  return $connect;
}

?>