'use client';

import { useRouter } from 'next/navigation';
import { useState } from 'react';

interface SettingItem {
    settingKey: string;
    settingGroup: string;
    label: string;
    value: string;
    valueType: 'string' | 'text' | 'integer' | 'boolean';
}

const GROUP_LABELS: Record<string, string> = {
    branding: 'Brand',
    landing: 'Halaman Depan',
    contact: 'Kontak',
    footer: 'Footer',
    social: 'Media Sosial',
    checkout: 'Pembayaran',
    invitation: 'Undangan',
};

const GROUP_ORDER = ['branding', 'landing', 'contact', 'footer', 'social', 'checkout', 'invitation'];

const HINTS: Record<string, string> = {
    admin_whatsapp: 'Tombol WhatsApp di footer akan membuka chat ke nomor ini. Format 08...',
    contact_whatsapp_message: 'Teks awal saat pengunjung membuka chat WhatsApp.',
    footer_menu_links: 'Satu tautan per baris, format: Nama | alamat. Contoh: Tema | /#tema',
    footer_copyright: 'Gunakan {year} untuk tahun otomatis dan {site_name} untuk nama brand.',
    office_maps_url: 'Tempel link Google Maps agar muncul tombol Lihat di peta.',
    social_instagram: 'Isi username atau link lengkap. Kosongkan jika tidak dipakai.',
    social_tiktok: 'Isi username atau link lengkap. Kosongkan jika tidak dipakai.',
    social_facebook: 'Isi nama halaman atau link lengkap. Kosongkan jika tidak dipakai.',
    social_youtube: 'Isi nama channel atau link lengkap. Kosongkan jika tidak dipakai.',
    social_x: 'Isi username atau link lengkap. Kosongkan jika tidak dipakai.',
};

export function SiteSettingsClient({
    items,
    musicTracks,
}: {
    items: SettingItem[];
    musicTracks: Array<{ id: number; title: string; artist: string }>;
}) {
    const router = useRouter();
    const [values, setValues] = useState<Record<string, string>>(() => {
        const init: Record<string, string> = {};
        for (const it of items) init[it.settingKey] = it.value;
        return init;
    });
    const [status, setStatus] = useState('');
    const [err, setErr] = useState('');
    const [busy, setBusy] = useState(false);

    const groups = new Map<string, SettingItem[]>();
    for (const it of items) {
        const arr = groups.get(it.settingGroup) ?? [];
        arr.push(it);
        groups.set(it.settingGroup, arr);
    }

    const orderedGroups = Array.from(groups.entries()).sort(([a], [b]) => {
        const ia = GROUP_ORDER.indexOf(a);
        const ib = GROUP_ORDER.indexOf(b);
        return (ia === -1 ? 99 : ia) - (ib === -1 ? 99 : ib);
    });

    const save = async (e: React.FormEvent) => {
        e.preventDefault();
        setBusy(true);
        setErr('');
        setStatus('');
        try {
            const res = await fetch('/api/admin/settings', {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ settings: values }),
            });
            const data = await res.json();
            if (!res.ok) {
                setErr(data.error || 'Gagal menyimpan pengaturan.');
                return;
            }
            setStatus(data.message);
            router.refresh();
        } finally {
            setBusy(false);
        }
    };

    return (
        <form onSubmit={save} className="max-w-3xl space-y-6">
            {status && <div className="rounded-xl bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-800">{status}</div>}
            {err && <div className="rounded-xl bg-red-50 px-4 py-3 text-xs font-medium text-red-800">{err}</div>}

            {orderedGroups.map(([group, list]) => (
                <div key={group} className="ui-card p-6">
                    <h2 className="border-b border-cream-300 pb-3 text-sm font-semibold dark:border-zinc-800">
                        {GROUP_LABELS[group] || group}
                    </h2>
                    <div className="mt-4 space-y-4">
                        {list.map((item) => (
                            <div key={item.settingKey}>
                                <label htmlFor={`set_${item.settingKey}`} className="ui-label">
                                    {item.label}
                                </label>
                                {HINTS[item.settingKey] && (
                                    <p className="mt-0.5 text-[11px] text-cocoa-400">{HINTS[item.settingKey]}</p>
                                )}
                                {item.valueType === 'boolean' ? (
                                    <label className="mt-2 flex items-center gap-2 text-sm">
                                        <input
                                            id={`set_${item.settingKey}`}
                                            type="checkbox"
                                            checked={values[item.settingKey] === '1'}
                                            onChange={(e) => setValues({ ...values, [item.settingKey]: e.target.checked ? '1' : '0' })}
                                        />
                                        <span>Aktifkan</span>
                                    </label>
                                ) : item.settingKey === 'landing_music_track_id' ? (
                                    <select
                                        id={`set_${item.settingKey}`}
                                        value={values[item.settingKey] || ''}
                                        onChange={(e) => setValues({ ...values, [item.settingKey]: e.target.value })}
                                        className="ui-input ui-select mt-1.5"
                                    >
                                        <option value="">Tidak memilih musik koleksi</option>
                                        {musicTracks.map((tr) => (
                                            <option key={tr.id} value={tr.id}>{tr.title} ({tr.artist})</option>
                                        ))}
                                    </select>
                                ) : item.valueType === 'text' ? (
                                    <textarea
                                        id={`set_${item.settingKey}`}
                                        rows={4}
                                        value={values[item.settingKey] || ''}
                                        onChange={(e) => setValues({ ...values, [item.settingKey]: e.target.value })}
                                        className="ui-input mt-1.5"
                                    />
                                ) : (
                                    <input
                                        id={`set_${item.settingKey}`}
                                        type={item.valueType === 'integer' ? 'number' : 'text'}
                                        value={values[item.settingKey] || ''}
                                        onChange={(e) => setValues({ ...values, [item.settingKey]: e.target.value })}
                                        className="ui-input mt-1.5"
                                    />
                                )}
                            </div>
                        ))}
                    </div>
                </div>
            ))}

            <button type="submit" disabled={busy} className="ui-btn ui-btn-primary ui-btn-md">
                {busy ? 'Menyimpan...' : 'Simpan Pengaturan'}
            </button>
        </form>
    );
}
