interface BrandLogoProps {
    variant?: 'auto' | 'light' | 'crimson' | 'dark';
    size?: 'sm' | 'md' | 'lg';
    className?: string;
}

export function BrandLogo({ variant = 'auto', size = 'md', className = '' }: BrandLogoProps) {
    const iconSize = size === 'sm' ? 'h-6 w-6' : size === 'lg' ? 'h-9 w-9' : 'h-7 w-7';
    const textSize = size === 'sm' ? 'text-sm' : size === 'lg' ? 'text-xl' : 'text-base';
    const iconColor =
        variant === 'light'
            ? 'text-white'
            : variant === 'crimson' || variant === 'dark'
              ? 'text-crimson-700'
              : 'text-crimson-700 dark:text-white';
    const wordColor =
        variant === 'light'
            ? 'text-white'
            : variant === 'crimson' || variant === 'dark'
              ? 'text-cocoa-900'
              : 'text-cocoa-900 dark:text-zinc-100';
    const accentWord =
        variant === 'light' ? 'text-crimson-200' : 'text-crimson-700 dark:text-crimson-400';

    return (
        <span className={`inline-flex items-center gap-2 select-none ${className}`}>
            <svg className={`${iconSize} ${iconColor} shrink-0`} viewBox="0 0 36 36" fill="none" aria-hidden="true">
                <path d="M18 16.5C15 10.2 8.2 8.6 6.5 12.8C4.9 16.8 10.2 20.6 17 18.2C13.6 19.6 10.4 16.6 10.2 14.1C10.1 12 13.3 12.7 16.7 16.5Z" fill="currentColor" />
                <path d="M18 16.5C21 10.2 27.8 8.6 29.5 12.8C31.1 16.8 25.8 20.6 19 18.2C22.4 19.6 25.6 16.6 25.8 14.1C25.9 12 22.7 12.7 19.3 16.5Z" fill="currentColor" />
                <path d="M16.6 18.2L9.4 29.6L12.6 28.8L14.3 30.4L18.4 19.3Z" fill="currentColor" />
                <path d="M19.4 18.2L26.6 29.6L23.4 28.8L21.7 30.4L17.6 19.3Z" fill="currentColor" />
                <circle cx="18" cy="17.4" r="2.5" fill="currentColor" />
            </svg>
            <span className={`${textSize} ${wordColor} font-semibold tracking-tight whitespace-nowrap`}>
                Cerita <span className={accentWord}>Hari Ini</span>
            </span>
        </span>
    );
}
