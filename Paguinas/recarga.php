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
        <title>Recarga</title>
		<meta charset="utf-8">
		<link rel="stylesheet" href="./css/css_cuentas.css">
		
    </head>
	<body class="comun">

        <?php
        
            ?>
            <script>
			parent.document.location = parent.document.location;
		</script>
        </body>
</html>