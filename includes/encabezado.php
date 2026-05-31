<?php
$pagina_actual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($titulo_pagina) ? $titulo_pagina : 'mi sitio personal'; ?></title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header class="cabecera">
        <div class="contenedor">
            <h1 class="logo">Breidy Coox / portafolio</h1>
            <nav class="menu">
                <ul>
                    <li><a href="index.php" class="<?php echo $pagina_actual == 'index.php' ? 'activo' : ''; ?>">Inicio</a></li>
                    <li><a href="catalogo.php" class="<?php echo $pagina_actual == 'catalogo.php' ? 'activo' : ''; ?>">Hobbies</a></li>
                    <li><a href="contacto.php" class="<?php echo $pagina_actual == 'contacto.php' ? 'activo' : ''; ?>">Contacto</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main class="contenedor contenido">
