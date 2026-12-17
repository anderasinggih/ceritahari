import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';
import L from 'leaflet';
import QRCode from 'qrcode';
import jsQR from 'jsqr';

window.Alpine = Alpine;

Alpine.directive('reveal', (el) => {
    el.classList.add('anim-reveal');
    if (typeof window.IntersectionObserver !== 'function') {
        el.classList.add('anim-reveal-in');
        return;
    }
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    el.classList.add('anim-reveal-in');
                    observer.unobserve(el);
                }
            });
        },
        { threshold: 0.12 },
    );
    observer.observe(el);
});

Alpine.store('dashboardTheme', {
    dark: false,
    init() {
        const stored = window.localStorage.getItem('ceritahari_dashboard_theme');
        this.dark = stored === 'dark';
        this.apply();
    },
    toggle() {
        this.dark = !this.dark;
        window.localStorage.setItem('ceritahari_dashboard_theme', this.dark ? 'dark' : 'light');
        this.apply();
    },
    apply() {
        document.documentElement.classList.toggle('dark', this.dark);
        window.dispatchEvent(new CustomEvent('dashboard-theme-changed', { detail: { dark: this.dark } }));
    },
});

Alpine.store('pwaInstall', {
    deferredPrompt: null,
    canInstall: false,
    initialized: false,
    init() {
        if (this.initialized) {
            return;
        }
        this.initialized = true;
        window.addEventListener('beforeinstallprompt', (event) => {
            event.preventDefault();
            this.deferredPrompt = event;
            this.canInstall = true;
        });
        window.addEventListener('appinstalled', () => {
            this.deferredPrompt = null;
            this.canInstall = false;
        });
    },
    async prompt() {
        if (!this.deferredPrompt) {
            return;
        }
        this.deferredPrompt.prompt();
        await this.deferredPrompt.userChoice;
        this.deferredPrompt = null;
        this.canInstall = false;
    },
});

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    });
}

Alpine.data('qrisRenderer', (payload) => ({
    payload,
    error: '',
    async init() {
        if (!this.payload) {
            this.error = 'Payload QRIS tidak tersedia.';
            return;
        }
        try {
            await QRCode.toCanvas(this.$refs.canvas, this.payload, {
                width: 260,
                margin: 2,
                errorCorrectionLevel: 'M',
                color: {
                    dark: '#25170f',
                    light: '#ffffff',
                },
            });
        } catch {
            this.error = 'Gagal merender kode QRIS.';
        }
    },
    download(filename) {
        const canvas = this.$refs.canvas;
        if (!canvas) {
            return;
        }
        const link = document.createElement('a');
        link.download = `${filename}.png`;
        link.href = canvas.toDataURL('image/png');
        link.click();
    },
}));

Alpine.data('qrisDecoder', (initialPayload = '') => ({
    payload: initialPayload,
    statusMessage: '',
    isError: false,
    decodeFile(event) {
        const file = event.target.files?.[0];
        if (!file) {
            return;
        }
        this.statusMessage = 'Membaca gambar QRIS...';
        this.isError = false;
        const reader = new FileReader();
        reader.onload = () => {
            const img = new Image();
            img.onload = () => {
                const canvas = document.createElement('canvas');
                canvas.width = img.width;
                canvas.height = img.height;
                const ctx = canvas.getContext('2d');
                if (!ctx) {
                    this.isError = true;
                    this.statusMessage = 'Browser tidak mendukung pembacaan canvas.';
                    return;
                }
                ctx.drawImage(img, 0, 0);
                const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                const result = jsQR(imageData.data, imageData.width, imageData.height);
                if (!result || !result.data) {
                    this.isError = true;
                    this.statusMessage = 'QRIS tidak terbaca dari gambar. Pastikan gambar jelas atau tempel payload manual.';
                    return;
                }
                this.payload = result.data.trim();
                this.isError = false;
                this.statusMessage = 'Payload QRIS berhasil dibaca. Klik Simpan QRIS untuk memvalidasi dan menyimpan.';
            };
            img.onerror = () => {
                this.isError = true;
                this.statusMessage = 'File bukan gambar yang valid.';
            };
            img.src = String(reader.result);
        };
        reader.readAsDataURL(file);
    },
}));

Alpine.data('copyControl', () => ({
    copiedKey: '',
    async copy(text, key = 'default') {
        try {
            await navigator.clipboard.writeText(text);
            this.copiedKey = key;
            window.setTimeout(() => {
                if (this.copiedKey === key) {
                    this.copiedKey = '';
                }
            }, 2000);
        } catch {
            this.copiedKey = '';
        }
    },
}));

