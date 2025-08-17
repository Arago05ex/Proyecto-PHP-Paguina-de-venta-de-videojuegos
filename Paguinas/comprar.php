<?php
	session_start();
	// Si no existe la variable de sesión, volvemos a login.php (IMPORTANTE, siempre)
	if(!isset($_SESSION['usuario'])||!isset($_SESSION['rol'])||($_SESSION['rol']=="user") && !isset($_SESSION['cuenta']))
	{
		header("Location:login.php");
	}
	

	
    @$conexion=new mysqli('localhost','root','','bdproyecto');
	$conexion->set_charset("utf8");
    $quitarpermisos=$_GET['quitarpermisos'];
    $sql = "SELECT * FROM usucuenta WHERE nomcuen='" . $_SESSION['cuenta'] . "' AND usu<>'" . $darpermisos . "'";
    $consulta = $conexion->query($sql);    
    $resultado = $consulta->fetch_assoc();

	if ($resultado['rol'] == 'admin' || $_SESSION['rol'] == 'creador'){
		$sql = "UPDATE usucuenta SET rol='user' where usu='".$quitarpermisos."' and nomcuen='".$_SESSION['cuenta']."'";
		$consulta = $conexion->query($sql);	
		header("Location:administrar.php");
		exit;
	}

?>