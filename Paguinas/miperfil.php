<?php
session_start();
// Si no existe la variable de sesión, volvemos a login.php (IMPORTANTE, siempre)
if(!isset($_SESSION['usuario']))
{
header("Location:index.php");
exit;
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html lang="es">
    <head>
        <title>LIBROS - MI PERFIL</title>
		<meta charset="utf-8">
        <link rel="stylesheet" href="./css/css_miperfil.css">
    </head>
	<body class="comun">
		<?php
			$fechaHoy = getdate();
			$mesActual = $fechaHoy['mon'];
			$diaActual = $fechaHoy['mday'];
			
			@$conexion=new mysqli('localhost','root','','bdproyecto');
			$conexion->set_charset("utf8");
            if (isset($_POST['enviar'])&&!empty($_POST['contrasena']))
            {
                $contrasena= sha1($_POST['contrasena']);
                $sql = "UPDATE usuarios set contrasena='".$contrasena."' where usuario='".$_SESSION['usuario']."'";
			    $consulta = $conexion->query($sql);
            }

			$sql = "SELECT * FROM usuarios u inner join usucuenta uc on uc.usu=u.usuario where usuario='".$_SESSION['usuario']."'";

			$consulta = $conexion->query($sql);
			$filasAfectadas = $conexion->affected_rows;
			$resultado = $consulta->fetch_assoc();

			$fechaNacimiento = $resultado['nacimiento'];
			$fechaComoEntero = strtotime($fechaNacimiento);
			$mesNacimiento = date("m", $fechaComoEntero);
			$diaNacimiento = date("d", $fechaComoEntero);

			

		?>	
            <h2>MI PERFIL</h2>
            <p>       
			<ul>
				<li><u>Nombre de usuario</u>: <?php echo $resultado['usuario']; ?></li>
				<li><u>Email</u>: <?php echo $resultado['correo']; ?></li>
				<li><u>Fecha de nacimiento</u>: <?php echo $resultado['nacimiento']; ?></li>
				<li><u>Cuentas en las que estas</u>: <?php echo $filasAfectadas; ?></li>

				<?php
					while(isset($resultado))
					{
						echo "	".$resultado['nomcuen']." - <b><u>Rol</u></b>: ".$resultado['rol']."<br>";

						$resultado = $consulta->fetch_assoc();
					}
				?>

        	</ul>
            </p>
		

		<form action="miperfil.php" method="POST">
			<p>Nueva contraseña 
                <input type="password"  name="contrasena" >
		<input type="submit" name="enviar" value="Modificar contraseña">
        <?php if(isset($_POST['contrasena']) && !empty($_POST['contrasena'])) { echo "<span style='color:blue;'> Tu contraseña ha sido cambiada</span>"; } ?>
        <?php if(isset($_POST['contrasena']) && empty($_POST['contrasena'])) { echo "<span style='color:red;'> ¡Introduce una nueva contraseña!</span>"; } ?>
        </p>
		<?php
            if ($mesNacimiento==$mesActual&&$diaActual==$diaNacimiento)
            {
            	echo "<p><img src='imagenes/cumple.jpg'></p>";
            }
		?>
		
	</body>
</html>