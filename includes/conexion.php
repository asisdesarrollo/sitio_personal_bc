<?php
$servidor = "sql107.infinityfree.com";
$usuario  = "if0_42063150";
$clave    = "MySQLpassUtpl";
$basedatos = "if0_42063150_sitio_personal";

// se crea la conexion con mysqli
$conexion = new mysqli($servidor, $usuario, $clave, $basedatos);

// verificacion por si falla la conexion
if ($conexion->connect_error) {
    // si no conecta se detiene el script para no mostrar datos raros
    die("error al conectar con la base de datos: " . $conexion->connect_error);
}

// para que los acentos y enies se guarden bien
$conexion->set_charset("utf8mb4");
?>
