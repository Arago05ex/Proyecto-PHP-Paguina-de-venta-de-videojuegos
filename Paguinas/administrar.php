<?php
session_start();
// Si no existe la variable de sesión, volvemos a login.php (IMPORTANTE, siempre)
if(!isset($_SESSION['usuario'])||!isset($_SESSION['rol'])||($_SESSION['rol']=="user")||!isset($_SESSION['cuenta']))
{
header("Location:login.php");
exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>GESTIONAR USUARIOS</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="./css/css_administrar.css">
</head>
<body>
    <h1>GESTIONAR USUARIO</h1>
    <div class="container">
        <?php
        @$conexion = new mysqli('localhost', 'root', '', 'bdproyecto');
        $conexion->set_charset("utf8");
        $sql = "SELECT * FROM usucuenta WHERE nomcuen='" . $_SESSION['cuenta'] . "' AND usu<>'" . $_SESSION['usuario'] . "'";

        $consulta = $conexion->query($sql);    
        $resultado = $consulta->fetch_assoc();
        echo "<p><b>Cuenta: " . $_SESSION['cuenta'] . "</b></p>";

        while (isset($resultado)) {
            echo "<div class='user-item'>";
            if ($_SESSION['rol'] == 'admin' && $resultado['rol'] == 'user' || $_SESSION['rol'] == 'creador') {
                echo "<a href='eliminarusu.php?eliminar=" . $resultado['usu'] . "'>
                        <img src='./imagenes/botonExpulsar.png' width='20px' alt='Expulsar'>
                      </a>";
            }
            if ($resultado['rol'] == 'user') {
                echo "<a href='darpermisos.php?darpermisos=" . $resultado['usu'] . "'>
                        <img src='./imagenes/botonAscender.png' width='20px' alt='Ascender'>
                      </a>";
            }
            if ($resultado['rol'] == 'admin' && $_SESSION['rol'] == 'creador') {
                echo "<a href='quitarpermisos.php?quitarpermisos=" . $resultado['usu'] . "'>
                        <img src='./imagenes/botonDegradar.png' width='20px' alt='Degradar'>
                      </a>";
            }
            echo "<b>" . $resultado['usu'] . " - " . $resultado['rol'] . "</b>";
            echo "</div>";
            $resultado = $consulta->fetch_assoc();
        }
        ?>
        
    </div>
    <form action="agregarusu.php" method="POST">
            <p><h2>AGREGAR UN USUARIO A LA CUENTA</h2></p>
            Nombre de usuario
                <input type="text" name="usu" value="<?php if(isset($_POST['usu'])) echo $_POST['usu']; ?>">
                <?php if(isset($_POST['usu']) && empty($_POST['usu'])) { echo "<span style='color:red;'> ¡Introduce un nombre de usuario!</span>"; } ?><br>
            <p><input type="submit" name="enviar" value="Enviar"></p>
    <a href='cuenta.php' class="back-link">VOLVER</a>
    <?php
    if ($_SESSION['rol'] == 'creador'){
    echo "<a href='eliminarcuenta.php' class='back-link'>Eliminar la cuenta</a>";
    }
    ?>
</body>
</html>