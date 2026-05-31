<?php
$titulo_pagina = "contacto - mi sitio personal";
include 'includes/encabezado.php';

// variables para mostrar mensajes de exito o error despues de enviar el formulario
$estado = isset($_GET['estado']) ? $_GET['estado'] : '';
$mensaje_alerta = '';
$clase_alerta = '';

if ($estado == 'ok') {
    $mensaje_alerta = 'tu mensaje fue enviado correctamente, gracias por escribir.';
    $clase_alerta = 'alerta-ok';
} else if ($estado == 'error') {
    $mensaje_alerta = 'hubo un problema al guardar el mensaje, intenta de nuevo.';
    $clase_alerta = 'alerta-error';
} else if ($estado == 'invalido') {
    $mensaje_alerta = 'por favor revisa los campos del formulario.';
    $clase_alerta = 'alerta-error';
}
?>

    <section class="bloque">
        <h2>Contacto</h2>
        <p>Si quieres dejarme un mensaje puedes usar este formulario. Los datos quedan guardados en la base de datos.</p>
    </section>

    <?php if ($mensaje_alerta != '') { ?>
        <div class="alerta <?php echo $clase_alerta; ?>">
            <?php echo $mensaje_alerta; ?>
        </div>
    <?php } ?>

    <section class="bloque">
        <form action="procesar.php" method="POST" class="formulario" novalidate>
            <div class="campo">
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre" required maxlength="80" placeholder="escribe tu nombre">
            </div>

            <div class="campo">
                <label for="correo">Email</label>
                <input type="email" id="correo" name="correo" required maxlength="120" placeholder="ejemplo@correo.com">
            </div>

            <div class="campo">
                <label for="mensaje">Mensaje</label>
                <textarea id="mensaje" name="mensaje" rows="6" required placeholder="escribe aqui tu mensaje"></textarea>
            </div>

            <div class="campo">
                <button type="submit" class="boton">Enviar mensaje</button>
            </div>
        </form>
    </section>

<?php include 'includes/pie.php'; ?>
