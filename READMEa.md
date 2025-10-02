# Gestor de Tareas (Laravel)

¡Bienvenido al Gestor de Tareas!  
Este proyecto es un ejemplo de aplicación web desarrollada en Laravel que permite gestionar tareas personales con funcionalidades de CRUD (Crear, Leer, Actualizar, Eliminar) y autenticación de usuarios.

## Tecnologías utilizadas

- PHP 8.1+ / Laravel 12
- MySQL
- Bootstrap 5 (frontend responsive)
- Composer (gestor de dependencias PHP)
- Node.js / NPM (compilación de assets)

## Requisitos previos

Antes de ejecutar el proyecto, asegúrate de tener instalados:

1. XAMPP (https://www.apachefriends.org/es/index.html)
2. Composer (https://getcomposer.org/)
3. Node.js y NPM (https://nodejs.org/en/)

## Instalación del proyecto

1. Clona el repositorio en tu máquina:

git clone https://github.com/Angelo-PH/gestor-tareas.git

2. Entra a la carpeta del proyecto:

git clone https://github.com/Angelo-PH/gestor-tareas.git

3. Instala dependencias PHP con Composer:

composer install

4. Instala dependencias frontend con NPM

npm install
npm run dev

5. Copia el archivo de ejemplo de entorno y configura tu base de datos:

cp .env.example .env

Edita .env y completa los datos de tu MySQL:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestor_tareas
DB_USERNAME=root
DB_PASSWORD=

6. Genera la clave de la aplicación:

php artisan key:generate

7. Configuración de la base de datos

- Crea la base de datos gestor_tareas en phpMyAdmin o en MySQL.
- Ejecuta las migraciones para crear las tablas:
php artisan migrate

8. Ejecución del proyecto

Levanta el servidor de desarrollo de Laravel:
php artisan serve

* Tu aplicación estará disponible en: http://127.0.0.1:8000 (de manera predeterminada)
* Primero, regístrate o inicia sesión para acceder al panel de tareas.

FUNCIONALIDADES:
Registro y login de usuarios.
Crear, editar y eliminar tareas.
Cambiar estado de tareas (Pendiente / Completada).
Interfaz responsive con Bootstrap.
CRUD completo ligado a cada usuario autenticado.

NOTAS:
Para ver el proyecto en funcionamiento, solo es necesario clonar el repo, configurar .env y ejecutar migraciones.
La interfaz es responsive, por lo que se adapta a cualquier tamaño de pantalla.
Para desarrollo, se recomienda usar Laravel Sail o XAMPP como entorno local.





