<?php

namespace App\Services\Settings;

use App\Exceptions\MissingSettingException;
use App\Models\AppSetting;
use App\Services\Activity\ActivityLogService;
use Illuminate\Support\Collection;

class SettingService
{
    public function __construct(
        private readonly ActivityLogService $activityLog,
    ) {
    }

    public function requireString(string $key): string
    {
        $row = AppSetting::query()->where('setting_key', $key)->first();
        if ($row === null || trim($row->value) === '') {
            throw MissingSettingException::forKey($key);
        }

        return $row->value;
    }

    public function optionalString(string $key): ?string
    {
        $row = AppSetting::query()->where('setting_key', $key)->first();
        if ($row === null || trim($row->value) === '') {
            return null;
        }

        return $row->value;
    }

    public function requireInt(string $key): int
    {
        $raw = $this->requireString($key);
        if (! preg_match('/^-?[0-9]+$/', trim($raw))) {
            throw MissingSettingException::invalidValue($key, 'integer');
        }

        return (int) trim($raw);
    }

    public function requireBool(string $key): bool
    {
        $raw = strtolower(trim($this->requireString($key)));
        if (in_array($raw, ['1', 'true', 'yes'], true)) {
            return true;
        }
        if (in_array($raw, ['0', 'false', 'no'], true)) {
            return false;
        }

        throw MissingSettingException::invalidValue($key, 'boolean');
    }

    public function getGroupMap(string $group): array
    {
        return AppSetting::query()
            ->where('setting_group', $group)
            ->pluck('value', 'setting_key')
            ->all();
    }

    public function allGrouped(): Collection
    {
        return AppSetting::query()
            ->orderBy('setting_group')
            ->orderBy('id')
            ->get()
            ->groupBy('setting_group');
    }

    public function upsert(
        string $key,
        string $group,
        string $label,
        string $value,
        string $valueType,
        ?int $actorUserId = null,
    ): AppSetting {
        $existing = AppSetting::query()->where('setting_key', $key)->first();
        $oldValue = $existing?->value;

        $setting = AppSetting::query()->updateOrCreate(
            ['setting_key' => $key],
            [
                'setting_group' => $group,
                'label' => $label,
                'value' => $value,
                'value_type' => $valueType,
                'updated_by' => $actorUserId,
            ],
        );

        if ($actorUserId !== null) {
            $this->activityLog->record(
                actorUserId: $actorUserId,
                module: 'settings',
                action: 'update_setting',
                entityType: 'app_setting',
                entityId: (string) $setting->id,
                summary: "Memperbarui pengaturan {$label} ({$key})",
                changes: ['old' => $oldValue, 'new' => $value],
            );
        }

        return $setting;
    }

    public function deleteKey(string $key, ?int $actorUserId = null): void
    {
        $existing = AppSetting::query()->where('setting_key', $key)->first();
        if ($existing === null) {
            return;
        }

        $label = $existing->label;
        $id = (string) $existing->id;
        $existing->delete();

        if ($actorUserId !== null) {
            $this->activityLog->record(
                actorUserId: $actorUserId,
                module: 'settings',
                action: 'delete_setting',
                entityType: 'app_setting',
                entityId: $id,
                summary: "Menghapus pengaturan {$label} ({$key})",
            );
        }
    }
}
