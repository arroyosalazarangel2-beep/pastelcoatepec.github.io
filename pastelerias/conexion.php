<?php
//Configuracion de parametros para XAMPP
$host = "localhost";
$user = "root";
$pass = "";
$bd = "pasteleria";

//Crear la conexion
$con = new mysqli ($host,$user,$pass,$bd);

//Verificar si la conexion fue exitosa 
if($con->connect_error){
    echo"Error en la conexion";
}else{
    echo"Conexion exitosa";
}
?>