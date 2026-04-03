# AdminPro MVC (PHP + MySQL + Bootstrap)

Proyecto profesional en **arquitectura MVC** con:

- Autenticación segura (login, logout, contraseñas hasheadas)
- Gestión de usuarios con relaciones a roles y departamentos
- Dashboard ejecutivo
- Formularios con protección CSRF
- Interfaz Bootstrap 5

## Estructura

```text
app/
  config/
  controllers/
  core/
  helpers/
  models/
  views/
public/
database/
```

## Instalación rápida

1. Importa la base:

```bash
mysql -u root -p < database/schema.sql
```

2. Ajusta credenciales en `app/config/config.php`.
3. Sirve la carpeta `public/` con Apache/Nginx o ejecuta local:

```bash
php -S localhost:8000 -t public
```

4. Abre:

```text
http://localhost:8000
```

## Credenciales de acceso demo

- Correo: `admin@empresa.com`
- Contraseña: `Admin123*`

## Rutas principales

- `/auth/login`
- `/dashboard`
- `/users`
- `/roles`
- `/departments`
