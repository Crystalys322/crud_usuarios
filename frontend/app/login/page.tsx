'use client';

import { FormEvent, useState } from 'react';
import { useRouter } from 'next/navigation';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Card } from '@/components/ui/card';
import { apiFetch } from '@/lib/api';

export default function LoginPage() {
  const router = useRouter();
  const [email, setEmail] = useState('admin@empresa.com');
  const [password, setPassword] = useState('Admin123*');
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');

  async function onSubmit(event: FormEvent) {
    event.preventDefault();
    setLoading(true);
    setError('');

    try {
      const data = await apiFetch<{ token: string }>('/login', {
        method: 'POST',
        body: JSON.stringify({ email, password }),
      });

      localStorage.setItem('token', data.token);
      document.cookie = `adminpro_token=${data.token}; path=/`;
      router.push('/dashboard');
    } catch {
      setError('No se pudo iniciar sesión. Verifica credenciales y API.');
    } finally {
      setLoading(false);
    }
  }

  return (
    <main className="mx-auto flex min-h-screen max-w-md items-center px-6 py-10">
      <Card className="w-full">
        <h1 className="mb-2 text-2xl font-bold">Iniciar sesión</h1>
        <p className="mb-6 text-sm text-slate-300">AdminPro · Laravel 12 + Next.js</p>

        <form onSubmit={onSubmit} className="space-y-4">
          <Input type="email" value={email} onChange={(e) => setEmail(e.target.value)} placeholder="Correo" required />
          <Input type="password" value={password} onChange={(e) => setPassword(e.target.value)} placeholder="Contraseña" required />
          {error ? <p className="text-sm text-rose-400">{error}</p> : null}
          <Button className="w-full" disabled={loading}>{loading ? 'Ingresando...' : 'Entrar'}</Button>
        </form>
      </Card>
    </main>
  );
}
