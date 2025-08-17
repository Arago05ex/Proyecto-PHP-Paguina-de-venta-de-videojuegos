<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <title>VER JUEGOS</title>
		<meta charset="utf-8">
        <link rel="stylesheet" href="./css/css_verjuego.css">
    </head>
	<body>
		<?php

			@$conexion=new mysqli('localhost','root','','bdproyecto');
			$conexion->set_charset("utf8");
			$titulo= $_GET['titulo'];

			$sql = "SELECT * FROM juegos where titulo='".$titulo."'";
			$consulta = $conexion->query($sql);
			$resultado = $consulta->fetch_assoc();		
		?>
		
		<h1><?php echo $resultado['titulo']; ?></h1>


        <p>
            
            <img src="<?php echo "./Imagenes/".$resultado['imagen'];?>">
        </p> 
        <p>       
			<ul>
				<li><u>Titulo</u>: <?php echo $resultado['titulo']; ?></li>
				<li><u>Precio</u>: <?php echo $resultado['precio']; ?> €</li>
				<li><u>Nota</u>: <?php echo $resultado['nota']; ?>/10</li>
				<li><u>Descripcion</u>: <?php echo $resultado['descripcion']; ?></li>
            </ul>
        </p>
        <p>
        <?php
            if (isset($_SESSION['cuenta']))
            {
                $sql = "SELECT * FROM juegos j inner join cuenjuego cj on cj.titjue=j.titulo where titulo='".$titulo."' and nomcuenta='".$_SESSION['cuenta']."'";
			    $consulta = $conexion->query($sql);
                $resultado = $consulta->fetch_assoc();
                if (isset($resultado))
                {
                    echo "<a href='descarga.php?titulo=".$resultado['titulo']."' >Descargar</a>";
                }
                else
                {
                    echo "<a href='comprar.php?titulo=".$titulo."' >Comprar</a>";
                }
            }
        ?>
        
		<a href="juegos.php">VOLVER</a></p>
			
	</body>
</html>