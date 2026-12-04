# BookManager

Sistema de gestión de librería desarrollado como proyecto final individual de la asignatura Programación Web del Instituto Tecnológico de las Américas (ITLA).

## Descripción

BookManager es una aplicación web que permite administrar las tiendas y los libros registrados en una base de datos MySQL, utilizando programación orientada a objetos en PHP.

## Tecnologías utilizadas

- PHP 8.4
- MySQL
- PDO
- Bootstrap 5
- HTML5
- CSS3
- JavaScript
- Laragon
- Git y GitHub

## Funcionalidades

### Gestión de tiendas

- Registrar nuevas tiendas.
- Consultar las tiendas registradas.
- Editar los datos de las tiendas.
- Eliminar tiendas.
- Validar los campos obligatorios.

### Gestión de títulos

- Registrar nuevos libros.
- Consultar los libros registrados.
- Editar los datos de los libros.
- Eliminar libros.
- Seleccionar editoriales desde la base de datos.
- Validar los precios.

### Dashboard

- Mostrar la cantidad de tiendas, libros y editoriales.
- Navegar entre los diferentes módulos del sistema.

## Arquitectura del proyecto

El proyecto utiliza programación orientada a objetos, aplicando clases, constructores, propiedades privadas y métodos para separar la conexión, la lógica de negocio y las vistas.

- `assets/`: archivos CSS, JavaScript e imágenes.
- `config/`: configuración y conexión a la base de datos.
- `models/`: clases y métodos CRUD.
- `views/`: interfaces de tiendas y títulos.
- `includes/`: componentes compartidos de la interfaz.
- `index.php`: página principal del sistema.

## Seguridad

Se utiliza PDO con sentencias preparadas para las operaciones de la base de datos. Las credenciales de conexión se almacenan en un archivo privado excluido del repositorio mediante `.gitignore`.

## Instalación local

1. Clonar o descargar el repositorio.
2. Colocar el proyecto en la carpeta `www` de Laragon.
3. Iniciar Apache y MySQL.
4. Crear la base de datos `dblibreria`.
5. Importar el archivo SQL proporcionado para el proyecto.
6. Copiar `config/database.example.php` como `config/database.local.php`.
7. Configurar las credenciales de MySQL.
8. Acceder a `http://localhost/bookmanager/`.

## Publicación

Servidor remoto: InfinityFree.

URL pública: Pendiente de publicación.

## Autor

Matrícula: 20241606

Instituto Tecnológico de las Américas (ITLA).

Proyecto Final de Programación Web — 2026.

## Publicación del proyecto

BookManager se encuentra publicado en internet mediante el servicio de alojamiento web TinkerHost.

### Acceso al sistema

[Acceder a BookManager](https://bookmanager20241606.thsite.top/)

### Tecnologías utilizadas para el despliegue

- TinkerHost: alojamiento web.
- PHP: procesamiento del lado del servidor.
- MySQL: base de datos remota.
- phpMyAdmin: administración e importación de la base de datos.
- FileZilla: transferencia de archivos mediante FTP.
- GitHub: control de versiones del proyecto.

El sistema permite gestionar las tiendas y los títulos registrados en la librería desde un navegador web, sin necesidad de instalar Laragon en el equipo del usuario.