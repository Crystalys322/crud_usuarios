#!/usr/bin/env bash
set -euo pipefail

echo "[1/6] Instalando Laravel 12 en backend (requiere internet)..."
composer create-project laravel/laravel backend "^12.0"

cd backend

echo "[2/6] Instalando Sanctum..."
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"

if [ -f .env ]; then
  cp .env .env.backup
fi
cp .env.example .env

php artisan key:generate
php artisan migrate

cd ..

echo "[3/6] Creando frontend Next.js App Router..."
npx create-next-app@latest frontend --ts --app --eslint --src-dir=false --import-alias "@/*" --use-npm

cd frontend

echo "[4/6] Instalando Tailwind v4 y utilidades UI..."
npm install tailwindcss @tailwindcss/postcss clsx

echo "[5/6] Inicializando shadcn/ui..."
npx shadcn@latest init -d

cd ..

echo "[6/6] Listo. Ejecuta servicios con docker compose o de forma local."
