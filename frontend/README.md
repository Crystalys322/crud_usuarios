# Frontend (Next.js App Router + Tailwind v4 + shadcn/ui)

Frontend moderno para consumir API Laravel/Sanctum.

## Stack
- Next.js App Router
- React 19
- Tailwind CSS v4
- shadcn/ui

## Crear proyecto real (en tu máquina con internet)

```bash
npx create-next-app@latest frontend --ts --app --eslint --src-dir=false --import-alias "@/*"
cd frontend
npm install
npx shadcn@latest init
```

## Variables esperadas
- `NEXT_PUBLIC_API_URL=http://localhost:8000/api`

## Rutas incluidas
- `/` landing
- `/login` login conectado al endpoint `/api/login`
- `/dashboard` panel protegido por middleware

## Nota
En este entorno no fue posible descargar paquetes externos, así que se dejó una base de estructura y componentes para arrancar rápido.
