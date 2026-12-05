# PinEat · API de Publicaciones

API REST de **PinEat** (red social gastronómica) que gestiona el contenido de la red: **publicaciones** (recetas, reseñas y eventos), **comentarios** y **likes**.

Hecha con **Laravel 8**.

## Endpoints

Todas las rutas llevan el prefijo `/api`.

### Publicaciones

| Método | Ruta | Descripción |
|---|---|---|
| GET | `/publicaciones` | Listar publicaciones |
| GET | `/publicaciones/{id}` | Ver una publicación |
| GET | `/publicaciones/personas/{persona_id}` | Publicaciones de un usuario |
| GET | `/publicaciones/contar/{personaId}` | Cantidad de publicaciones de un usuario |
| POST | `/publicaciones` | Crear publicación (con imágenes o video) |
| PUT / PATCH | `/publicaciones/{id}` | Modificar publicación |
| DELETE | `/publicaciones/{id}` | Eliminar publicación |

### Eventos y reseñas

| Método | Ruta | Descripción |
|---|---|---|
| GET | `/eventos`, `/eventos/{id}`, `/eventos/personas/{persona_id}` | Consultar eventos |
| PUT / DELETE | `/eventos/{id}` | Modificar o eliminar un evento |
| GET | `/reviews`, `/reviews/{id}`, `/reviews/personas/{persona_id}` | Consultar reseñas |
| PUT / DELETE | `/reviews/{id}` | Modificar o eliminar una reseña |

### Comentarios

| Método | Ruta | Descripción |
|---|---|---|
| GET | `/comentarios`, `/comentarios/{id}` | Consultar comentarios |
| GET | `/comentarios/personas/{persona_id}` | Comentarios de un usuario |
| GET | `/comentarios/publicaciones/{publicacion_id}` | Comentarios de una publicación |
| POST | `/comentarios` | Comentar (admite respuestas a otros comentarios) |
| PUT / PATCH / DELETE | `/comentarios/{id}` | Modificar o eliminar |

### Likes (interacciones)

| Método | Ruta | Descripción |
|---|---|---|
| GET | `/interacciones`, `/interacciones/{id}` | Consultar likes |
| GET | `/interacciones/personas/{persona_id}` | Likes de un usuario |
| GET | `/interacciones/publicaciones/{publicacion_id}` | Likes de una publicación |
| POST | `/interacciones` | Dar like |
| DELETE | `/interacciones/{id}` | Quitar like |

## Tecnologías

- PHP 8 / Laravel 8
- Form Requests para validar los datos y Policies para los permisos
- Factories y seeders con datos de prueba
- MySQL
- PHPUnit (tests de publicaciones, comentarios e interacciones)

## Instalación

```bash
composer install
cp .env.example .env        # completar los datos de la base de datos
php artisan key:generate
php artisan db:seed         # opcional: datos de prueba
php artisan serve --port=8002
```

La base de datos se crea con [pineatDB](https://github.com/garz-org/pineatDB). Las imágenes subidas se guardan en `public/imagenes/`.

## Tests

```bash
php artisan test
```

## Proyecto PinEat

Parte de un sistema de microservicios: [frontend](https://github.com/garz-org/diseno-web) · [api-usuarios](https://github.com/garz-org/api-usuarios) · [api-grupos](https://github.com/garz-org/api-grupos) · [backoffice](https://github.com/garz-org/backoffice) · [pineatDB](https://github.com/garz-org/pineatDB) · [docker](https://github.com/garz-org/docker) · [ansible](https://github.com/garz-org/ansible)

## Autores

Proyecto del grupo **GARZ**, 3.º BH de la Escuela Superior de Informática (ESI, UTU), Uruguay, 2024.

| Integrante | Rol | Trabajo principal |
|---|---|---|
| **Anna Mourelle** | Coordinadora (líder) | Infraestructura (Ansible, Docker), APIs, backoffice, frontend y base de datos |
| **Zoé Cardoso** | Sub-coordinadora | Frontend, organización del [tablero del proyecto](https://github.com/orgs/garz-org/projects/1/views/1) y plan de empresa (Formación Empresarial) |
| **Gonzalo Gaite** | Miembro | Base de datos y documentación de Análisis y Diseño de Aplicaciones |
