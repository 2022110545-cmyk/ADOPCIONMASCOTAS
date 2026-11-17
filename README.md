# Sistema de Adopción de Mascotas

Aplicación web en Laravel para que refugios registren animales en adopción, los adoptantes envíen solicitudes y los administradores gestionen las solicitudes y coordinen visitas o entrevistas.

## Roles

| Rol | Qué hace |
|---|---|
| Refugio | Registra mascotas con foto, carácter y requisitos de adopción. |
| Adoptante | Explora el catálogo, filtra por especie, raza o edad, envía solicitudes y ve el seguimiento. |
| Administrador | Gestiona solicitudes (aprobar o rechazar) y coordina visitas o entrevistas. |

## Instalación (Windows)

    composer install
    copy .env.example .env
    php artisan key:generate
    type nul > database\database.sqlite
    php artisan migrate:fresh --seed
    php artisan storage:link
    php artisan serve

Abrir http://127.0.0.1:8000

## Usuarios de prueba

Contraseña de todos: `contraseña123`

| Rol | Correo |
|---|---|
| Adoptante | adoptante1@gmail.com |
| Refugio | refugiohuanuco@gmail.com |
| Administrador | adminref@gmail.com |