import type { Metadata, Viewport } from 'next';
import { Poppins } from 'next/font/google';
import { PwaRegistrar } from '@/components/ui/PwaRegistrar';
import { ViewportFrame } from '@/components/ui/ViewportFrame';
import './globals.css';

const poppins = Poppins({
    subsets: ['latin'],
    weight: ['400', '500', '600', '700'],
    variable: '--font-poppins',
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

const viewportBoot = `!function(){function s(){var v=window.visualViewport,d=document.documentElement,h=v?v.height:window.innerHeight,t=v?v.offsetTop:0;d.style.setProperty('--app-vh',Math.round(h)+'px');d.style.setProperty('--app-vv-top',Math.round(t)+'px');d.classList.add('viewport-synced')}s();window.addEventListener('resize',s);window.addEventListener('orientationchange',s);window.visualViewport&&window.visualViewport.addEventListener('resize',s);window.visualViewport&&window.visualViewport.addEventListener('scroll',s)}();`;

export default function RootLayout({ children }: { children: React.ReactNode }) {
    return (
        <html lang="id" className={`${poppins.variable} landing-snap-html`} suppressHydrationWarning>
            <head>
                <script dangerouslySetInnerHTML={{ __html: viewportBoot }} />
            </head>
            <body className="full-lvh font-sans antialiased selection:bg-crimson-700 selection:text-white">
                <ViewportFrame />
                <PwaRegistrar />
                {children}
            </body>
        </html>
    );
}
