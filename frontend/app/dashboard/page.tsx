'use client';

import { useEffect, useState } from 'react';
import { apiFetch } from '@/lib/api';
import { Card } from '@/components/ui/card';

type ApiUser = {
  id: number;
  name: string;
  email: string;
};

type PaginationResponse = {
  data: ApiUser[];
};

export default function DashboardPage() {
  const [users, setUsers] = useState<ApiUser[]>([]);

  useEffect(() => {
    apiFetch<PaginationResponse>('/users')
      .then((res) => setUsers(res.data ?? []))
      .catch(() => setUsers([]));
  }, []);

  return (
    <main className="mx-auto max-w-6xl px-6 py-10">
      <h1 className="mb-6 text-3xl font-bold">Dashboard</h1>
      <div className="grid gap-4 md:grid-cols-3">
        <Card>
          <p className="text-slate-300">Usuarios cargados</p>
          <p className="text-3xl font-bold">{users.length}</p>
        </Card>
        <Card>
          <p className="text-slate-300">Estado</p>
          <p className="text-3xl font-bold text-emerald-400">Online</p>
        </Card>
        <Card>
          <p className="text-slate-300">Stack</p>
          <p className="text-lg font-semibold">Laravel 12 + Next.js</p>
        </Card>
      </div>
    </main>
  );
}
