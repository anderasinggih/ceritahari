<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatConversation;
use App\Services\Chat\SupportChatService;
use App\Services\Settings\SettingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
        private readonly SupportChatService $chat,
    ) {
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $selectedId = (int) $request->query('c', 0);

        $query = ChatConversation::query()
            ->with(['user', 'latestMessage'])
            ->orderByDesc('last_message_at')
            ->orderByDesc('id');

        if ($search !== '') {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $conversations = $query->get();
        $activeConversation = $selectedId > 0
            ? $conversations->firstWhere('id', $selectedId)
            : $conversations->first();

        $initialMessages = [];
        if ($activeConversation !== null) {
            $this->chat->markReadFor($activeConversation, 'admin');
            $initialMessages = $activeConversation->messages()
                ->with('sender')
                ->get()
                ->map(fn ($m) => $this->chat->serializeMessage($m))
                ->values()
                ->all();
        }

        return view('admin.chat.index', [
            'siteName' => $this->settings->requireString('site_name'),
            'conversations' => $conversations,
            'activeConversation' => $activeConversation,
            'hasExplicitSelection' => $selectedId > 0,
            'initialMessages' => $initialMessages,
            'search' => $search,
        ]);
    }

    public function messages(ChatConversation $conversation): JsonResponse
    {
        $this->chat->markReadFor($conversation, 'admin');

        $messages = $conversation->messages()
            ->with('sender')
            ->get()
            ->map(fn ($m) => $this->chat->serializeMessage($m))
            ->values()
            ->all();

        return response()->json(['messages' => $messages]);
    }

    public function store(Request $request, ChatConversation $conversation): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'min:1', 'max:2000'],
        ]);

        $message = $this->chat->send($conversation, $request->user(), 'admin', $validated['body']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $this->chat->serializeMessage($message),
            ], 201);
        }

        return back();
    }
}
