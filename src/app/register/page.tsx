'use client';

import Link from 'next/link';
import { useRouter } from 'next/navigation';
import { useEffect, useState } from 'react';
import { BrandLogo } from '@/components/ui/BrandLogo';

export default function RegisterPage() {
    const router = useRouter();
    const [name, setName] = useState('');
    const [email, setEmail] = useState('');
    const [phone, setPhone] = useState('');
    const [password, setPassword] = useState('');
    const [error, setError] = useState('');
    const [busy, setBusy] = useState(false);

    useEffect(() => {
        document.documentElement.classList.add('dashboard-root');
        return () => {
            document.documentElement.classList.remove('dashboard-root');
        };
    }, []);

    const handleSubmit = async (e: React.FormEvent) => {
        e.preventDefault();
        setError('');
        setBusy(true);
        try {
            const res = await fetch('/api/auth/register', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ name, email, phone: phone || null, password }),
            });
            const data = await res.json();
            if (!res.ok) {
                setError(data.error || 'Gagal mendaftar.');
                return;
            }
            router.push(data.redirectTo || '/dashboard');
            router.refresh();
        } finally {
            setBusy(false);
        }
    };

    return (
        <div className="ui-shell-dashboard full-lvh safe-pt safe-pb flex items-center justify-center px-4 py-12">
            <div className="ui-card w-full max-w-md p-7 sm:p-8">
                <div className="mb-6 text-center">
                    <Link href="/" className="inline-flex">
                        <BrandLogo variant="crimson" size="md" />
                    </Link>
                    <h1 className="mt-4 text-xl font-semibold text-cocoa-900">Buat Akun Gratis</h1>
                    <p className="mt-1 text-xs text-cocoa-500">Mulai susun undangan dulu, bayar saat siap dikirim.</p>
                </div>

                {error && (
                    <div className="mb-4 rounded-xl bg-red-50 px-4 py-3 text-xs font-medium text-red-800">{error}</div>
                )}

                <form onSubmit={handleSubmit} className="space-y-4">
                    <div>
                        <label htmlFor="name" className="ui-label">Nama Lengkap</label>
                        <input id="name" type="text" value={name} onChange={(e) => setName(e.target.value)} required className="ui-input mt-1.5" placeholder="Raka Pratama" />
                    </div>
                    <div>
                        <label htmlFor="email" className="ui-label">Email</label>
                        <input id="email" type="email" value={email} onChange={(e) => setEmail(e.target.value)} required className="ui-input mt-1.5" placeholder="nama@email.com" />
                    </div>
                    <div>
                        <label htmlFor="phone" className="ui-label">Nomor WhatsApp (opsional)</label>
                        <input id="phone" type="text" value={phone} onChange={(e) => setPhone(e.target.value)} className="ui-input mt-1.5" placeholder="081234567890" />
                    </div>
                    <div>
                        <label htmlFor="password" className="ui-label">Kata Sandi</label>
                        <input id="password" type="password" value={password} onChange={(e) => setPassword(e.target.value)} required minLength={8} className="ui-input mt-1.5" placeholder="Minimal 8 karakter" />
                    </div>
                    <button type="submit" disabled={busy} className="ui-btn ui-btn-primary ui-btn-md w-full">
                        {busy ? 'Mendaftar...' : 'Daftar Sekarang'}
                    </button>
                </form>

                <p className="mt-6 text-center text-xs text-cocoa-500">
                    Sudah punya akun?{' '}
                    <Link href="/login" className="font-semibold text-crimson-700 underline underline-offset-4">
                        Masuk
                    </Link>
                </p>
            </div>
        </div>
    );
}
