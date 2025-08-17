<html leng="es">
    <head>
        <title>TITAN GAMES - REGISTROS</title>
        <meta charset="utf-8">
        <link rel="stylesheet" href="./css/css_registro.css">
    </head>
    <body>
        <?php
        @$conexion=new mysqli('localhost','root','','bdproyecto');
        $conexion->set_charset("utf8");
        if (isset($_POST['enviar'])&&!empty($_POST['usuario'])&&!empty($_POST['contra'])&&!empty($_POST['mail'])&&!empty($_POST['fnac'])){
            $usuario= $_POST['usuario'];
            $contra= sha1($_POST['contra']);
            $mail= $_POST['mail'];
            $fnac= $_POST['fnac'];
            

            $sql = "SELECT * FROM usuarios WHERE usuario='".$usuario."'";
            $consulta = $conexion->query($sql);

            //Si existe el usuario le negamos el registro
            $resultado = $consulta->fetch_assoc();
            if(isset($resultado)){
            echo "<span style='color:red;'> ¡El nombre de usuario esta en uso!</span>";
            }
            else{
			$sql="INSERT INTO usuarios (usuario, contrasena, correo, nacimiento) VALUES ('".$usuario."','".$contra."','".$mail."','".$fnac."')";
			$consulta=$conexion->query($sql);
            header("Location:login.php"); 
            exit;
            }

        }
        ?>

            <form action="registro.php" method="POST">
            <p><h2>TITAN GAMES - REGISTROS</h2></p>
            Nombre de usuario
                <input type="text" name="usuario" value="<?php if(isset($_POST['usuario'])) echo $_POST['usuario']; ?>">
                <?php if(isset($_POST['usuario']) && empty($_POST['usuario'])) { echo "<span style='color:red;'> ¡Introduce un nombre de usuario!</span>"; } ?><br>

            Contraseña
                <input type="password" name="contra" value="<?php if(isset($_POST['contra'])) echo $_POST['contra']; ?>">
                <?php if(isset($_POST['contra']) && empty($_POST['contra'])) { echo "<span style='color:red;'> ¡Introduce una contraseña!</span>"; } ?><br>

            Email
                <input type="text" name="mail" value="<?php if(isset($_POST['mail'])) echo $_POST['mail']; ?>">
                <?php if(isset($_POST['mail']) && empty($_POST['mail'])) { echo "<span style='color:red;'> ¡Introduce tu email!</span>"; } ?><br>

           Fecha de nacimiento
                <input type="date" name="fnac" value="<?php if(isset($_POST['fnac'])) echo $_POST['fnac']; ?>">
                <?php if(isset($_POST['fnac']) && empty($_POST['fnac'])) { echo "<span style='color:red;'> ¡Introduce tu fecha de nacimiento!</span>"; } ?><br>

            
            

            <p><input type="submit" name="enviar" value="Enviar"></p>
        <a href='login.php'><u>YA TENGO CUENTA</u></a>
    </body>
</html>