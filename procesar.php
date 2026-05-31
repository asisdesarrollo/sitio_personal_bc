<?php
// archivo que recibe los datos del formulario de contacto

include 'includes/conexion.php';

// solo se permite acceder por metodo post, si entran directo se redirige
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: contacto.php");
    exit;
}

// se limpian los datos recibidos para quitar espacios y posibles etiquetas
$nombre  = trim($_POST['nombre'] ?? '');
$correo  = trim($_POST['correo'] ?? '');
$mensaje = trim($_POST['mensaje'] ?? '');

// se eliminan etiquetas html por seguridad
$nombre  = strip_tags($nombre);
$mensaje = strip_tags($mensaje);

// validaciones basicas del lado del servidor
$errores = false;

if ($nombre == '' || strlen($nombre) > 80) {
    $errores = true;
}

// se valida el correo con filter_var que ya viene en php
if ($correo == '' || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    $errores = true;
}

if ($mensaje == '' || strlen($mensaje) < 5) {
    $errores = true;
}

// si algo esta mal se devuelve al formulario con mensaje de error
if ($errores) {
    header("Location: contacto.php?estado=invalido");
    exit;
}

// se usa consulta preparada para evitar inyeccion sql
$sql = "INSERT INTO mensajes (nombre, correo, mensaje) VALUES (?, ?, ?)";
$stmt = $conexion->prepare($sql);

if ($stmt === false) {
    // si falla al preparar la consulta se redirige con error
    header("Location: contacto.php?estado=error");
    exit;
}

$stmt->bind_param("sss", $nombre, $correo, $mensaje);
$ejecutado = $stmt->execute();

$stmt->close();
$conexion->close();

// segun el resultado se redirige con el estado correspondiente
if ($ejecutado) {
    header("Location: contacto.php?estado=ok");
} else {
    header("Location: contacto.php?estado=error");
}
exit;
?>
