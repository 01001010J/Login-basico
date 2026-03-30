<?php 
session_start();

//conexion
$host = "localhost";
$user = "root";
$pass = "J@vierpetro";
$db = "logindb";
$port = 3307;

//conectar a mysql
$conn = new mysqli($host, $user, $pass, $db, $port);
if ($conn->connect_error) {
    die("error de conexion" . $conn->connect_error);
}

$usuario = $_POST["usuario"];
$clave = $_POST["clave"];

//consulta
$sql = "select * from usuarios where usuario='$usuario' AND clave=md5('$clave')";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $_SESSION["usuario"] = $usuario;
    header("location: principal.php");
    exit();
} else {
    header("location: index.php?error=usuario o contraseña incorrecta");
    exit();
}



?>