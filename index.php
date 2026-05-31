<?php
// pagina principal con la informacion personal
$titulo_pagina = "inicio - mi sitio personal";
include 'includes/encabezado.php';
?>

    <section class="presentacion">
        <div class="foto-perfil">
            <img src="img/perfil.jpg" alt="foto de perfil" onerror="this.style.display='none'">
        </div>
        <div class="texto-presentacion">
            <h2>Hola, soy Breidy Coox</h2>
            <p class="subtitulo">Estudiante de Ingeneniería en tecnologías de la información</p>
            <p>
                Este es un pequeño sitio personal que hice como parte de una actividad de la
                universidad. La idea era practicar html, css, php y conectar todo a una base de
                datos mysql.
            </p>
        </div>
    </section>

    <section class="bloque">
        <h3>Sobre mí</h3>
        <p>
            Actualmente estudio Ingeneniería en tecnologías de la información y trabajo como desarrollador
            de software en una empresa. Manejo principalmente Postgresql, Python con fastApi, Flask y Django 
            para el backend y React o Angular para el frontend. 
        </p>
    </section>

    <section class="bloque">
        <h3>Qué encontrarás aquí</h3>
        <ul class="lista-info">
            <li>Una sección con algunos de mis hobbies cargados desde la base de datos.</li>
            <li>Un formulario de contacto donde puedes dejarme un mensaje.</li>
            <li>Los mensajes se guardan en mysql usando php.</li>
        </ul>
    </section>

<?php include 'includes/pie.php'; ?>
