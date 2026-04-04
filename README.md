# AdminPro MVC (PHP + MySQL + Bootstrap)

> 🚀 **Nueva ruta recomendada**: migración a stack moderno con **Laravel 12 + Next.js App Router + Tailwind CSS v4 + shadcn/ui + Sanctum**.

## Monorepo moderno (nuevo)

- `backend/` → Base Laravel 12 API (Sanctum-ready).
- `frontend/` → Base Next.js App Router con Tailwind v4 y componentes UI.

### Estado en este entorno

No fue posible descargar paquetes externos (Packagist/NPM) por restricciones de red del contenedor, por eso se dejó:
- estructura profesional de backend/frontend,
- rutas/controladores API base,
- plantilla inicial de Next.js con componentes.

En tu máquina local, con internet, podrás completar la instalación real en minutos siguiendo `backend/README.md` y `frontend/README.md`.

### Setup rápido del stack moderno

```bash
bash scripts/setup_modern_stack.sh
```

Luego:
- Backend API: `http://localhost:8000`
- Frontend Next: `http://localhost:3000`

Proyecto profesional en **arquitectura MVC** con:

- Autenticación segura (login, logout, contraseñas hasheadas)
- Gestión de usuarios con relaciones a roles y departamentos
- Dashboard ejecutivo
- Formularios con protección CSRF
- Interfaz Bootstrap 5
- UI moderna: modo oscuro/claro, iconografía Bootstrap Icons y búsqueda en vivo de usuarios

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

2. Ajusta credenciales en `app/config/config.php` (por defecto viene listo para XAMPP con Apache `8085` y MySQL `3306`).
3. Sirve la carpeta `public/` con Apache/Nginx o ejecuta local:

```text
http://localhost:8085/crud_usuarios/public
```

## Credenciales de acceso demo

- Correo: `admin@empresa.com`
- Contraseña: `Admin123*`

> Nota: el login usa `password_hash/password_verify`. Si insertas usuarios manualmente, guarda la contraseña hasheada.
> Como compatibilidad, el sistema migra automáticamente a hash cuando detecta un password en texto plano que coincide al iniciar sesión.

## Rutas principales

- `/auth/login`
- `/dashboard`
- `/users`
- `/roles`
- `/departments`

## Si te aparece "Not Found" en XAMPP

1. Verifica que el proyecto esté en: `C:/xampp/htdocs/crud_usuarios`.
2. Entra con esta URL exacta: `http://localhost:8085/crud_usuarios/public/`.
3. Asegúrate de tener habilitado `mod_rewrite` en Apache (`httpd.conf`).
4. Reinicia Apache después de cualquier cambio en `.htaccess`.
