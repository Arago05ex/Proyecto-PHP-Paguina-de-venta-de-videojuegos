<?php
	session_start();
	// Si no existe la variable de sesión, volvemos a login.php (IMPORTANTE, siempre)
	if(!isset($_SESSION['usuario'])||!isset($_SESSION['rol'])||($_SESSION['rol']=="user") && !isset($_SESSION['cuenta']))
	{
		header("Location:login.php");
	}
	

	
    @$conexion=new mysqli('localhost','root','','bdproyecto');
	$conexion->set_charset("utf8");
	$eliminar=$_GET['eliminar'];
	$sql = "SELECT * FROM usucuenta WHERE nomcuen='" . $_SESSION['cuenta'] . "' AND usu<>'" . $darpermisos . "'";
    $consulta = $conexion->query($sql);    
    $resultado = $consulta->fetch_assoc();

	if ($resultado['rol'] != 'creador' || $_SESSION['rol'] == 'creador'){
		$sql = "DELETE from usucuenta where usu='".$eliminar."' and nomcuen='".$_SESSION['cuenta']."'";
		$consulta = $conexion->query($sql);	
		header("Location:administrar.php");
		exit;
	}
	if ($resultado['rol'] == 'user' || $_SESSION['rol'] == 'admin'){
		$sql = "DELETE from usucuenta where usu='".$eliminar."' and nomcuen='".$_SESSION['cuenta']."'";
		$consulta = $conexion->query($sql);	
		header("Location:administrar.php");
		exit;
	}


?>
