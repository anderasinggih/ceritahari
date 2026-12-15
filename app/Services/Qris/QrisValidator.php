<?php

namespace App\Services\Qris;

class QrisValidator
{
    public static function validate(string $qrisString): array
    {
        $cleaned = trim($qrisString);
        $errors = [];

        if ($cleaned === '') {
            return ['valid' => false, 'errors' => ['Payload QRIS tidak boleh kosong.']];
        }

        $parsed = QrisParser::parse($cleaned);
        $elements = $parsed['elements'];

        if (count($elements) === 0) {
            return ['valid' => false, 'errors' => ['Format TLV QRIS tidak dapat dibaca.']];
        }

        $reconstructedLength = 0;
        foreach ($elements as $el) {
            $reconstructedLength += 4 + $el['length'];
        }
        if ($reconstructedLength !== strlen($cleaned)) {
            $errors[] = 'Struktur panjang TLV QRIS tidak konsisten.';
        }

        if ($parsed['payloadFormatIndicator'] !== '01') {
            $errors[] = 'Tag 00 (Payload Format Indicator) harus bernilai 01.';
        }

        if ($parsed['currency'] !== '360') {
            $errors[] = 'Tag 53 (Mata Uang) harus bernilai 360 (IDR).';
        }

        if ($parsed['countryCode'] !== 'ID') {
            $errors[] = 'Tag 58 (Kode Negara) harus bernilai ID.';
        }

        if ($parsed['merchantName'] === '') {
            $errors[] = 'Tag 59 (Nama Merchant) wajib ada di payload QRIS.';
        }

        if ($parsed['merchantCity'] === '') {
            $errors[] = 'Tag 60 (Kota Merchant) wajib ada di payload QRIS.';
        }

        if (strlen($parsed['crc']) !== 4) {
            $errors[] = 'Tag 63 (CRC16) harus 4 karakter heksadesimal.';
        } else {
            $crcPrefix = substr($cleaned, 0, strlen($cleaned) - 4);
            $expectedCrc = QrisCrc16::calculate($crcPrefix);
            if (strtoupper($parsed['crc']) !== $expectedCrc) {
                $errors[] = "Checksum CRC16 tidak cocok (terbaca {$parsed['crc']}, seharusnya {$expectedCrc}).";
            }
        }

        return [
            'valid' => count($errors) === 0,
            'errors' => $errors,
        ];
    }
}
