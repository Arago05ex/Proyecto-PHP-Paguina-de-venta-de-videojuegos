<?php
	session_start();
?>
<!DOCTYPE html>
<html lang="es">
	<head>

		<meta http-equiv="Content-type" content="Text/html"; charset="utf-8" />
		<title>TITAN GAMES</title>
		<link rel="stylesheet" href="css/css_index.css">
	</head>
	
	<body>
		<div class="titulo">
			<h1>TITAN GAMES</h1>
		</div>
		<div class="superior">
		<table class="index">
			<tr>
				<td>
					<img src="Imagenes/logo.png" height="9%" width="40px">
				</td>
				<th>
					<a href="juegos.php" target="fisio" ><h2>Tienda</h2></a>
				</th>
					<?php
						// Si no existe la variable de sesión, volvemos a login.php (IMPORTANTE, siempre)
						if(!isset($_SESSION['usuario']))
						{
							echo "<th><a href='login.php'><h2>Login</h2></a></th>";
                            echo "<th><a href='Registro.php' ><h2>Registrarse</h2></a></th>";
							echo "</tr>";
							echo "</table>";
						}
						else
						{
							echo "<th><a href='crearcuenta.php' target='fisio' ><h2>Crear cuentas</h2></a></th>";
							echo "<th><a href='miscuentas.php' target='fisio' ><h2>Mis cuentas</h2></a></th>";
							echo "<th><a href='miperfil.php' target='fisio' ><h2>Mi perfil</h2></a></th>";
							
							if(isset($_SESSION['usuario'])&&isset($_SESSION['cuenta']))
							{
							echo "<th><a href='cuenta.php' target='fisio' ><h2>".$_SESSION['cuenta']."</h2></a></th>";
							}
							echo "</tr>";
							echo "</table>";
							echo "<span class='welcome'>¡Bienvenido, <b>".$_SESSION['usuario']."</b>! [<a href='logout.php' <h2>cerrar sesión</h2></a>]</span>";
							
						}
					?>
		</div>
		<div class="eleccion">
		<iframe src="juegos.php" width="90%" height="1000px"  name="fisio"></iframe>
		</div>
		<div class="inferior">

		</div>

		</body>
</html>