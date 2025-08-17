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
        <title>Mis Cuentas</title>
		<meta charset="utf-8">
		<link rel="stylesheet" href="./css/css_miscuentas.css">
		
    </head>
	<body class="comun">
	
		<?php

			@$conexion=new mysqli('localhost','root','','bdproyecto');
			$conexion->set_charset("utf8");
			if(isset($_GET['cuenta']))
			{
			//Creamos la variable de sesión con su cuenta
			$sql = "SELECT * from usucuenta where usu='".$_SESSION['usuario']."' and nomcuen='".$_GET['cuenta']."'";
			$consulta = $conexion->query($sql);
			$resultado = $consulta->fetch_assoc(); 
				if (isset($resultado))
				{
					$_SESSION['cuenta'] = $_GET['cuenta'];
					$_SESSION['rol'] = $_GET['rol'];
					header("Location:recarga.php");
					exit;
				}
			}
        	if(isset($_GET['borrar']))
			{
                $_SESSION['cuenta']=NULL;
				$_SESSION['rol']=NULL;
				header("Location:recarga.php");
				exit;
				
			}

			if(isset($_GET['enviar']))
			{

			$camp= $_GET['camp'];
            $or= $_GET['or'];

			$sql = "SELECT nomcuen, rol, count(titjue) as jue, saldo FROM cuentas c 
			inner join usucuenta uc on uc.nomcuen=c.nombre 
			left join cuenjuego cj on cj.nomcuenta=c.nombre 
			where usu='".$_SESSION['usuario']."'
			group by nomcuen 
			order by ".$camp." ".$or."";
			}
			else
			{

			$sql = "SELECT nomcuen, rol, count(titjue) as jue, saldo  FROM cuentas c 
			inner join usucuenta uc on uc.nomcuen=c.nombre 
			left join cuenjuego cj on cj.nomcuenta=c.nombre 
			where usu='".$_SESSION['usuario']."'
			group by nomcuen";
				
			}

			$consulta = $conexion->query($sql);	
			$resultado = $consulta->fetch_assoc();

			//Dar la cuenta
			
			
			
			
			
            echo "<h2>Cuentas</h2>";
			while(isset($resultado)) {
				echo "
					<div class='cuenta_detalle'>
						<a href='miscuentas.php?cuenta=".$resultado['nomcuen']."&rol=".$resultado['rol']."' class='boton_cuenta'>".$resultado['nomcuen']."</a>
						<span class='caracteristicas'>
							<b>Juegos:</b> ".$resultado['jue']." - <b>Rol:</b> ".$resultado['rol']." - <b>Saldo:</b> ".$resultado['saldo']." €
						</span>
					</div>";
				$resultado = $consulta->fetch_assoc();
			}
 	
		?>

		<p><form action="miscuentas.php" method="GET">
			Ordenado por 
                <select name="camp">
                    <option value="nomcuen" <?php if(isset($_GET['camp'])&&($_GET['camp']=="nomcuen")) echo "selected"; ?>>Nombre de cuenta</option>
                    <option value="rol" <?php if(isset($_GET['camp'])&&($_GET['camp']=="rol")) echo "selected"; ?>>Tipo de rol</option>
					<option value="jue" <?php if(isset($_GET['camp'])&&($_GET['camp']=="jue")) echo "selected"; ?>>Cantidad de juegos</option>
                </select>
			 en sentido
			 	<select name="or">
                    <option value="asc" <?php if(isset($_GET['or'])&&($_GET['or']=="asc")) echo "selected"; ?> >Ascendentes</option>
                    <option value="desc" <?php if(isset($_GET['or'])&&($_GET['or']=="desc")) echo "selected"; ?>>Descendente</option>
                </select>
		<input type="submit" name="enviar" value="Ordenar">
		<?php
		if(isset($_SESSION['usuario'])&&isset($_SESSION['cuenta']))
				{
				echo "<a href='miscuentas.php?borrar=1' class='boton_cuenta'>Salir de ".$_SESSION['cuenta']."</a>";
				
				}
		?>
		</p>
	</body>
</html>