<?php 
session_start();

//si el usuario no esta logueado, enviarlo al loguin
if (!isset($_SESSION['usuario'])) {
    header('location:index.php');
    exit();
}

//cerrar sesion
if (isset($_GET['salir'])) {
    session_destroy();
    header('location:index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagina principal</title>
</head>
<body>
    <h2>bienvenido <?php echo $_SESSION['usuario'];?></h2>    
    <a href="principal.php?salir=1">cerrar sesion</a>

</body>
</html>
