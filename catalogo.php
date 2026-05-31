<?php
$titulo_pagina = "hobbies - mi sitio personal";
include 'includes/conexion.php';
include 'includes/encabezado.php';

// consulta para traer todos los hobbies ordenados por id
$sql = "SELECT id, titulo, descripcion, icono FROM hobbies ORDER BY id ASC";
$resultado = $conexion->query($sql);
?>

    <section class="bloque">
        <h2>Mis hobbies</h2>
        <p>Esta sección se llena automáticamente con los datos que estan en la tabla hobbies de la base de datos.</p>
    </section>

    <section class="rejilla">
        <?php
        // se valida que la consulta haya devuelto filas antes de recorrerla
        if ($resultado && $resultado->num_rows > 0) {
            while ($fila = $resultado->fetch_assoc()) {
                // se escapan los datos para evitar problemas con caracteres raros
                $titulo = htmlspecialchars($fila['titulo']);
                $descripcion = htmlspecialchars($fila['descripcion']);
                ?>
                <article class="tarjeta">
                    <h3><?php echo $titulo; ?></h3>
                    <p><?php echo $descripcion; ?></p>
                </article>
                <?php
            }
        } else {
            // mensaje por si la tabla esta vacia
            echo "<p>No hay hobbies registrados en la base de datos.</p>";
        }

        // se cierra la conexion al terminar de usarla
        $conexion->close();
        ?>
    </section>

<?php include 'includes/pie.php'; ?>
