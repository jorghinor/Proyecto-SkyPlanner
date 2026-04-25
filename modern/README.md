# SkyPlanner Modern

Migracion en curso desde Symfony 1.4 hacia Laravel 13 con PostgreSQL, JWT, Docker y Tailwind CSS.

## Estado actual

- Base Laravel creada en `modern/`
- JWT configurado con `php-open-source-saver/jwt-auth`
- Esquema inicial migrado para usuarios, proyectos, releases, sprints, historias de usuario, tareas y asignaciones usuario-proyecto
- API REST protegida con `auth:api`
- Stack Docker con `app`, `nginx`, `node` y `postgres`

## Arranque con Docker

```bash
docker compose up --build
docker compose exec app composer install
docker compose exec app php artisan migrate
```

La aplicacion web queda en `http://localhost:8080`.

## Endpoints base

- `POST /api/auth/register`
- `POST /api/auth/login`
- `GET /api/auth/me`
- `POST /api/auth/refresh`
- `POST /api/auth/logout`
- `GET|POST|PUT|DELETE /api/projects`
- `GET|POST|PUT|DELETE /api/releases`
- `GET|POST|PUT|DELETE /api/sprints`
- `GET|POST|PUT|DELETE /api/user-stories`
- `GET|POST|PUT|DELETE /api/tasks`

## Importacion de datos legacy

Configura en `.env` las variables `LEGACY_DB_*` apuntando a la base MySQL antigua y luego ejecuta:

```bash
php artisan skyplanner:import-legacy --truncate
```

El importador copia:

- `sf_guard_user -> users`
- `project -> projects`
- `userproject -> users + user_project_assignments`
- `releasee -> releases`
- `sprint -> sprints`
- `userstory -> user_stories`
- `task -> tasks`

Los usuarios legacy se importan con password aleatorio, por lo que despues hay que definir una estrategia de reseteo o migracion de credenciales.

## Siguiente fase

1. Importar datos desde la base legacy MySQL.
2. Migrar catalogos auxiliares y permisos.
3. Rehacer backlog, releases y reportes.
