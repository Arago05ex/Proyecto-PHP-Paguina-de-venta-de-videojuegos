<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html lang="es">
    <head>
        <title>REINICIAR BD</title>
		<meta charset="utf-8">
    </head>
	<body>
		<?php
		if(isset($_POST['eliminarUsuarios']))
		{
            @$conexion=new mysqli('localhost','root','','bdproyecto');
			$conexion->set_charset("utf8");
            $sql="DELETE from usuarios";
			$consulta = $conexion->query($sql);
		}
		if(isset($_POST['insertarUsuarios']))
		{
			@$conexion=new mysqli('localhost','root','','bdproyecto');
			$conexion->set_charset("utf8");
            $sql="INSERT INTO usuarios (usuario, contrasena, correo, nacimiento) VALUES
						('creador', '".sha1('1234')."', 'creador@example.com', '1995-04-20'),
                        ('admin', '".sha1('1234')."', 'admin@example.com', '1995-04-20'),
                        ('usu', '".sha1('1234')."', 'usu@example.com', '1995-04-20'),
                        ('victor', '".sha1('victor123')."', 'victor@example.com', '1990-07-15'),
                        ('carlos', '".sha1('carlospass')."', 'carlos@example.com', '1988-09-05'),
                        ('alejandra_l', '".sha1('alejandra_pass')."', 'alejandra@example.com', '2010-12-01'),
                        ('fernando', '".sha1('fer1234')."', 'fernando@example.com', '1993-06-10')";
			$consulta = $conexion->query($sql);
		}
		if(isset($_POST['eliminarCuentas']))
		{
			@$conexion=new mysqli('localhost','root','','bdproyecto');
			$conexion->set_charset("utf8");
            $sql="DELETE from cuentas";
			$consulta = $conexion->query($sql);
		}
		if(isset($_POST['insertarCuentas']))
		{
			@$conexion=new mysqli('localhost','root','','bdproyecto');
			$conexion->set_charset("utf8");
            $sql="INSERT INTO cuentas (nombre, saldo) VALUES
                        ('cuenta_prueba', 500.00),
                        ('Palominos', 25.00),
                        ('Victor y Carlos', 50.00),
                        ('Los Durums', 300.00)";
			$consulta = $conexion->query($sql);
		}
		if(isset($_POST['eliminarJuegos']))
		{
			@$conexion=new mysqli('localhost','root','','bdproyecto');
			$conexion->set_charset("utf8");
            $sql="DELETE from juegos";
			$consulta = $conexion->query($sql);
		}
		if(isset($_POST['insertarJuegos']))
		{
			
			@$conexion=new mysqli('localhost','root','','bdproyecto');
			$conexion->set_charset("utf8");
            $sql="INSERT INTO juegos (titulo, precio, descripcion, nota, imagen) VALUES
                        ('Minecraft', 20.00, 'Juego de construcción y aventura en mundo abierto.', '7','Minecraft.jpg'),
                        ('FIFA 23', 60.00, 'Juego de fútbol con equipos y ligas internacionales.','7','FIFA 23.jpg'),
                        ('The Witcher 3', 40.00, 'RPG de fantasía y mundo abierto con una historia inmersiva.','7','The Witcher 3.jpg'),
                        ('Among Us', 5.00, 'Juego multijugador de deducción social.','7','Among Us.jpg'),
						('Balatro', 2.50, 'Juego roguelike de construcción de mazos de cartas.','7','Balatro.jpg'),
                        ('Cyberpunk 2077', 50.00, 'RPG futurista en una ciudad distópica.','7','Cyberpunk 2077.jpg')";
			$consulta = $conexion->query($sql);

		}
        if(isset($_POST['eliminarRelacionUsucuen']))
		{
			@$conexion=new mysqli('localhost','root','','bdproyecto');
			$conexion->set_charset("utf8");
            $sql="DELETE from usucuenta";
			$consulta = $conexion->query($sql);
		}
		if(isset($_POST['insertarRelacionUsucuen']))
		{
			
			@$conexion=new mysqli('localhost','root','','bdproyecto');
			$conexion->set_charset("utf8");
            $sql="INSERT INTO usucuenta (usu, nomcuen, rol) VALUES
						('creador', 'cuenta_prueba', 'creador'),
                        ('admin', 'cuenta_prueba', 'admin'),
                        ('usu', 'cuenta_prueba', 'user'),
                        ('victor', 'Victor y Carlos', 'creador'),
                        ('carlos', 'Victor y Carlos', 'user'),
                        ('victor', 'Palominos', 'admin'),
                        ('carlos', 'Palominos', 'creador'),
                        ('alejandra_l', 'Palominos', 'user'),
                        ('victor', 'Los Durums', 'user'),
                        ('carlos', 'Los Durums', 'admin'),
                        ('fernando', 'Los Durums', 'creador')";
			$consulta = $conexion->query($sql);

		}
        if(isset($_POST['eliminarRelacionCuenJuego']))
		{
			@$conexion=new mysqli('localhost','root','','bdproyecto');
			$conexion->set_charset("utf8");
            $sql="DELETE from cuenjuego";
			$consulta = $conexion->query($sql);
		}
		if(isset($_POST['insertarRelacionCuenJuego']))
		{
			
			@$conexion=new mysqli('localhost','root','','bdproyecto');
			$conexion->set_charset("utf8");
            $sql="INSERT INTO cuenjuego (titjue, nomcuenta) VALUES
                        ('Minecraft', 'cuenta_prueba'),
						('Cyberpunk 2077', 'cuenta_prueba'),
						('The Witcher 3', 'cuenta_prueba'),
                        ('FIFA 23', 'Palominos'),
						('Among Us', 'Palominos'),
                        ('The Witcher 3', 'Los Durums')";
			$consulta = $conexion->query($sql);

		}
		?>
	
		<h2>ARCHIVO PARA REINICIAR LA BD</h2>
		<h3>Este archivo lo podrás usar, mientras estás haciendo ejercicios, para<br>
		reiniciar las tablas si te equivocas (o para volver a la situación inicial)</h3>
		<form name="formulario" action="reiniciarBD.php" method="post">
			<input type="submit" name="eliminarUsuarios" value="ELIMINAR todos los Usuarios">
			<input type="submit" name="insertarUsuarios" value="INSERTAR 5 Usuarios de prueba"> <br><br>
			<input type="submit" name="eliminarCuentas" value="ELIMINAR todos los Cuentas">
			<input type="submit" name="insertarCuentas" value="INSERTAR 3 Cuentas de prueba"><br><br>
			<input type="submit" name="eliminarJuegos" value="ELIMINAR todos los USUARIO">
			<input type="submit" name="insertarJuegos" value="INSERTAR 5 Juegos de prueba"><br><br>
            <input type="submit" name="eliminarRelacionUsucuen" value="ELIMINAR todas las relaciones entre Usuarios y Cuentas">
			<input type="submit" name="insertarRelacionUsucuen" value="INSERTAR 6 relaciones entre Usuarios y Cuentas de prueba"><br><br>
            <input type="submit" name="eliminarRelacionCuenJuego" value="ELIMINAR todas las  relaciones entre Cuentas y Juegos">
			<input type="submit" name="insertarRelacionCuenJuego" value="INSERTAR 3  relaciones entre Cuentas y Juegos de prueba">
		</form>
		
		<?php
			
			if(isset($_POST['eliminarUsuarios'])) { echo "<h3 style='color: red;'>Se han eliminado todas las filas de la tabla Usuarios</h3>"; }
			if(isset($_POST['insertarUsuarios'])) { echo "<h3 style='color: blue;'>Se han insertado 5 Usuarios de prueba</h3>"; }
			if(isset($_POST['eliminarCuentas'])) { echo "<h3 style='color: red;'>Se han eliminado todas las filas de la tabla Cuentas</h3>"; }
			if(isset($_POST['insertarCuentas'])) { echo "<h3 style='color: blue;'>Se han insertado 10 Cuentas de prueba</h3>"; }
			if(isset($_POST['eliminarJuegos'])) { echo "<h3 style='color: red;'>Se han eliminado todas las filas de la tabla Juegos</h3>"; }
			if(isset($_POST['insertarJuegos'])) { echo "<h3 style='color: blue;'>Se han insertado 3 Juegos de prueba</h3>"; }
            if(isset($_POST['eliminarRelacionUsucuen'])) { echo "<h3 style='color: red;'>Se han eliminado todas las relaciones entre Usuarios y Cuentas</h3>"; }
			if(isset($_POST['insertarRelacionUsucuen'])) { echo "<h3 style='color: blue;'>Se han insertado 3 relaciones entre Usuarios y Cuentas de prueba</h3>"; }
            if(isset($_POST['eliminarRelacionCuenJuego'])) { echo "<h3 style='color: red;'>Se han eliminado todas las  relaciones entre Cuentas y Juegos</h3>"; }
			if(isset($_POST['insertarRelacionCuenJuego'])) { echo "<h3 style='color: blue;'>Se han insertado 3 relaciones entre Cuentas y Juegos de prueba</h3>"; }
		?>
	</body>
</html>