Alpine.data('countdownTimer', (isoDate) => ({
    days: '00',
    hours: '00',
    minutes: '00',
    seconds: '00',
    expired: false,
    timerId: null,
    init() {
        this.tick();
        this.timerId = window.setInterval(() => this.tick(), 1000);
    },
    destroy() {
        if (this.timerId) {
            window.clearInterval(this.timerId);
        }
    },
    tick() {
        const target = new Date(isoDate).getTime();
        const diff = target - Date.now();
        if (Number.isNaN(target) || diff <= 0) {
            this.expired = true;
            this.days = '00';
            this.hours = '00';
            this.minutes = '00';
            this.seconds = '00';
            return;
        }
        const totalSeconds = Math.floor(diff / 1000);
        const d = Math.floor(totalSeconds / 86400);
        const h = Math.floor((totalSeconds % 86400) / 3600);
        const m = Math.floor((totalSeconds % 3600) / 60);
        const s = totalSeconds % 60;
        this.days = String(d).padStart(2, '0');
        this.hours = String(h).padStart(2, '0');
        this.minutes = String(m).padStart(2, '0');
        this.seconds = String(s).padStart(2, '0');
    },
}));

Alpine.data('themeMap', (lat, lng, venueName, mapUrl = '') => ({
    lat: Number(lat),
    lng: Number(lng),
    venueName,
    mapUrl,
    map: null,
    resizeObserver: null,
    init() {
        this.$nextTick(() => {
            this.tryMount();
            if (typeof window.ResizeObserver === 'function' && this.$refs.canvas) {
                this.resizeObserver = new ResizeObserver(() => {
                    this.tryMount();
                });
                this.resizeObserver.observe(this.$refs.canvas);
            }
        });
    },
    destroy() {
        if (this.resizeObserver) {
            this.resizeObserver.disconnect();
        }
    },
    tryMount() {
        const el = this.$refs.canvas;
        if (!el || Number.isNaN(this.lat) || Number.isNaN(this.lng)) {
            return;
        }
        const rect = el.getBoundingClientRect();
        if (rect.width < 40 || rect.height < 40) {
            return;
        }
        if (this.map) {
            this.map.invalidateSize();
            this.map.setView([this.lat, this.lng], 15);
            return;
        }
        this.map = L.map(el, {
            center: [this.lat, this.lng],
            zoom: 15,
            scrollWheelZoom: false,
            attributionControl: false,
        });
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
        }).addTo(this.map);

        const icon = L.divIcon({
            className: '',
            html: '<div class="theme-map-pin"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 010-5 2.5 2.5 0 010 5z"/></svg></div>',
            iconSize: [34, 34],
            iconAnchor: [17, 34],
        });

        const marker = L.marker([this.lat, this.lng], { icon }).addTo(this.map);
        marker.bindPopup(this.venueName);
        marker.on('click', () => {
            if (this.mapUrl) {
                window.open(this.mapUrl, '_blank', 'noopener');
            }
        });
        window.setTimeout(() => {
            if (this.map) {
                this.map.invalidateSize();
                this.map.setView([this.lat, this.lng], 15);
            }
        }, 250);
    },
}));

Alpine.data('wishReaction', (endpoint, initialCounts, initialActive = []) => ({
    endpoint,
    counts: initialCounts,
    active: initialActive,
    busy: false,
    isActive(key) {
        return this.active.includes(key);
    },
    async toggle(key) {
        if (this.busy || !this.endpoint) {
            return;
        }
        this.busy = true;
        try {
            const res = await fetch(this.endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ emoji: key }),
            });
            if (!res.ok) {
                return;
            }
            const data = await res.json();
            this.counts = data.counts;
            if (data.active && !this.active.includes(key)) {
                this.active.push(key);
            } else if (!data.active) {
                this.active = this.active.filter((item) => item !== key);
            }
        } finally {
            this.busy = false;
        }
    },
}));

