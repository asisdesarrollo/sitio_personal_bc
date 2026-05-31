# sitio personal - actividad b1

pequeno sitio web personal hecho con html, css y php conectado a una base de datos mysql. este proyecto fue desarrollado como parte de una actividad de la materia de desarrollo web.

## descripcion

el sitio tiene tres paginas principales:

- **inicio (index.php):** muestra informacion personal y una breve presentacion.
- **hobbies (catalogo.php):** lista los hobbies cargados desde la base de datos.
- **contacto (contacto.php):** formulario que guarda los mensajes en mysql.

## tecnologias usadas

- html5
- css3
- php 7 o superior
- mysql / mariadb

## estructura del proyecto

```
sitio-personal/
├── index.php
├── catalogo.php
├── contacto.php
├── procesar.php
├── css/
│   └── estilos.css
├── img/
│   └── perfil.jpg
├── includes/
│   ├── conexion.php
│   ├── encabezado.php
│   └── pie.php
├── sql/
│   └── basedatos.sql
└── README.md
```

## instrucciones para usarlo en local

1. instalar xampp, wamp o laragon (cualquiera sirve).
2. copiar la carpeta `sitio-personal` dentro de `htdocs` (o la carpeta que use el servidor).
3. abrir phpmyadmin e importar el archivo `sql/basedatos.sql` para crear la base de datos y las tablas.
4. revisar el archivo `includes/conexion.php` y cambiar el usuario y la contrasena si es necesario.
5. abrir en el navegador la direccion `http://localhost/sitio-personal/`.

## instrucciones para subirlo a un hosting gratuito

1. crear una cuenta en un hosting como infinityfree o 000webhost.
2. crear una base de datos mysql desde el panel del hosting.
3. importar el archivo `sql/basedatos.sql` en la base de datos creada.
4. editar `includes/conexion.php` con los datos que da el hosting (servidor, usuario, clave y nombre de la base).
5. subir todos los archivos por el administrador de archivos o por ftp con filezilla.

## enlace al sitio en linea

> **nota:** aqui ira el enlace cuando el sitio este desplegado en el hosting.
>
> ejemplo: `https://misitio.infinityfreeapp.com`

## notas finales

es un proyecto sencillo pero funcional. todavia me falta mejorar varias cosas como agregar un panel para ver los mensajes recibidos desde el navegador, pero por ahora cumple con lo pedido en la actividad.
