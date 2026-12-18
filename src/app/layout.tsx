import type { Metadata, Viewport } from 'next';
import { Cormorant_Garamond, Pinyon_Script, Poppins } from 'next/font/google';
import { PwaRegistrar } from '@/components/ui/PwaRegistrar';
import './globals.css';

const poppins = Poppins({
    subsets: ['latin'],
    weight: ['400', '500', '600', '700'],
    variable: '--font-poppins',
    display: 'swap',
});

const weddingSerif = Cormorant_Garamond({
    subsets: ['latin'],
    weight: ['400', '500', '600', '700'],
    variable: '--font-wedding-serif',
    display: 'swap',
});

const weddingScript = Pinyon_Script({
    subsets: ['latin'],
    weight: ['400'],
    variable: '--font-wedding-script',
    display: 'swap',
});

export const metadata: Metadata = {
    title: {
        default: 'Cerita Hari Ini',
        template: '%s | Cerita Hari Ini',
    },
    description: 'Bagikan kabar bahagiamu ke orang-orang tersayang lewat undangan online.',
    manifest: '/manifest.webmanifest',
    icons: {
        icon: [
            { url: '/favicon.ico', sizes: 'any' },
            { url: '/icons/icon.svg', type: 'image/svg+xml' },
            { url: '/icons/icon-192.png', sizes: '192x192', type: 'image/png' },
        ],
        apple: [{ url: '/icons/icon-192.png', sizes: '192x192', type: 'image/png' }],
    },
    appleWebApp: {
        capable: true,
        statusBarStyle: 'default',
        title: 'Cerita Hari Ini',
    },
};

export const viewport: Viewport = {
    width: 'device-width',
    initialScale: 1,
    maximumScale: 1,
    userScalable: false,
    viewportFit: 'cover',
    themeColor: [
        { media: '(prefers-color-scheme: light)', color: '#ffffff' },
        { media: '(prefers-color-scheme: dark)', color: '#0f0f12' },
    ],
};

export default function RootLayout({ children }: { children: React.ReactNode }) {
    return (
        <html lang="id" className={`${poppins.variable} ${weddingSerif.variable} ${weddingScript.variable}`} suppressHydrationWarning>
            <body className="full-lvh font-sans antialiased selection:bg-crimson-700 selection:text-white">
                <PwaRegistrar />
                {children}
            </body>
        </html>
    );
}
