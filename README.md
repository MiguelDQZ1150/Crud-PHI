CRUD de Estudiantes - Laravel
Este es un proyecto técnico básico que implementa un CRUD (Crear, Leer, Actualizar, Eliminar) para la gestión de estudiantes utilizando Laravel y MySQL.

Requisitos previos
Antes de empezar, asegúrate de tener instalado en tu máquina:

PHP (versión 8.x recomendada)

Composer

MySQL / XAMPP

Pasos para la instalación local
1. Clonar el repositorio
Abre tu terminal, muévete a la carpeta donde quieras guardar el proyecto y ejecuta:

Bash
git clone https://github.com/MiguelDQZ1150/Crud-PHI.git
cd Crud-PHI
2. Configurar la Base de Datos
Crea una base de datos en tu entorno local llamada test_phi (o el nombre que prefieras).

Luego, ejecuta el siguiente script para estructurar la tabla necesaria:

SQL
CREATE TABLE estudiantes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombres_completos VARCHAR(100) NOT NULL,
    identificacion VARCHAR(20) UNIQUE NOT NULL,
    curso VARCHAR(50),
    edad INT,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL
);
Nota: Se incluyen los campos created_at y updated_at requeridos por Eloquent ORM de Laravel para el manejo de registros de tiempo.

3. Instalar dependencias de PHP
Para descargar e instalar la carpeta vendor con todas las librerías del framework, ejecuta:

Bash
composer install
4. Configurar variables de entorno
Saca una copia del archivo de ejemplo para crear tu archivo .env:

Bash
cp .env.example .env
Abre el archivo .env recién creado y ajusta los datos de conexión a tu base de datos:

Fragmento de código
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=test_phi
   DB_USERNAME=tu_usuario  (usualmente root)
   DB_PASSWORD=tu_contraseña
Genera la clave única de la aplicación ejecuntando:

Bash
   php artisan key:generate
5. Levantar el servidor
Para encender el servidor local de desarrollo, usa el comando:

Bash
php artisan serve
El proyecto estará disponible en el puerto local asignado, usualmente: [http://127.0.0.1:8000](http://127.0.0.1:8000). Al ingresar, el sistema te redirigirá automáticamente a la vista principal del CRUD en /estudiantes.
