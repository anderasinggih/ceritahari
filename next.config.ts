import type { NextConfig } from 'next';

const nextConfig: NextConfig = {
    images: {
        unoptimized: true,
    },
    serverExternalPackages: ['sharp', 'mysql2'],
    experimental: {
        cpus: 1,
        workerThreads: false,
        webpackBuildWorker: false,
    },
};

export default nextConfig;
