<?php

namespace App\Services\Chat;

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SupportChatService
{
    public function forCustomer(User $user): ChatConversation
    {
        return ChatConversation::query()->firstOrCreate(
            ['user_id' => $user->id],
            [
                'admin_unread_count' => 0,
                'customer_unread_count' => 0,
            ],
        );
    }

    public function send(ChatConversation $conversation, User $sender, string $senderRole, string $body): ChatMessage
    {
        return DB::transaction(function () use ($conversation, $sender, $senderRole, $body) {
            $locked = ChatConversation::query()->lockForUpdate()->findOrFail($conversation->id);

            $message = ChatMessage::query()->create([
                'conversation_id' => $locked->id,
                'sender_id' => $sender->id,
                'sender_role' => $senderRole,
                'body' => trim($body),
                'created_at' => now(),
            ]);

            $updates = ['last_message_at' => $message->created_at];
            if ($senderRole === 'customer') {
                $updates['admin_unread_count'] = $locked->admin_unread_count + 1;
            } else {
                $updates['customer_unread_count'] = $locked->customer_unread_count + 1;
            }

            $locked->update($updates);

            return $message->load('sender');
        });
    }

    public function markReadFor(ChatConversation $conversation, string $viewerRole): void
    {
        $oppositeRole = $viewerRole === 'admin' ? 'customer' : 'admin';

        $conversation->messages()
            ->where('sender_role', $oppositeRole)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        if ($viewerRole === 'admin' && $conversation->admin_unread_count > 0) {
            $conversation->update(['admin_unread_count' => 0]);
        } elseif ($viewerRole === 'customer' && $conversation->customer_unread_count > 0) {
            $conversation->update(['customer_unread_count' => 0]);
        }
    }

    public function serializeMessage(ChatMessage $message): array
    {
        return [
            'id' => $message->id,
            'sender_role' => $message->sender_role,
            'sender_name' => $message->sender?->name ?? ($message->sender_role === 'admin' ? 'Admin' : 'Pelanggan'),
            'body' => $message->body,
            'read' => $message->read_at !== null,
            'time' => $message->created_at->format('H:i'),
            'date' => $message->created_at->format('d M Y'),
        ];
    }
}
