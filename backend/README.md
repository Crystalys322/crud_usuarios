# Backend (Laravel 12 + Sanctum)

Este backend está preparado como base para migrar el sistema a **Laravel 12** con autenticación moderna.

## Stack
- Laravel 12
- Laravel Sanctum
- Starter kit recomendado: Jetstream (Inertia/Vue) o Breeze API + Next.js

## Arranque (cuando haya acceso a internet en tu entorno)

```bash
composer create-project laravel/laravel backend "^12.0"
cd backend
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate
```

## API objetivo
- `POST /api/login`
- `POST /api/logout`
- `GET /api/me`
- `GET /api/users`

## Nota
En este contenedor no se pudo descargar dependencias desde Packagist (403 del túnel), por eso se deja estructura y código base listos para completar en tu máquina local.
