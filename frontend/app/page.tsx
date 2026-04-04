import { Button } from '@/components/ui/button';

export default function HomePage() {
  return (
    <main className="mx-auto max-w-5xl px-6 py-20">
      <div className="rounded-2xl border border-white/10 bg-white/5 p-10 backdrop-blur">
        <p className="mb-3 text-sm text-blue-300">Laravel 12 + Sanctum + Next.js App Router</p>
        <h1 className="mb-4 text-4xl font-bold tracking-tight">AdminPro Modern Stack</h1>
        <p className="mb-8 text-slate-300">
          Base inicial con tecnologías modernas: Next.js App Router, Tailwind CSS v4 y componentes estilo shadcn/ui.
        </p>
        <div className="flex gap-3">
          <Button>Iniciar sesión</Button>
          <Button className="bg-slate-700 hover:bg-slate-600">Ver documentación</Button>
        </div>
      </div>
    </main>
  );
}
