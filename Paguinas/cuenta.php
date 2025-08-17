<?php
session_start();
// Si no existe la variable de sesión, volvemos a login.php (IMPORTANTE, siempre)
if(!isset($_SESSION['usuario']) && !isset($_SESSION['cuenta']))
{
header("Location:index.php");
exit;
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html lang="es">
    <head>
        <title>Cuenta</title>
		<meta charset="utf-8">
        <link rel="stylesheet" href="./css/css_cuenta.css">
    </head>
	<body class="comun">
    <?php
			
			@$conexion=new mysqli('localhost','root','','bdproyecto');
			$conexion->set_charset("utf8");
            $sqlusu = "SELECT * FROM usucuenta where nomcuen='".$_SESSION['cuenta']."'
             and usu<>'".$_SESSION['usuario']."'";
			$consultausu = $conexion->query($sqlusu);
			$resultadousu = $consultausu->fetch_assoc();


            $sqlju = "SELECT titjue FROM cuenjuego where nomcuenta='".$_SESSION['cuenta']."'";
			$consultaju = $conexion->query($sqlju);
			$resultadoju = $consultaju->fetch_assoc();

            $sqlsaldo = "SELECT * FROM cuentas
            where nombre='".$_SESSION['cuenta']."'";
            $consultasaldo = $conexion->query($sqlsaldo);	
			$resultadosaldo = $consultasaldo->fetch_assoc();

            $sql = "SELECT count(titjue) as jue FROM cuentas c 
			left join cuenjuego cj on cj.nomcuenta=c.nombre 
			where nomcuenta='".$_SESSION['cuenta']."'
			group by nomcuenta";
            $consulta = $conexion->query($sql);	
			$resultado = $consulta->fetch_assoc();
			

		?>	
    <h1><?php echo $_SESSION['cuenta']; ?></h1>
        <div class="container">
            <?php
                echo "<div class='section'><span class='section-title'>Rol en esta cuenta</span> <u>" . $_SESSION['rol'] . "</u></div>";
                echo "<div class='section'><span class='section-title'>Saldo actual</span> <u>" . $resultadosaldo['saldo'] . " €</u></div>";
            ?>
            <div class="section">
                <span class="section-title">Usuarios</span>
                <ul class="user-list">
                    <?php
                        echo "<li>Usuario: " . $_SESSION['usuario'] . " - Rol: " . $_SESSION['rol'] . "</li>";
                        while (isset($resultadousu)) {
                            echo "<li>Usuario: " . $resultadousu['usu'] . " - Rol: " . $resultadousu['rol'] . "</li>";
                            $resultadousu = $consultausu->fetch_assoc();
                        }
                    ?>
                </ul>
            </div>
            <?php
                if (isset($resultado)) {
                    echo "<div class='section'><span class='section-title'>Juegos - " . $resultado['jue'] . "</span></div>";
                }
            ?>
            <ul class="game-list">
                <?php
                    while (isset($resultadoju)) {
                        echo "<li><a href='verjuego.php?titulo=" . $resultadoju['titjue'] . "'>Juego: " . $resultadoju['titjue'] . "</a></li>";
                        $resultadoju = $consultaju->fetch_assoc();
                    }
                ?>
            </ul>
            <?php
                if ($_SESSION['rol'] == "admin" || $_SESSION['rol'] == "creador") {
                    echo "<div class='admin-link'><a href='administrar.php'>Administrar cuenta</a></div>";
                }
            ?>
            <div class="saldo-link">
                <a href='ingresar.php'>Ingresar saldo</a>
            </div>
        </div>
	</body>
</html>