Alpine.data('adminChart', (config) => ({
    chart: null,
    themeHandler: null,
    init() {
        this.$nextTick(() => this.renderChart());
        this.themeHandler = () => this.renderChart();
        window.addEventListener('dashboard-theme-changed', this.themeHandler);
    },
    renderChart() {
        const canvas = this.$refs.canvas;
        if (!canvas) {
            return;
        }
        if (this.chart) {
            this.chart.destroy();
        }
        const isDark = document.documentElement.classList.contains('dark');
        const gridColor = isDark ? 'rgba(255,255,255,0.08)' : 'rgba(37,23,15,0.08)';
        const tickColor = isDark ? '#a1a1aa' : '#6c4d3c';
        const type = config.type || 'line';
        const datasets = (config.datasets || []).map((ds, idx) => ({
            label: ds.label,
            data: ds.data,
            borderColor: ds.color || (idx === 0 ? '#b22d40' : '#71717a'),
            backgroundColor: ds.fillColor || (type === 'bar' ? (idx === 0 ? 'rgba(178,45,64,0.88)' : 'rgba(113,113,122,0.75)') : 'rgba(178,45,64,0.16)'),
            borderWidth: 2,
            borderRadius: type === 'bar' ? 8 : 0,
            tension: 0.35,
            fill: type === 'line',
            pointRadius: type === 'line' ? 3 : 0,
        }));
        this.chart = new Chart(canvas, {
            type,
            data: {
                labels: config.labels || [],
                datasets,
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: datasets.length > 1 || type === 'doughnut',
                        labels: {
                            color: tickColor,
                            font: { family: 'Poppins, sans-serif', size: 11 },
                        },
                    },
                },
                scales: type === 'doughnut' ? {} : {
                    x: {
                        grid: { display: false },
                        ticks: { color: tickColor, font: { family: 'Poppins, sans-serif', size: 11 } },
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: gridColor },
                        ticks: { color: tickColor, font: { family: 'Poppins, sans-serif', size: 11 } },
                    },
                },
            },
        });
    },
    destroy() {
        if (this.themeHandler) {
            window.removeEventListener('dashboard-theme-changed', this.themeHandler);
        }
        if (this.chart) {
            this.chart.destroy();
        }
    },
}));

let ytApiPromise = null;

function ensureYouTubeApi() {
    if (window.YT && window.YT.Player) {
        return Promise.resolve(window.YT);
    }
    if (!ytApiPromise) {
        ytApiPromise = new Promise((resolve) => {
            const prev = window.onYouTubeIframeAPIReady;
            window.onYouTubeIframeAPIReady = () => {
                if (typeof prev === 'function') {
                    prev();
                }
                resolve(window.YT);
            };
            const script = document.createElement('script');
            script.src = 'https://www.youtube.com/iframe_api';
            document.head.appendChild(script);
        });
    }
    return ytApiPromise;
}

