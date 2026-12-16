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
        if (this.armed && !this.opened && event.deltaY > 24) {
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
        if (this.armed && !this.opened && this.touchStartY - currentY > 36) {
            this.openInvitation(true);
        }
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

Alpine.start();
