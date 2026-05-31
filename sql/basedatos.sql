-- tabla para guardar los mensajes que llegan del formulario
CREATE TABLE IF NOT EXISTS mensajes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL,
    correo VARCHAR(120) NOT NULL,
    mensaje TEXT NOT NULL,
    fecha_envio DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- tabla para los hobbies que se muestran en el catalogo dinamico
CREATE TABLE IF NOT EXISTS hobbies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(60) NOT NULL,
    descripcion VARCHAR(255) NOT NULL,
    icono VARCHAR(20) DEFAULT ''
);

-- datos de ejemplo para que el catalogo no salga vacio
INSERT INTO hobbies (titulo, descripcion, icono) VALUES
('Programación', 'Me gusta resolver problemas de la vida real usando las diferentes tecnologias disponibles hoy en día.', 'codigo'),
('Lectura', 'Leo sobre todo posts de tecnología y algo de ciencia ficcion los fines de semana.', 'estudio'),
('Música', 'Toco guitarra y ukelele desde el colegio.', 'musica'),
('Escalada', 'Me gusta la escalada deportiva, depender de una cuerda es muy divertido.', 'deporte');