Alpine.data('invitationExperience', (config) => ({
    opened: false,
    armed: false,
    envStage: 0,
    openingBusy: false,
    playing: false,
    autoScrolling: false,
    autoScrollTimer: null,
    lightboxUrl: '',
    audioUrl: config.audioUrl || '',
    youtubeId: config.youtubeId || '',
    startSeconds: Number(config.startSeconds || 0),
    isEnvelope: Boolean(config.isEnvelope),
    swipeOnly: Boolean(config.swipeOnly),
    tearAnims: [],
    tearReady: false,
    tearDragging: false,
    tearMoved: false,
    tearStartX: 0,
    tearBase: 0,
    tearMax: 1,
    tearDone: false,
    ytPlayer: null,
    ytReady: false,
    pendingPlay: false,
    touchStartY: 0,
    init() {
        window.setTimeout(() => {
            this.armed = true;
        }, 420);
        if (this.youtubeId) {
            ensureYouTubeApi().then((YT) => {
                if (!this.$refs.ytMount) {
                    return;
                }
                this.ytPlayer = new YT.Player(this.$refs.ytMount, {
                    height: '1',
                    width: '1',
                    videoId: this.youtubeId,
                    playerVars: {
                        autoplay: 0,
                        controls: 0,
                        loop: 1,
                        playlist: this.youtubeId,
                        start: this.startSeconds,
                        playsinline: 1,
                    },
                    events: {
                        onReady: () => {
                            this.ytReady = true;
                            if (this.pendingPlay) {
                                this.startAudio();
                            }
                        },
                        onStateChange: (ev) => {
                            if (ev.data === YT.PlayerState.ENDED) {
                                this.ytPlayer.seekTo(this.startSeconds, true);
                                this.ytPlayer.playVideo();
                            }
                        },
                    },
                });
            });
        }
    },
    onWheelTrigger(event) {
        if (this.opened && this.autoScrolling) {
            this.stopAutoScroll();
            return;
        }
        if (!this.swipeOnly && this.armed && !this.opened && event.deltaY > 24) {
            this.openInvitation(true);
        }
    },
    onTouchStart(event) {
        if (this.opened && this.autoScrolling) {
            this.stopAutoScroll();
        }
        this.touchStartY = event.touches?.[0]?.clientY || 0;
    },
    onTouchMove(event) {
        const currentY = event.touches?.[0]?.clientY || 0;
        if (!this.swipeOnly && this.armed && !this.opened && this.touchStartY - currentY > 36) {
            this.openInvitation(true);
        }
    },
    tearSetup() {
        if (this.tearReady || !this.$refs.stub || !this.$refs.swipeTrack || !this.$refs.swipeHandle) {
            return;
        }
        const track = this.$refs.swipeTrack;
        const handle = this.$refs.swipeHandle;
        this.tearMax = Math.max(1, track.clientWidth - handle.offsetWidth - 8);
        const make = (el, frames) => {
            const anim = el.animate(frames, { duration: 1000, fill: 'both', easing: 'linear' });
            anim.pause();
            anim.currentTime = 0;
            return anim;
        };
        this.tearAnims = [
            make(handle, [{ transform: 'translateX(0px)' }, { transform: `translateX(${this.tearMax}px)` }]),
            make(this.$refs.rip, [{ clipPath: 'inset(0 100% 0 0)' }, { clipPath: 'inset(0 0% 0 0)' }]),
            make(this.$refs.swipeLabel, [
                { opacity: 1, offset: 0 },
                { opacity: 0, offset: 0.35 },
                { opacity: 0, offset: 1 },
            ]),
            make(this.$refs.stub, [
                { transform: 'translateY(0px) rotate(0deg)', opacity: 1, offset: 0 },
                { transform: 'translateY(0px) rotate(0deg)', opacity: 1, offset: 0.4 },
                { transform: 'translateY(52px) rotate(-5deg)', opacity: 0.3, offset: 1 },
            ]),
            make(this.$refs.ticketTop, [{ transform: 'translateY(0px)' }, { transform: 'translateY(-12px)' }]),
        ];
        this.tearReady = true;
    },
    tearProgress() {
        return this.tearAnims.length ? Number(this.tearAnims[0].currentTime || 0) / 1000 : 0;
    },
    setTear(value) {
        const clamped = Math.min(1, Math.max(0, value));
        this.tearAnims.forEach((anim) => {
            anim.currentTime = clamped * 1000;
        });
    },
    tearStart(event) {
        if (this.opened || this.openingBusy || this.tearDone) return;
        this.tearSetup();
        if (!this.tearReady) return;
        this.tearAnims.forEach((anim) => anim.pause());
        this.tearDragging = true;
        this.tearMoved = false;
        this.tearStartX = event.clientX;
        this.tearBase = this.tearProgress();
        event.currentTarget.setPointerCapture(event.pointerId);
    },
    tearMove(event) {
        if (!this.tearDragging) return;
        const dx = event.clientX - this.tearStartX;
        if (Math.abs(dx) > 3) {
            this.tearMoved = true;
        }
        this.setTear(this.tearBase + dx / this.tearMax);
    },
    tearEnd(event) {
        if (!this.tearDragging) return;
        this.tearDragging = false;
        try {
            event.currentTarget.releasePointerCapture(event.pointerId);
        } catch {
            this.tearDragging = false;
        }
        if (!this.tearMoved || this.tearProgress() >= 0.78) {
            this.tearComplete();
            return;
        }
        this.tearRelease();
    },
    tearRelease() {
        this.tearAnims.forEach((anim) => {
            anim.playbackRate = -1.8;
            anim.play();
        });
    },
    tearComplete() {
        if (this.tearDone || this.opened || this.openingBusy) return;
        this.tearSetup();
        if (!this.tearReady) {
            this.openInvitation();
            return;
        }
        this.tearDone = true;
        const remaining = (1 - this.tearProgress()) * 1000;
        this.tearAnims.forEach((anim) => {
            anim.playbackRate = 1;
            anim.play();
        });
        window.setTimeout(() => this.openInvitation(), Math.max(120, remaining));
    },
    startAudio() {
        if (this.youtubeId) {
            if (this.ytReady && this.ytPlayer) {
                this.ytPlayer.seekTo(this.startSeconds, true);
                this.ytPlayer.playVideo();
                this.playing = true;
                this.pendingPlay = false;
            } else {
                this.pendingPlay = true;
            }
            return;
        }
        const el = this.$refs.bgm;
        if (el && !this.playing) {
            el.play().then(() => { this.playing = true; }).catch(() => {});
        }
    },
    toggleAudio() {
        if (this.youtubeId) {
            if (!this.ytReady || !this.ytPlayer) {
                this.pendingPlay = !this.pendingPlay;
                return;
            }
            if (this.playing) {
                this.ytPlayer.pauseVideo();
                this.playing = false;
            } else {
                this.ytPlayer.playVideo();
                this.playing = true;
            }
            return;
        }
        const el = this.$refs.bgm;
        if (!el) return;
        if (this.playing) {
            el.pause();
            this.playing = false;
        } else {
            el.play().then(() => { this.playing = true; }).catch(() => {});
        }
    },
    startAutoScroll() {
        const container = this.$refs.snapRoot;
        if (!container) return;
        this.stopAutoScroll();
        this.autoScrolling = true;
        this.autoScrollTimer = window.setInterval(() => {
            if (!this.autoScrolling) return;
            const slides = Array.from(container.querySelectorAll('.inv-slide'));
            if (slides.length === 0) return;
            const currentTop = container.scrollTop;
            const nextSlide = slides.find((el) => el.offsetTop > currentTop + 40);
            if (!nextSlide) {
                this.stopAutoScroll();
                return;
            }
            nextSlide.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 5200);
    },
    stopAutoScroll() {
        this.autoScrolling = false;
        if (this.autoScrollTimer) {
            window.clearInterval(this.autoScrollTimer);
            this.autoScrollTimer = null;
        }
    },
    toggleAutoScroll() {
        if (this.autoScrolling) {
            this.stopAutoScroll();
        } else {
            this.startAutoScroll();
        }
    },
    destroy() {
        this.stopAutoScroll();
    },
    openInvitation(fromScroll = false) {
        if (this.opened || this.openingBusy) return;
        this.openingBusy = true;
        this.startAudio();
        this.envStage = 1;
        window.setTimeout(() => {
            this.envStage = 2;
        }, this.isEnvelope ? 260 : 120);
        window.setTimeout(() => {
            this.opened = true;
            this.openingBusy = false;
            this.$nextTick(() => {
                const target = this.$refs.firstSlide;
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
                this.startAutoScroll();
            });
        }, this.isEnvelope ? (fromScroll ? 780 : 920) : 460);
    },
}));

const RIBBON_LOGO_PATHS = [
    'M18 17.5C14.5 11.2 8.2 9.4 6.6 13.4C5.1 17.1 10.6 20.6 18 17.5Z',
    'M18 17.5C21.5 11.2 27.8 9.4 29.4 13.4C30.9 17.1 25.4 20.6 18 17.5Z',
    'M18 17.5C15.8 22.8 12.6 26.8 9.2 30.2',
    'M18 17.5C20.2 22.8 23.4 26.8 26.8 30.2',
];

function drawRibbonLogo(ctx, cx, cy, size, color) {
    const scale = size / 26;
    ctx.save();
    ctx.translate(cx - 18 * scale, cy - 20 * scale);
    ctx.scale(scale, scale);
    ctx.strokeStyle = color;
    ctx.fillStyle = color;
    ctx.lineWidth = 2.4;
    ctx.lineCap = 'round';
    ctx.lineJoin = 'round';
    RIBBON_LOGO_PATHS.forEach((d) => ctx.stroke(new Path2D(d)));
    ctx.beginPath();
    ctx.arc(18, 17.5, 2.4, 0, Math.PI * 2);
    ctx.fill();
    ctx.restore();
}

Alpine.data('guestQr', (token, guestName) => ({
    token,
    guestName,
    async init() {
        const canvas = this.$refs.canvas;
        if (!canvas) return;
        await QRCode.toCanvas(canvas, this.token, {
            width: 440,
            margin: 2,
            errorCorrectionLevel: 'H',
            color: { dark: '#18181b', light: '#ffffff' },
        });
        canvas.removeAttribute('style');
        const ctx = canvas.getContext('2d');
        if (!ctx) return;
        const box = canvas.width * 0.22;
        const x = (canvas.width - box) / 2;
        const y = (canvas.height - box) / 2;
        ctx.fillStyle = '#ffffff';
        ctx.beginPath();
        ctx.roundRect(x, y, box, box, box * 0.22);
        ctx.fill();
        drawRibbonLogo(ctx, canvas.width / 2, canvas.height / 2, box * 0.78, '#851b2b');
    },
    download() {
        const canvas = this.$refs.canvas;
        if (!canvas) return;
        const link = document.createElement('a');
        link.download = `tiket-${this.guestName.toLowerCase().replace(/[^a-z0-9]+/g, '-')}.png`;
        link.href = canvas.toDataURL('image/png');
        link.click();
    },
}));

Alpine.data('qrScanner', (config) => ({
    open: false,
    stream: null,
    rafId: null,
    frame: 0,
    lock: false,
    phase: 'idle',
    errorMessage: '',
    manualCode: '',
    result: null,
    checkedIn: Number(config.checkedIn || 0),
    total: Number(config.total || 0),
    dismissTimer: null,
    async start() {
        this.open = true;
        this.phase = 'starting';
        this.result = null;
        this.errorMessage = '';
        try {
            this.stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' }, audio: false });
            const video = this.$refs.video;
            video.srcObject = this.stream;
            await video.play();
            this.phase = 'scanning';
            this.loop();
        } catch {
            this.phase = 'denied';
            this.errorMessage = 'Kamera tidak bisa dibuka. Izinkan akses kamera di browser, atau ketik kode tamu di bawah.';
        }
    },
    stop() {
        this.open = false;
        this.phase = 'idle';
        if (this.rafId) {
            window.cancelAnimationFrame(this.rafId);
            this.rafId = null;
        }
        if (this.dismissTimer) {
            window.clearTimeout(this.dismissTimer);
            this.dismissTimer = null;
        }
        if (this.stream) {
            this.stream.getTracks().forEach((track) => track.stop());
            this.stream = null;
        }
        this.result = null;
        this.lock = false;
    },
    loop() {
        if (!this.open) return;
        const video = this.$refs.video;
        const canvas = this.$refs.sampler;
        if (video && canvas && video.readyState >= 2 && !this.lock) {
            this.frame += 1;
            if (this.frame % 3 === 0) {
                const width = 480;
                const height = Math.round((video.videoHeight / video.videoWidth) * width) || 360;
                canvas.width = width;
                canvas.height = height;
                const ctx = canvas.getContext('2d', { willReadFrequently: true });
                if (ctx) {
                    ctx.drawImage(video, 0, 0, width, height);
                    const data = ctx.getImageData(0, 0, width, height);
                    const code = jsQR(data.data, data.width, data.height, { inversionAttempts: 'dontInvert' });
                    if (code && code.data) {
                        this.submit(code.data.trim());
                    }
                }
            }
        }
        this.rafId = window.requestAnimationFrame(() => this.loop());
    },
    submitManual() {
        const code = this.manualCode.trim();
        if (code === '') return;
        this.manualCode = '';
        this.submit(code);
    },
    beep(ok) {
        try {
            const audio = new (window.AudioContext || window.webkitAudioContext)();
            const osc = audio.createOscillator();
            const gain = audio.createGain();
            osc.type = 'sine';
            osc.frequency.value = ok ? 880 : 240;
            gain.gain.value = 0.08;
            osc.connect(gain);
            gain.connect(audio.destination);
            osc.start();
            osc.stop(audio.currentTime + (ok ? 0.16 : 0.3));
        } catch {
            return;
        }
        if (navigator.vibrate) {
            navigator.vibrate(ok ? 60 : [80, 60, 80]);
        }
    },
    async submit(token) {
        if (this.lock) return;
        this.lock = true;
        try {
            const res = await fetch(config.url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                },
                body: JSON.stringify({ checkin_token: token }),
            });
            const data = await res.json();
            this.result = data;
            if (typeof data.checked_in === 'number') {
                this.checkedIn = data.checked_in;
            }
            this.beep(data.status === 'ok');
        } catch {
            this.result = { status: 'error', message: 'Koneksi bermasalah. Coba pindai lagi.' };
            this.beep(false);
        }
        this.dismissTimer = window.setTimeout(() => this.dismissResult(), scanDismissDelay(this.result));
    },
    dismissResult() {
        this.result = null;
        this.lock = false;
        if (this.dismissTimer) {
            window.clearTimeout(this.dismissTimer);
            this.dismissTimer = null;
        }
    },
}));

