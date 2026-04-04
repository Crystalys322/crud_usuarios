import './globals.css';
import type { Metadata } from 'next';

export const metadata: Metadata = {
  title: 'AdminPro Next',
  description: 'Panel moderno con Next.js + Tailwind v4 + shadcn/ui',
};

export default function RootLayout({ children }: { children: React.ReactNode }) {
  return (
    <html lang="es">
      <body>{children}</body>
    </html>
  );
}
