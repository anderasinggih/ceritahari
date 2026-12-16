<?php

namespace App\Services\Invitations;

use App\Models\Invitation;
use App\Models\Package;
use App\Models\Theme;
use RuntimeException;

class QuotaGuardService
{
    public function ensureCanAddGuest(Invitation $invitation): void
    {
        $package = $invitation->package;
        if ($package === null || $package->max_guests === null) {
            return;
        }

        $currentCount = $invitation->guests()->count();
        if ($currentCount >= $package->max_guests) {
            throw new RuntimeException("Batas tamu paket {$package->name} adalah {$package->max_guests} tamu.");
        }
    }

    public function ensureCanAddGalleryPhoto(Invitation $invitation): void
    {
        $package = $invitation->package;
        if ($package === null) {
            return;
        }

        $currentCount = $invitation->galleries()->count();
        if ($currentCount >= $package->max_gallery_photos) {
            throw new RuntimeException("Batas galeri foto paket {$package->name} adalah {$package->max_gallery_photos} foto.");
        }
    }

    public function ensureCanUploadCoverVideo(Invitation $invitation): void
    {
        $package = $invitation->package;
        if ($package === null) {
            return;
        }

        if (! $package->allow_cover_video) {
            throw new RuntimeException("Video sampul looping belum termasuk di paket {$package->name}.");
        }
    }

    public function ensureThemeAllowedForPackage(Theme $theme, Package $package): void
    {
        if (! $package->allowsThemeTier($theme->tier_level)) {
            throw new RuntimeException("Tema {$theme->name} (tier {$theme->tier_level}) belum termasuk di paket {$package->name}.");
        }
    }

    public function ensureInvitationFitsPackage(Invitation $invitation, Package $package): void
    {
        $this->ensureThemeAllowedForPackage($invitation->theme, $package);

        if ($package->max_guests !== null && $invitation->guests()->count() > $package->max_guests) {
            throw new RuntimeException("Jumlah tamu saat ini melebihi batas paket {$package->name} ({$package->max_guests} tamu).");
        }

        if ($invitation->galleries()->count() > $package->max_gallery_photos) {
            throw new RuntimeException("Jumlah foto galeri saat ini melebihi batas paket {$package->name} ({$package->max_gallery_photos} foto).");
        }

        if ($invitation->custom_music_path !== null && ! $package->allow_custom_music) {
            throw new RuntimeException("Musik custom tidak termasuk di paket {$package->name}. Hapus musik custom atau pilih paket lain.");
        }

        if ($invitation->cover_video_path !== null && ! $package->allow_cover_video) {
            throw new RuntimeException("Video sampul looping tidak termasuk di paket {$package->name}. Hapus video sampul atau pilih paket lain.");
        }
    }
}
