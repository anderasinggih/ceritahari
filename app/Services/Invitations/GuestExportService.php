<?php

namespace App\Services\Invitations;

use App\Models\Invitation;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GuestExportService
{
    public function downloadCsv(Invitation $invitation): StreamedResponse
    {
        $guests = $invitation->guests()->orderBy('name')->get();
        $filename = 'tamu-rsvp-'.$invitation->slug.'.csv';

        return response()->streamDownload(function () use ($guests) {
            $out = fopen('php://output', 'w');
            if ($out === false) {
                return;
            }
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'Nama',
                'Grup',
                'WhatsApp',
                'Kuota',
                'Status RSVP',
                'Jumlah Hadir',
                'Sesi Acara',
                'Catatan Tamu',
                'Kode Check-in',
                'Waktu Check-in',
            ]);

            foreach ($guests as $guest) {
                fputcsv($out, [
                    $guest->name,
                    $guest->group_label ?? '-',
                    $guest->phone ?? '-',
                    $guest->quota,
                    $guest->rsvp_status,
                    $guest->attending_count,
                    $guest->rsvp_session ?? '-',
                    $guest->rsvp_note ?? '-',
                    $guest->checkin_token,
                    $guest->checked_in_at?->format('Y-m-d H:i') ?? '-',
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
