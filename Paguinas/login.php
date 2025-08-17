<?php
session_start();
if(isset($_POST['enviar']) && !empty($_POST['usuario']) && !empty($_POST['contrasena']))
{

//El usuario acaba de intentar conectarse
$usuario = $_POST['usuario'];
$contrasena = sha1($_POST['contrasena']); //cifrado

//Conectamos con la BD y buscamos ese usuario y contraseña
@$conexion = new mysqli('localhost','root','','bdproyecto');
$conexion->set_charset('utf8');
$sql = "SELECT * FROM usuarios WHERE usuario='".$usuario."' AND contrasena='".$contrasena."'";
$consulta = $conexion->query($sql);

//Si existe un usuario así, es que las credenciales son correctas
$resultado = $consulta->fetch_assoc();
if(isset($resultado))
{
//Creamos la variable de sesión con su nombre. SESIÓN INICIADA
$_SESSION['usuario'] = $resultado['usuario'];
// Lo mandamos "de una patada" adentro
header("Location:index.php");
exit;
}
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<title>TITAN GAMES - LOGIN</title>
<meta charset="utf-8">
<link rel="stylesheet" href="./css/css_login.css">
</head>
<body>

<?php
if(isset($_SESSION['usuario']))
{
//Si alguien ya logueado intenta volver al login (sin hacer logout) le devolvemos a la portada.

header("Location:index.php");
exit;
}
else
{
?>
<form action="login.php" method="POST">
<h1>LOGIN</h1>
            Usuario
                <input type="text" name="usuario" value="<?php if(isset($_POST['usuario'])) echo $_POST['usuario']; ?>">
                <?php if(isset($_POST['usuario']) && empty($_POST['usuario'])) { echo "<span style='color:red;'> ¡Introduce nombre de usuario!</span>"; } ?><br>
            Contraseña
                <input type="password" name="contrasena" value="<?php if(isset($_POST['contrasena'])) echo $_POST['contrasena']; ?>">
                <?php if(isset($_POST['contrasena']) && empty($_POST['contrasena'])) { echo "<span style='color:red;'> ¡Introduce tu contraseña!</span>"; } ?><br>
                <input type="submit" name="enviar" value="Enviar">
            
<?php
}
if(isset($usuario)) {
echo "<p style='color:red'>Usuario y contraseña incorrectos</p>"; // El usuario ha intentado conectarse y no lo ha conseguusuo
}
else {
echo "<p style='color:blue'>Introduzca sus datos para entrar</p>"; // Todavía no ha intentado autenticarse
}
?>
¿Aún no  tienes cuenta con nosotros? <a href='registro.php'><u>¡Regístrate!</u></a>
<p><a href='index.php'><u>VOLVER</u></a></p>
</body>
</html>