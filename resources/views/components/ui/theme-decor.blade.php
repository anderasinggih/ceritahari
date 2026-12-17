@props(['layout'])
@switch($layout)
    @case('retro')
        <div x-show="opened" x-cloak class="decor-layer" aria-hidden="true">
            <span class="retro-edge retro-edge-top"></span>
            <span class="retro-edge retro-edge-bottom"></span>
            <span class="retro-scan"></span>
        </div>
        @break
    @case('mono')
        <div x-show="opened" x-cloak class="decor-layer" aria-hidden="true">
            <span class="mono-grain"></span>
            <span class="mono-frame"></span>
        </div>
        @break
    @case('red_black')
        <div x-show="opened" x-cloak class="decor-layer" aria-hidden="true">
            <span class="rb-corner-tr"></span>
            <span class="rb-corner-bl"></span>
            <span class="rb-sweep"></span>
        </div>
        @break
    @case('rose_garden')
        <div x-show="opened" x-cloak class="decor-layer" aria-hidden="true">
            <span class="rose-petal"></span>
            <span class="rose-petal"></span>
            <span class="rose-petal"></span>
            <span class="rose-petal"></span>
            <span class="rose-petal"></span>
            <span class="rose-petal"></span>
            <span class="rose-petal"></span>
        </div>
        @break
    @case('forest')
        <div x-show="opened" x-cloak class="decor-layer" aria-hidden="true">
            <span class="forest-beam"></span>
            <svg class="forest-leaf forest-leaf-left" viewBox="0 0 160 160" fill="none">
                <path d="M0 0C40 20 70 50 120 140" stroke="#2f6b3f" stroke-width="2.5" stroke-linecap="round"/>
                <path d="M30 22C50 6 78 12 84 34C62 44 40 38 30 22Z" fill="#2f6b3f" opacity="0.85"/>
                <path d="M52 52C76 38 104 48 106 72C82 80 60 72 52 52Z" fill="#3f8a52" opacity="0.85"/>
                <path d="M80 88C104 78 130 90 128 112C104 118 86 108 80 88Z" fill="#2f6b3f" opacity="0.8"/>
                <path d="M14 40C4 62 12 84 34 88C42 66 32 48 14 40Z" fill="#4a9b5f" opacity="0.8"/>
            </svg>
            <svg class="forest-leaf forest-leaf-right scale-x-[-1]" viewBox="0 0 160 160" fill="none">
                <path d="M0 0C40 20 70 50 120 140" stroke="#2f6b3f" stroke-width="2.5" stroke-linecap="round"/>
                <path d="M30 22C50 6 78 12 84 34C62 44 40 38 30 22Z" fill="#3f8a52" opacity="0.85"/>
                <path d="M52 52C76 38 104 48 106 72C82 80 60 72 52 52Z" fill="#2f6b3f" opacity="0.85"/>
                <path d="M80 88C104 78 130 90 128 112C104 118 86 108 80 88Z" fill="#4a9b5f" opacity="0.8"/>
                <path d="M14 40C4 62 12 84 34 88C42 66 32 48 14 40Z" fill="#2f6b3f" opacity="0.8"/>
            </svg>
            <span class="forest-firefly"></span>
            <span class="forest-firefly"></span>
            <span class="forest-firefly"></span>
        </div>
        @break
    @case('ocean')
        <div x-show="opened" x-cloak class="decor-layer" aria-hidden="true">
            <span class="ocean-bubble"></span>
            <span class="ocean-bubble"></span>
            <span class="ocean-bubble"></span>
            <span class="ocean-bubble"></span>
            <svg class="ocean-wave ocean-wave-back" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M0 60C150 20 450 100 600 60C750 20 1050 100 1200 60L1200 120L0 120Z" fill="#7cc6e0" fill-opacity="0.45"/>
            </svg>
            <svg class="ocean-wave" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M0 70C150 30 450 110 600 70C750 30 1050 110 1200 70L1200 120L0 120Z" fill="#0a7ea4" fill-opacity="0.4"/>
            </svg>
        </div>
        @break
@endswitch
