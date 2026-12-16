<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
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
        $conversation = $this->chat->forCustomer($request->user());
        $this->chat->markReadFor($conversation, 'customer');

        $messages = $conversation->messages()
            ->with('sender')
            ->get()
            ->map(fn ($m) => $this->chat->serializeMessage($m))
            ->values()
            ->all();

        return view('customer.chat.index', [
            'siteName' => $this->settings->requireString('site_name'),
            'conversation' => $conversation,
            'initialMessages' => $messages,
        ]);
    }

    public function messages(Request $request): JsonResponse
    {
        $conversation = $this->chat->forCustomer($request->user());
        $this->chat->markReadFor($conversation, 'customer');

        $messages = $conversation->messages()
            ->with('sender')
            ->get()
            ->map(fn ($m) => $this->chat->serializeMessage($m))
            ->values()
            ->all();

        return response()->json(['messages' => $messages]);
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'min:1', 'max:2000'],
        ]);

        $conversation = $this->chat->forCustomer($request->user());
        $message = $this->chat->send($conversation, $request->user(), 'customer', $validated['body']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $this->chat->serializeMessage($message),
            ], 201);
        }

        return back();
    }
}
