'use client';

import Link from 'next/link';
import { usePathname, useRouter } from 'next/navigation';
import { useEffect, useState } from 'react';
import { BrandLogo } from '@/components/ui/BrandLogo';

interface DashboardShellProps {
    title: string;
    area: 'admin' | 'customer';
    user: { name: string; email: string; role: 'admin' | 'customer' };
    unreadChatCount: number;
    pendingPaymentsCount?: number;
    children: React.ReactNode;
}

interface BeforeInstallPromptEvent extends Event {
    prompt: () => Promise<void>;
    userChoice: Promise<{ outcome: string }>;
}

export function DashboardShell({
    title,
    area,
    user,
    unreadChatCount,
    pendingPaymentsCount = 0,
    children,
}: DashboardShellProps) {
    const pathname = usePathname();
    const router = useRouter();
    const [dark, setDark] = useState(false);
    const [mobileNavOpen, setMobileNavOpen] = useState(false);
    const [installPrompt, setInstallPrompt] = useState<BeforeInstallPromptEvent | null>(null);

    useEffect(() => {
        const stored = window.localStorage.getItem('ceritahari_dashboard_theme') === 'dark';
        setDark(stored);
        document.documentElement.classList.add('dashboard-root');
        document.documentElement.classList.toggle('dark', stored);

        const onPrompt = (e: Event) => {
            e.preventDefault();
            setInstallPrompt(e as BeforeInstallPromptEvent);
        };
        const onInstalled = () => setInstallPrompt(null);

        window.addEventListener('beforeinstallprompt', onPrompt);
        window.addEventListener('appinstalled', onInstalled);
        return () => {
            document.documentElement.classList.remove('dashboard-root');
            window.removeEventListener('beforeinstallprompt', onPrompt);
            window.removeEventListener('appinstalled', onInstalled);
        };
    }, []);

    const toggleDark = () => {
        const next = !dark;
        setDark(next);
        window.localStorage.setItem('ceritahari_dashboard_theme', next ? 'dark' : 'light');
        document.documentElement.classList.toggle('dark', next);
    };

    const triggerInstall = async () => {
        if (!installPrompt) return;
        await installPrompt.prompt();
        await installPrompt.userChoice;
        setInstallPrompt(null);
    };

    const handleLogout = async () => {
        await fetch('/api/auth/logout', { method: 'POST' });
        router.push('/');
        router.refresh();
    };

    const isActive = (href: string, exact = false) =>
        exact ? pathname === href : pathname === href || pathname.startsWith(`${href}/`);

    const navLinkClass = (href: string, exact = false) =>
        `ui-nav-link ${isActive(href, exact) ? 'ui-nav-link-active' : ''}`;

    return (
        <div className="ui-shell-dashboard full-lvh lg:grid lg:grid-cols-[232px_1fr]">
            <aside className="hidden border-r border-cream-300 bg-white lg:flex lg:flex-col dark:border-zinc-800 dark:bg-[#141418]">
                <div className="flex h-16 items-center justify-between border-b border-cream-300 px-5 dark:border-zinc-800">
                    <Link href={area === 'admin' ? '/admin' : '/dashboard'} className="flex items-center">
                        <BrandLogo size="sm" />
                    </Link>
                    {area === 'admin' && (
                        <span className="rounded-full bg-crimson-50 px-2 py-0.5 text-[10px] font-semibold text-crimson-700 dark:bg-[#232329] dark:text-crimson-300">
                            Admin
                        </span>
                    )}
                </div>

                <nav className="flex-1 space-y-0.5 overflow-y-auto p-3.5">
                    {area === 'admin' ? (
                        <>
                            <Link href="/admin" className={navLinkClass('/admin', true)}>Ringkasan</Link>
                            <Link href="/admin/chat" className={`${navLinkClass('/admin/chat')} flex items-center justify-between`}>
                                <span>Chat</span>
                                {unreadChatCount > 0 && (
                                    <span className="rounded-full bg-crimson-700 px-2 py-0.5 text-[10px] font-semibold text-white">
                                        {unreadChatCount}
                                    </span>
                                )}
                            </Link>
                            <Link href="/admin/payments" className={`${navLinkClass('/admin/payments')} flex items-center justify-between`}>
                                <span>Transaksi</span>
                                {pendingPaymentsCount > 0 && (
                                    <span className="rounded-full bg-crimson-700 px-2 py-0.5 text-[10px] font-semibold text-white">
                                        {pendingPaymentsCount}
                                    </span>
                                )}
                            </Link>
                            <Link href="/admin/crm" className={navLinkClass('/admin/crm')}>CRM Pelanggan</Link>
                            <Link href="/admin/invitations" className={navLinkClass('/admin/invitations')}>Undangan</Link>
                            <Link href="/admin/users" className={navLinkClass('/admin/users')}>Akun Pengguna</Link>
                            <Link href="/admin/logs" className={navLinkClass('/admin/logs')}>Log Aktivitas</Link>
                            <div className="px-3 pt-4 pb-1 text-[11px] font-medium text-cocoa-400 dark:text-zinc-500">Katalog</div>
                            <Link href="/admin/packages" className={navLinkClass('/admin/packages')}>Paket</Link>
                            <Link href="/admin/promos" className={navLinkClass('/admin/promos')}>Promo</Link>
                            <Link href="/admin/event-types" className={navLinkClass('/admin/event-types')}>Jenis Acara</Link>
                            <Link href="/admin/themes" className={navLinkClass('/admin/themes')}>Tema</Link>
                            <Link href="/admin/music-tracks" className={navLinkClass('/admin/music-tracks')}>Musik</Link>
                            <div className="px-3 pt-4 pb-1 text-[11px] font-medium text-cocoa-400 dark:text-zinc-500">Pengaturan</div>
                            <Link href="/admin/qris" className={navLinkClass('/admin/qris')}>QRIS Statis</Link>
                            <Link href="/admin/settings" className={navLinkClass('/admin/settings')}>Situs</Link>
                            <Link href="/dashboard" className="ui-nav-link mt-3">Studio Saya</Link>
                        </>
                    ) : (
                        <>
                            <Link href="/dashboard" className={navLinkClass('/dashboard', true)}>Undangan Saya</Link>
                            <Link href="/invitations/create" className={navLinkClass('/invitations/create', true)}>Buat Undangan</Link>
                            <Link href="/orders" className={navLinkClass('/orders')}>Pesanan</Link>
                            <Link href="/chat" className={`${navLinkClass('/chat')} flex items-center justify-between`}>
                                <span>Chat Admin</span>
                                {unreadChatCount > 0 && (
                                    <span className="rounded-full bg-crimson-700 px-2 py-0.5 text-[10px] font-semibold text-white">
                                        {unreadChatCount}
                                    </span>
                                )}
                            </Link>
                            {user.role === 'admin' && (
                                <Link href="/admin" className="ui-nav-link mt-3">Panel Admin</Link>
                            )}
                        </>
                    )}
                </nav>

                <div className="border-t border-cream-300 p-4 dark:border-zinc-800">
                    <div className="mb-3 text-xs">
                        <div className="truncate font-medium text-cocoa-900 dark:text-zinc-100">{user.name}</div>
                        <div className="truncate text-cocoa-500 dark:text-zinc-400">{user.email}</div>
                    </div>
                    <button type="button" onClick={handleLogout} className="ui-btn ui-btn-secondary ui-btn-sm w-full">
                        Keluar
                    </button>
                </div>
            </aside>

            <div className="flex min-w-0 flex-col">
                <header className="safe-pt sticky top-0 z-30 border-b border-cream-300 bg-white px-4 lg:px-8 dark:border-zinc-800 dark:bg-[#141418]">
                    <div className="flex h-14 items-center justify-between lg:h-16">
                    <div className="flex min-w-0 items-center gap-2.5">
                        {area !== 'admin' && (
                            <button
                                type="button"
                                onClick={() => setMobileNavOpen((p) => !p)}
                                aria-label="Menu"
                                className="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-crimson-50 text-crimson-700 lg:hidden dark:bg-[#232329] dark:text-zinc-200"
                            >
                                <svg className="h-5 w-5" fill="none" stroke="currentColor" strokeWidth="1.8" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                                </svg>
                            </button>
                        )}
                        <h1 className="truncate text-sm font-semibold tracking-tight text-cocoa-900 sm:text-base dark:text-zinc-100">
                            {title}
                        </h1>
                    </div>
                    <div className="flex shrink-0 items-center gap-2.5">
                        {installPrompt && (
                            <button
                                type="button"
                                onClick={triggerInstall}
                                className="inline-flex items-center rounded-lg bg-crimson-700 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-crimson-800"
                            >
                                Pasang App
                            </button>
                        )}
                        <button
                            type="button"
                            onClick={toggleDark}
                            aria-label={dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'}
                            title={dark ? 'Mode Terang' : 'Mode Gelap'}
                            className="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-crimson-50 text-crimson-700 transition hover:bg-crimson-100 dark:bg-[#232329] dark:text-amber-300 dark:hover:bg-[#2e2e35]"
                        >
                            {dark ? (
                                <svg className="h-4 w-4" fill="none" stroke="currentColor" strokeWidth="1.8" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            ) : (
                                <svg className="h-4 w-4" fill="none" stroke="currentColor" strokeWidth="1.8" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                                </svg>
                            )}
                        </button>
                        <Link href="/" className="text-xs font-medium text-cocoa-600 hover:text-crimson-700 dark:text-zinc-400 dark:hover:text-zinc-100">
                            Beranda
                        </Link>
                    </div>
                    </div>
                </header>

                {mobileNavOpen && (
                    <div className="fixed inset-x-3 bottom-22 z-40 rounded-3xl border border-cream-300 bg-white p-4 shadow-[0_24px_60px_-14px_rgba(24,24,27,0.28)] lg:hidden dark:border-zinc-700 dark:bg-[#1a1a20]">
                        <div className="mb-2.5 flex items-center justify-between px-1">
                            <span className="text-xs font-semibold text-cocoa-900 dark:text-zinc-100">Semua Menu</span>
                            <button type="button" onClick={() => setMobileNavOpen(false)} className="text-xs text-cocoa-500 dark:text-zinc-400">
                                Tutup
                            </button>
                        </div>
                        <div className="grid grid-cols-2 gap-1.5">
                            {area === 'admin' ? (
                                <>
                                    <Link href="/admin/crm" onClick={() => setMobileNavOpen(false)} className={navLinkClass('/admin/crm')}>CRM Pelanggan</Link>
                                    <Link href="/admin/invitations" onClick={() => setMobileNavOpen(false)} className={navLinkClass('/admin/invitations')}>Undangan</Link>
                                    <Link href="/admin/users" onClick={() => setMobileNavOpen(false)} className={navLinkClass('/admin/users')}>Akun Pengguna</Link>
                                    <Link href="/admin/logs" onClick={() => setMobileNavOpen(false)} className={navLinkClass('/admin/logs')}>Log Aktivitas</Link>
                                    <Link href="/admin/packages" onClick={() => setMobileNavOpen(false)} className={navLinkClass('/admin/packages')}>Paket</Link>
                                    <Link href="/admin/promos" onClick={() => setMobileNavOpen(false)} className={navLinkClass('/admin/promos')}>Promo</Link>
                                    <Link href="/admin/event-types" onClick={() => setMobileNavOpen(false)} className={navLinkClass('/admin/event-types')}>Jenis Acara</Link>
                                    <Link href="/admin/themes" onClick={() => setMobileNavOpen(false)} className={navLinkClass('/admin/themes')}>Tema</Link>
                                    <Link href="/admin/music-tracks" onClick={() => setMobileNavOpen(false)} className={navLinkClass('/admin/music-tracks')}>Musik</Link>
                                    <Link href="/admin/qris" onClick={() => setMobileNavOpen(false)} className={navLinkClass('/admin/qris')}>QRIS Statis</Link>
                                    <Link href="/admin/settings" onClick={() => setMobileNavOpen(false)} className={navLinkClass('/admin/settings')}>Situs</Link>
                                    <Link href="/dashboard" onClick={() => setMobileNavOpen(false)} className="ui-nav-link">Studio Saya</Link>
                                </>
                            ) : (
                                <>
                                    <Link href="/dashboard" onClick={() => setMobileNavOpen(false)} className="ui-nav-link">Undangan Saya</Link>
                                    <Link href="/invitations/create" onClick={() => setMobileNavOpen(false)} className="ui-nav-link">Buat Undangan</Link>
                                    <Link href="/orders" onClick={() => setMobileNavOpen(false)} className="ui-nav-link">Pesanan</Link>
                                    <Link href="/chat" onClick={() => setMobileNavOpen(false)} className="ui-nav-link">Chat Admin</Link>
                                </>
                            )}
                        </div>
                        <div className="mt-3 border-t border-cream-300 pt-3 dark:border-zinc-800">
                            <button type="button" onClick={handleLogout} className="ui-btn ui-btn-secondary ui-btn-sm w-full">
                                Keluar
                            </button>
                        </div>
                    </div>
                )}

                <main className={`safe-pb flex-1 p-4 lg:p-8 ${area === 'admin' ? 'pb-28 lg:pb-8' : 'pb-12 lg:pb-8'}`}>
                    {children}
                </main>
            </div>

            {area === 'admin' && (
                <nav className="safe-bottom-fab fixed inset-x-3 z-40 mx-auto grid max-w-md grid-cols-4 gap-1 rounded-full border border-cream-300 bg-white p-1.5 shadow-[0_14px_38px_-10px_rgba(24,24,27,0.22)] lg:hidden dark:border-zinc-700/80 dark:bg-[#1a1a20]">
                    <Link
                        href="/admin"
                        onClick={() => setMobileNavOpen(false)}
                        className={`flex flex-col items-center justify-center gap-0.5 rounded-full py-2 text-[11px] font-medium transition ${
                            isActive('/admin', true)
                                ? 'bg-crimson-700 text-white shadow-sm'
                                : 'text-cocoa-600 dark:text-zinc-300'
                        }`}
                    >
                        <svg className="h-4 w-4" fill="none" stroke="currentColor" strokeWidth="1.9" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" d="M3 12l9-9 9 9M5 10v10h14V10" /></svg>
                        <span>Ringkasan</span>
                    </Link>
                    <Link
                        href="/admin/chat"
                        onClick={() => setMobileNavOpen(false)}
                        className={`relative flex flex-col items-center justify-center gap-0.5 rounded-full py-2 text-[11px] font-medium transition ${
                            isActive('/admin/chat')
                                ? 'bg-crimson-700 text-white shadow-sm'
                                : 'text-cocoa-600 dark:text-zinc-300'
                        }`}
                    >
                        <svg className="h-4 w-4" fill="none" stroke="currentColor" strokeWidth="1.9" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" /></svg>
                        <span>Chat</span>
                        {unreadChatCount > 0 && (
                            <span className="absolute top-1 right-4 inline-flex h-4 min-w-4 items-center justify-center rounded-full bg-crimson-600 px-1 text-[9px] font-semibold text-white ring-2 ring-white dark:ring-[#1a1a20]">
                                {unreadChatCount}
                            </span>
                        )}
                    </Link>
                    <Link
                        href="/admin/payments"
                        onClick={() => setMobileNavOpen(false)}
                        className={`relative flex flex-col items-center justify-center gap-0.5 rounded-full py-2 text-[11px] font-medium transition ${
                            isActive('/admin/payments')
                                ? 'bg-crimson-700 text-white shadow-sm'
                                : 'text-cocoa-600 dark:text-zinc-300'
                        }`}
                    >
                        <svg className="h-4 w-4" fill="none" stroke="currentColor" strokeWidth="1.9" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" d="M9 12l2 2 4-4m5-2a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2v-8a2 2 0 012-2h16z" /></svg>
                        <span>Transaksi</span>
                        {pendingPaymentsCount > 0 && (
                            <span className="absolute top-1 right-4 inline-flex h-4 min-w-4 items-center justify-center rounded-full bg-crimson-600 px-1 text-[9px] font-semibold text-white ring-2 ring-white dark:ring-[#1a1a20]">
                                {pendingPaymentsCount}
                            </span>
                        )}
                    </Link>
                    <button
                        type="button"
                        onClick={() => setMobileNavOpen((p) => !p)}
                        className={`flex flex-col items-center justify-center gap-0.5 rounded-full py-2 text-[11px] font-medium transition ${
                            mobileNavOpen
                                ? 'bg-crimson-700 text-white shadow-sm'
                                : 'text-cocoa-600 dark:text-zinc-300'
                        }`}
                    >
                        <svg className="h-4 w-4" fill="none" stroke="currentColor" strokeWidth="1.9" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" d="M4 6h16M4 12h16M4 18h16" /></svg>
                        <span>Menu</span>
                    </button>
                </nav>
            )}
        </div>
    );
}
