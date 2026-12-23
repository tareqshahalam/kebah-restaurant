<?php

namespace App\Http\Controllers;

use App\Services\Ai\ChatService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class ChatController extends Controller
{
    public function __invoke(Request $request, ChatService $chat)
    {
        $data = $request->validate([
            'messages' => ['required', 'array', 'min:1', 'max:12'],
            'messages.*.role' => ['required', 'in:user,assistant'],
            'messages.*.content' => ['required', 'string', 'max:2000'],
        ]);

        $ip = $request->ip();
        $limits = [
            ['chat-min:' . $ip, config('ai.per_minute'), 60],
            ['chat-day:' . $ip, config('ai.per_day'), 86400],
        ];
        foreach ($limits as [$key, $max, $seconds]) {
            if (RateLimiter::tooManyAttempts($key, $max)) {
                return response()->json([
                    'reply' => "Whoa, slow down chef! 😄 Please wait a moment and try again.",
                    'mode' => 'limit',
                ], 429);
            }
            RateLimiter::hit($key, $seconds);
        }

        return response()->json($chat->respond(array_slice($data['messages'], -10)));
    }
}
