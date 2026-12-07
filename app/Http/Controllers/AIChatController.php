<?php

namespace App\Http\Controllers;

use App\Models\AiChat;
use App\Models\Exercise;
use App\Services\AIFadingService;
use Illuminate\Http\Request;

class AIChatController extends Controller
{
    public function ask(Request $request, AIFadingService $aiFadingService)
    {
        $validated = $request->validate([
            'exercise_id' => 'required|exists:exercises,id',
            'user_code'   => 'required|string',
            'prompt'      => 'required|string|max:2000',
        ]);

        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'reply' => 'Silakan login terlebih dahulu untuk menggunakan AI Tutor.',
            ], 401);
        }

        $exercise = Exercise::with('module')->findOrFail($validated['exercise_id']);

        $result = $aiFadingService->askGemini(
            $user,
            $exercise,
            $validated['user_code'],
            $validated['prompt']
        );

        if (!($result['success'] ?? false)) {
            $statusCode = isset($result['support_level']) ? 200 : 500;

            return response()->json([
                'reply' => $result['message'] ?? 'Gagal mendapatkan respons dari AI Tutor.',
            ], $statusCode);
        }

        $supportLevel = $result['support_level'] ?? ($user->current_support_level ?? 'high');

        AiChat::create([
            'user_id' => $user->id,
            'exercise_id' => $exercise->id,
            'role' => 'user',
            'message' => $validated['prompt'],
            'support_level' => $supportLevel,
        ]);

        AiChat::create([
            'user_id' => $user->id,
            'exercise_id' => $exercise->id,
            'role' => 'assistant',
            'message' => $result['response'],
            'support_level' => $supportLevel,
        ]);

        return response()->json([
            'reply' => $result['response'],
            'support_level' => $supportLevel,
        ]);
    }
}
