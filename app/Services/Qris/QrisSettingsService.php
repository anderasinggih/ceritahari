<?php

namespace App\Services\Qris;

use App\Services\Settings\SettingService;
use InvalidArgumentException;
use RuntimeException;

class QrisSettingsService
{
    public const SETTING_KEY = 'qris_static_payload';

    public function __construct(
        private readonly SettingService $settings,
    ) {
    }

    public function getInfo(): ?array
    {
        $payload = $this->settings->optionalString(self::SETTING_KEY);
        if ($payload === null) {
            return null;
        }

        $validation = QrisValidator::validate($payload);
        if (! $validation['valid']) {
            throw new RuntimeException('Payload QRIS Statis tersimpan tidak valid: '.implode(' ', $validation['errors']));
        }

        $parsed = QrisParser::parse($payload);

        return [
            'payload' => $payload,
            'merchant_name' => $parsed['merchantName'],
            'merchant_city' => $parsed['merchantCity'],
            'point_of_initiation' => $parsed['pointOfInitiation'],
        ];
    }

    public function requireStaticPayload(): string
    {
        $info = $this->getInfo();
        if ($info === null) {
            throw new RuntimeException('QRIS Statis belum diatur oleh admin. Silakan lengkapi di menu Admin -> QRIS Statis.');
        }

        return $info['payload'];
    }

    public function save(string $rawPayload, int $actorUserId): array
    {
        $cleaned = trim($rawPayload);
        $validation = QrisValidator::validate($cleaned);
        if (! $validation['valid']) {
            throw new InvalidArgumentException(implode(' ', $validation['errors']));
        }

        $this->settings->upsert(
            key: self::SETTING_KEY,
            group: 'payments',
            label: 'Payload QRIS Statis',
            value: $cleaned,
            valueType: 'text',
            actorUserId: $actorUserId,
        );

        $parsed = QrisParser::parse($cleaned);

        return [
            'payload' => $cleaned,
            'merchant_name' => $parsed['merchantName'],
            'merchant_city' => $parsed['merchantCity'],
        ];
    }

    public function delete(int $actorUserId): void
    {
        $this->settings->deleteKey(self::SETTING_KEY, $actorUserId);
    }
}
