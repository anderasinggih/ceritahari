import Alpine from 'alpinejs';
import QRCode from 'qrcode';
import jsQR from 'jsqr';

window.Alpine = Alpine;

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

Alpine.start();