function scanDismissDelay(result) {
    return result && result.status === 'ok' ? 4200 : 3000;
}

Alpine.data('landingNav', () => ({
    navOpen: false,
    floating: false,
    panelOpen: false,
    rafId: null,
    init() {
        this.update();
        window.addEventListener('scroll', () => {
            if (this.rafId !== null) return;
            this.rafId = window.requestAnimationFrame(() => {
                this.rafId = null;
                this.update();
            });
        }, { passive: true });
    },
    update() {
        this.floating = window.scrollY > 320;
        if (!this.floating) {
            this.panelOpen = false;
        }
    },
}));

Alpine.data('landingMusicPlayer', (config) => ({
    playing: false,
    audioUrl: config.audioUrl || '',
    youtubeId: config.youtubeId || '',
    startSeconds: Number(config.startSeconds || 0),
    ytPlayer: null,
    ytReady: false,
    pendingPlay: false,
    init() {
        if (this.youtubeId) {
            ensureYouTubeApi().then((YT) => {
                if (!this.$refs.ytMount) {
                    return;
                }
                this.ytPlayer = new YT.Player(this.$refs.ytMount, {
                    height: '1',
                    width: '1',
                    videoId: this.youtubeId,
                    playerVars: {
                        autoplay: 0,
                        controls: 0,
                        loop: 1,
                        playlist: this.youtubeId,
                        start: this.startSeconds,
                        playsinline: 1,
                    },
                    events: {
                        onReady: () => {
                            this.ytReady = true;
                            if (this.pendingPlay) {
                                this.toggle();
                            }
                        },
                        onStateChange: (ev) => {
                            if (ev.data === YT.PlayerState.ENDED) {
                                this.ytPlayer.seekTo(this.startSeconds, true);
                                this.ytPlayer.playVideo();
                            }
                        },
                    },
                });
            });
        }
    },
    toggle() {
        if (this.youtubeId) {
            if (!this.ytReady || !this.ytPlayer) {
                this.pendingPlay = true;
                return;
            }
            if (this.playing) {
                this.ytPlayer.pauseVideo();
                this.playing = false;
            } else {
                this.ytPlayer.seekTo(this.startSeconds, true);
                this.ytPlayer.playVideo();
                this.playing = true;
                this.pendingPlay = false;
            }
            return;
        }
        const el = this.$refs.bgm;
        if (!el) return;
        if (this.playing) {
            el.pause();
            this.playing = false;
        } else {
            el.play().then(() => { this.playing = true; }).catch(() => {});
        }
    },
}));

