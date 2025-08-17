<?php
session_start();
// Si no existe la variable de sesión, volvemos a login.php (IMPORTANTE, siempre)
if(!isset($_SESSION['usuario']) and !isset($_SESSION['cuenta']))
{
header("Location:index.php");
exit;
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html lang="es">
    <head>
        <title>Ingresar Saldo</title>
		<meta charset="utf-8">
        <link rel="stylesheet" href="./css/css_ingresar.css">
    </head>
	<body class="comun">
    <?php
			@$conexion=new mysqli('localhost','root','','bdproyecto');
			$conexion->set_charset("utf8");
            if (isset($_POST['enviar'])&&!empty($_POST['saldoadd']))
            {
                $saldoadd= $_POST['saldoadd'];
                $sql = "SELECT saldo from  cuentas where nombre='".$_SESSION['cuenta']."'";
			    $consulta = $conexion->query($sql);
                $resultado = $consulta->fetch_assoc();	
                $saldoan = $resultado['saldo'];
                $saldonew= $saldoadd + $saldoan ;
                $sql = "UPDATE cuentas set saldo='".$saldonew."' where  nombre='".$_SESSION['cuenta']."'";
			    $consulta = $conexion->query($sql);
				header("Location:cuenta.php");
				exit;
            }
		?>	
            <h2>Ingresar saldo</h2>
            <div class="container">
                <form action="ingresar.php" method="POST">
                    <p>Cantidad a ingresar</p>
                    <input type="text" name="saldoadd" placeholder="Introduce la cantidad" />
                    <?php if (isset($_POST['saldoadd']) && empty($_POST['saldoadd'])) { ?>
                        <span class="error-message">¡Introduce los euros que quieres!</span>
                    <?php } ?>
                    <br />
                    <input type="submit" name="enviar" value="Enviar" />
                </form>
            </div>

    </body>
</html>