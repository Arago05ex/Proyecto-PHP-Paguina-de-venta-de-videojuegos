<?php
session_start();

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html lang="es">
    <head>
        <title>Juegos - ORDENADOS</title>
		<meta charset="utf-8">
		<link rel="stylesheet" href="./css/css_juego.css">
		
    </head>
	<body class="comun">
		<?php

			@$conexion=new mysqli('localhost','root','','bdproyecto');
			$conexion->set_charset("utf8");
			
			if(isset($_GET['enviar']))
			{

			$camp= $_GET['camp'];
            $or= $_GET['or'];

				$sql = "SELECT * FROM juegos order by ".$camp." ".$or."";
			}
			else
			{

				$sql = "SELECT * FROM juegos";
				
			}
			
			
			$consulta = $conexion->query($sql);
				
			$resultado = $consulta->fetch_assoc();
            echo "<h2>JUEGOS</h2>";
			echo "<table class='juegostabla'><tr>";
			$con=0;
            while(isset($resultado))
            {
				echo "<td class='juegostd'><a href='verjuego.php?titulo=".$resultado['titulo']."'  ><img src='Imagenes/".$resultado['imagen']."' width='250px'><br>";
				echo $resultado['titulo']."<br>";
				echo "Precio ".$resultado['precio']."€ - Nota ".$resultado['nota']."/10</a></td>";
				$con++;
				$resultado = $consulta->fetch_assoc();
				if ($con%3==0){
				echo "</tr><tr>";
				}
			}   
            echo "</tr></table>"; 	
		?>
		
		<p><form action="Juegos.php" method="GET">
			Ordenado por 
                <select name="camp">
                    <option value="titulo" <?php if(isset($_GET['camp'])&&($_GET['camp']=="titulo")) echo "selected"; ?>>Titulo</option>
                    <option value="precio" <?php if(isset($_GET['camp'])&&($_GET['camp']=="precio")) echo "selected"; ?>>Precio</option>
					<option value="nota" <?php if(isset($_GET['camp'])&&($_GET['camp']=="nota")) echo "selected"; ?>>Nota</option>
                </select>
			 en sentido
			 	<select name="or">
                    <option value="asc" <?php if(isset($_GET['or'])&&($_GET['or']=="asc")) echo "selected"; ?> >Ascendentes</option>
                    <option value="desc" <?php if(isset($_GET['or'])&&($_GET['or']=="desc")) echo "selected"; ?>>Descendente</option>
                </select>
		<input type="submit" name="enviar" value="Ordenar"></p>
	</body>
</html>