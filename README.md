# Sistema de Adopción de Mascotas

Aplicación web desarrollada en Laravel para gestionar el proceso de adopción de mascotas. Permite que los refugios registren animales en adopción, los adoptantes envíen solicitudes y los administradores gestionen las solicitudes y coordinen visitas o entrevistas.

## Roles del sistema

| Rol | Funcionalidades |
|---|---|
| Refugio | Registra y administra mascotas, incluyendo fotografías, carácter y requisitos de adopción. |
| Adoptante | Explora el catálogo, filtra mascotas por especie, raza o edad, envía solicitudes y consulta su seguimiento. |
| Administrador | Gestiona solicitudes de adopción, aprueba o rechaza solicitudes y coordina visitas o entrevistas. |

## Instalación (Windows)

1. Instalar las dependencias:

   composer install

2. Crear el archivo de configuración:

   copy .env.example .env

3. Generar la clave de la aplicación:

   php artisan key:generate

4. Crear la base de datos SQLite:

   type nul > database\database.sqlite

5. Ejecutar las migraciones y los datos de prueba:

   php artisan migrate:fresh --seed

6. Crear el enlace de almacenamiento:

   php artisan storage:link

7. Iniciar el servidor:

   php artisan serve

Abrir en el navegador: http://127.0.0.1:8000

## Usuarios de prueba

Todos los usuarios utilizan la misma contraseña:

**Contraseña:** `contraseña123`

| Rol | Correo electrónico | Contraseña |
|---|---|---|
| Adoptante | adoptante1@gmail.com | contraseña123 |
| Refugio | refugiohuanuco@gmail.com | contraseña123 |
| Administrador | adminref@gmail.com | contraseña123 |

## Video de presentación

[Ver video de presentación del proyecto en Google Drive](https://drive.google.com/drive/folders/1eEEOr9BytGikIs2wdniCY6yCqpmY8S8K?usp=sharing)
