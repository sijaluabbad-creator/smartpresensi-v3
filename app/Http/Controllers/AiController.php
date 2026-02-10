<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiController extends Controller
{
    public function attendanceInsight(Request $request)
    {
        $data = $request->validate([
            'summary' => ['required', 'array'],
            'class_name' => ['nullable', 'string'],
        ]);

        $apiKey = config('services.gemini.key');
        if (!$apiKey) {
            return response()->json([
                'ok' => false,
                'message' => 'Gemini API key is not configured.',
            ], 400);
        }

        $prompt = "Analyze this attendance data for " . ($data['class_name'] ?: 'the school') . ".\n"
            . "Data: " . json_encode(array_slice($data['summary'], 0, 50)) . "...\n\n"
            . "Provide a concise, professional summary for a school administrator.\n"
            . "1. Highlight attendance rate.\n"
            . "2. Identify any patterns (e.g., late arrivals).\n"
            . "3. Suggest one actionable improvement.\n\n"
            . "Keep it under 150 words.";

        $response = Http::post('https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=' . $apiKey, [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt],
                    ],
                ],
            ],
        ]);

        if (!$response->ok()) {
            return response()->json([
                'ok' => false,
                'message' => 'Failed to generate AI insights.',
            ], 500);
        }

        $text = data_get($response->json(), 'candidates.0.content.parts.0.text');

        return response()->json([
            'ok' => true,
            'message' => $text ?: 'No insights generated.',
        ]);
    }
}
