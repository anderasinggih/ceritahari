<?php

namespace App\Services\Invitations;

use App\Models\EventType;
use App\Models\Invitation;
use App\Models\InvitationSection;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class InvitationService
{
    public function createDraft(User $user, array $data): Invitation
    {
        $slug = Str::slug((string) $data['slug']);
        if ($slug === '' || SlugGuard::isReserved($slug)) {
            throw new InvalidArgumentException('Alamat tautan (slug) tidak diizinkan atau menggunakan nama sistem.');
        }

        $eventType = EventType::query()
            ->whereKey($data['event_type_id'])
            ->where('is_active', true)
            ->firstOrFail();

        return DB::transaction(function () use ($user, $data, $slug, $eventType) {
            $invitation = Invitation::query()->create([
                'user_id' => $user->id,
                'event_type_id' => $eventType->id,
                'theme_id' => $data['theme_id'],
                'slug' => $slug,
                'title' => trim($data['title']),
                'event_date' => $data['event_date'] ?? null,
                'timezone' => 'Asia/Jakarta',
                'status' => 'draft',
            ]);

            $sections = $eventType->default_sections_json ?? [];
            foreach ($sections as $index => $section) {
                $key = (string) ($section['key'] ?? '');
                if ($key === '') {
                    continue;
                }

                InvitationSection::query()->create([
                    'invitation_id' => $invitation->id,
                    'section_key' => $key,
                    'title' => (string) ($section['title'] ?? ucfirst($key)),
                    'content_json' => $this->initialContentForSection($key, $invitation->title),
                    'is_enabled' => (bool) ($section['enabled'] ?? true),
                    'sort_order' => $index + 1,
                ]);
            }

            return $invitation->load('sections');
        });
    }

    public function syncSections(Invitation $invitation, array $sectionsInput): void
    {
        DB::transaction(function () use ($invitation, $sectionsInput) {
            foreach ($invitation->sections as $section) {
                $payload = $sectionsInput[$section->id] ?? null;
                if ($payload === null) {
                    continue;
                }

                $section->update([
                    'title' => trim((string) ($payload['title'] ?? $section->title)),
                    'is_enabled' => ! empty($payload['is_enabled']),
                    'sort_order' => max(1, (int) ($payload['sort_order'] ?? $section->sort_order)),
                    'content_json' => [
                        'heading' => trim((string) ($payload['heading'] ?? '')),
                        'subheading' => trim((string) ($payload['subheading'] ?? '')),
                        'body' => trim((string) ($payload['body'] ?? '')),
                        'primary_name' => trim((string) ($payload['primary_name'] ?? '')),
                        'primary_detail' => trim((string) ($payload['primary_detail'] ?? '')),
                        'secondary_name' => trim((string) ($payload['secondary_name'] ?? '')),
                        'secondary_detail' => trim((string) ($payload['secondary_detail'] ?? '')),
                    ],
                ]);
            }
        });
    }

    private function initialContentForSection(string $key, string $title): array
    {
        return [
            'heading' => $key === 'cover' ? $title : '',
            'subheading' => '',
            'body' => '',
            'primary_name' => '',
            'primary_detail' => '',
            'secondary_name' => '',
            'secondary_detail' => '',
        ];
    }
}
