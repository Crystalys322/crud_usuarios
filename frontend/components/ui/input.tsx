import * as React from 'react';
import { cn } from '@/lib/utils';

type InputProps = React.InputHTMLAttributes<HTMLInputElement>;

export function Input({ className, ...props }: InputProps) {
  return (
    <input
      className={cn(
        'w-full rounded-xl border border-white/20 bg-slate-900/40 px-4 py-2 text-sm text-white placeholder:text-slate-400 outline-none ring-blue-500 transition focus:ring-2',
        className,
      )}
      {...props}
    />
  );
}