Alpine.data('chatRoom', (config) => ({
    viewerRole: config.viewerRole,
    pollUrl: config.pollUrl,
    sendUrl: config.sendUrl,
    messages: config.initialMessages || [],
    draft: '',
    sending: false,
    pollTimer: null,
    init() {
        this.$nextTick(() => this.scrollToBottom());
        this.pollTimer = window.setInterval(() => this.refresh(), 3000);
    },
    destroy() {
        if (this.pollTimer) {
            window.clearInterval(this.pollTimer);
        }
    },
    scrollToBottom() {
        const el = this.$refs.scroller;
        if (el) {
            el.scrollTop = el.scrollHeight;
        }
    },
    async refresh() {
        try {
            const res = await fetch(this.pollUrl, { headers: { Accept: 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();
            const prevLen = this.messages.length;
            this.messages = data.messages || [];
            if (this.messages.length !== prevLen) {
                this.$nextTick(() => this.scrollToBottom());
            }
        } catch {
            return;
        }
    },
    async send() {
        const body = this.draft.trim();
        if (!body || this.sending) return;
        this.sending = true;
        try {
            const res = await fetch(this.sendUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                },
                body: JSON.stringify({ body }),
            });
            if (!res.ok) return;
            const data = await res.json();
            if (data.message) {
                this.messages.push(data.message);
                this.draft = '';
                this.$nextTick(() => this.scrollToBottom());
            }
        } finally {
            this.sending = false;
        }
    },
}));

Alpine.data('appleStoryStage', () => ({
    step: 0,
    rafId: null,
    scrollHandler: null,
    init() {
        this.updateStep();
        this.scrollHandler = () => {
            if (this.rafId !== null) {
                return;
            }
            this.rafId = window.requestAnimationFrame(() => {
                this.rafId = null;
                this.updateStep();
            });
        };
        window.addEventListener('scroll', this.scrollHandler, { passive: true });
    },
    destroy() {
        if (this.scrollHandler) {
            window.removeEventListener('scroll', this.scrollHandler);
        }
        if (this.rafId !== null) {
            window.cancelAnimationFrame(this.rafId);
        }
    },
    updateStep() {
        const el = this.$refs.track;
        if (!el) return;
        const rect = el.getBoundingClientRect();
        const scrollable = Math.max(1, el.offsetHeight - window.innerHeight);
        const progress = Math.min(1, Math.max(0, -rect.top / scrollable));
        if (progress < 0.34) {
            this.step = 0;
        } else if (progress < 0.68) {
            this.step = 1;
        } else {
            this.step = 2;
        }
    },
    copyState(index) {
        if (this.step === index) {
            return 'apple-stage-copy-active';
        }
        return this.step > index ? 'apple-stage-copy-above' : 'apple-stage-copy-below';
    },
}));

Alpine.data('imageCropper', (config = {}) => ({
    open: false,
    aspect: config.defaultAspect || '3:4',
    presets: [
        { id: '3:4', label: '3:4 Potret', w: 3, h: 4 },
        { id: '4:5', label: '4:5 Kartu', w: 4, h: 5 },
        { id: '1:1', label: '1:1 Kotak', w: 1, h: 1 },
        { id: '16:9', label: '16:9 Lebar', w: 16, h: 9 },
    ],
    img: null,
    fileName: 'photo.jpg',
    zoom: 1,
    offsetX: 0,
    offsetY: 0,
    dragging: false,
    lastX: 0,
    lastY: 0,
    previewDataUrl: '',
    sizeInfo: '',
    openFromEvent(event) {
        const file = event.target.files?.[0];
        if (!file || !file.type.startsWith('image/')) {
            return;
        }
        this.fileName = file.name.replace(/\.[^.]+$/, '') + '.jpg';
        const reader = new FileReader();
        reader.onload = () => {
            const image = new Image();
            image.onload = () => {
                this.img = image;
                this.zoom = 1;
                this.offsetX = 0;
                this.offsetY = 0;
                this.open = true;
                this.$nextTick(() => this.draw());
            };
            image.src = String(reader.result);
        };
        reader.readAsDataURL(file);
    },
    reopen() {
        if (!this.img) return;
        this.open = true;
        this.$nextTick(() => this.draw());
    },
    setAspect(id) {
        this.aspect = id;
        this.offsetX = 0;
        this.offsetY = 0;
        this.$nextTick(() => this.draw());
    },
    currentDims() {
        const preset = this.presets.find((p) => p.id === this.aspect) || this.presets[0];
        const base = 300;
        if (preset.w >= preset.h) {
            return { cw: base, ch: Math.round((base * preset.h) / preset.w) };
        }
        return { cw: Math.round((base * preset.w) / preset.h), ch: base };
    },
    draw() {
        const canvas = this.$refs.previewCanvas;
        if (!canvas || !this.img) return;
        const { cw, ch } = this.currentDims();
        canvas.width = cw;
        canvas.height = ch;
        const ctx = canvas.getContext('2d');
        if (!ctx) return;

        const baseScale = Math.max(cw / this.img.width, ch / this.img.height);
        const scale = baseScale * this.zoom;
        const drawW = this.img.width * scale;
        const drawH = this.img.height * scale;

        const maxShiftX = Math.max(0, (drawW - cw) / 2);
        const maxShiftY = Math.max(0, (drawH - ch) / 2);
        this.offsetX = Math.max(-maxShiftX, Math.min(maxShiftX, this.offsetX));
        this.offsetY = Math.max(-maxShiftY, Math.min(maxShiftY, this.offsetY));

        const dx = (cw - drawW) / 2 + this.offsetX;
        const dy = (ch - drawH) / 2 + this.offsetY;

        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, cw, ch);
        ctx.drawImage(this.img, dx, dy, drawW, drawH);
    },
    startDrag(event) {
        this.dragging = true;
        this.lastX = event.clientX;
        this.lastY = event.clientY;
    },
    onDrag(event) {
        if (!this.dragging) return;
        this.offsetX += event.clientX - this.lastX;
        this.offsetY += event.clientY - this.lastY;
        this.lastX = event.clientX;
        this.lastY = event.clientY;
        this.draw();
    },
    endDrag() {
        this.dragging = false;
    },
    cancel() {
        this.open = false;
    },
    apply() {
        if (!this.img) return;
        const { cw, ch } = this.currentDims();
        const outMax = 1400;
        const factor = outMax / Math.max(cw, ch);
        const outCanvas = document.createElement('canvas');
        outCanvas.width = Math.round(cw * factor);
        outCanvas.height = Math.round(ch * factor);
        const ctx = outCanvas.getContext('2d');
        if (!ctx) return;

        const baseScale = Math.max(outCanvas.width / this.img.width, outCanvas.height / this.img.height);
        const scale = baseScale * this.zoom;
        const drawW = this.img.width * scale;
        const drawH = this.img.height * scale;
        const dx = (outCanvas.width - drawW) / 2 + this.offsetX * factor;
        const dy = (outCanvas.height - drawH) / 2 + this.offsetY * factor;

        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, outCanvas.width, outCanvas.height);
        ctx.drawImage(this.img, dx, dy, drawW, drawH);

        outCanvas.toBlob((blob) => {
            if (!blob) return;
            const file = new File([blob], this.fileName, { type: 'image/jpeg' });
            const dt = new DataTransfer();
            dt.items.add(file);
            this.$refs.input.files = dt.files;
            this.previewDataUrl = outCanvas.toDataURL('image/jpeg', 0.72);
            this.sizeInfo = `${outCanvas.width}x${outCanvas.height} px (${Math.max(1, Math.round(blob.size / 1024))} KB terkompresi)`;
            this.open = false;
        }, 'image/jpeg', 0.82);
    },
}));

Alpine.start();
