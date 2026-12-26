<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Services\CatalogChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CatalogChatCT extends Controller
{
    public function __construct(protected CatalogChatService $chatService)
    {
    }

    public function history(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'visitor_uuid' => ['required', 'string', 'min:8', 'max:64'],
            'session_token' => ['nullable', 'string', 'max:80'],
            'page_url' => ['nullable', 'string', 'max:500'],
        ]);

        $data = $this->chatService->getSessionHistory(
            $validated['visitor_uuid'],
            $validated['session_token'] ?? null,
            $validated['page_url'] ?? $request->headers->get('referer'),
            [
                'ip' => $request->ip(),
                'user_agent' => (string) $request->userAgent(),
            ]
        );

        return response()->json([
            'success' => true,
            'session_token' => $data['session_token'],
            'messages' => $data['messages'],
        ]);
    }

    public function ask(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'visitor_uuid' => ['required', 'string', 'min:8', 'max:64'],
            'session_token' => ['nullable', 'string', 'max:80'],
            'message' => ['required', 'string', 'min:1', 'max:400'],
            'page_url' => ['nullable', 'string', 'max:500'],
        ]);

        $result = $this->chatService->handleMessage(
            $validated['visitor_uuid'],
            $validated['session_token'] ?? null,
            $validated['message'],
            $validated['page_url'] ?? $request->headers->get('referer'),
            [
                'ip' => $request->ip(),
                'user_agent' => (string) $request->userAgent(),
            ]
        );

        return response()->json([
            'success' => true,
            'session_token' => $result['session_token'],
            'reply' => $result['reply'],
        ]);
    }

    public function reset(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'visitor_uuid' => ['required', 'string', 'min:8', 'max:64'],
            'page_url' => ['nullable', 'string', 'max:500'],
        ]);

        $newToken = $this->chatService->resetSession(
            $validated['visitor_uuid'],
            $validated['page_url'] ?? $request->headers->get('referer'),
            [
                'ip' => $request->ip(),
                'user_agent' => (string) $request->userAgent(),
            ]
        );

        return response()->json([
            'success' => true,
            'session_token' => $newToken,
        ]);
    }
}
