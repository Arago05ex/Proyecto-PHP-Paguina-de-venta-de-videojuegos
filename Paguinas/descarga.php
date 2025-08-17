<?php
// Si no existe la variable de sesión, volvemos a login.php (IMPORTANTE, siempre)
$titulo=$_GET['titulo'];

// Selecciona el tipo de archivo reglativo de MIME
header("Content-Type: text/plain");

// El nombre que tendra cuando se descarge
header("Content-Disposition: attachment; filename='".$titulo.".txt'");

// El archivo a descargar
readfile("./Juegos/".$titulo.".txt");
?>