<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function send(Request $request)
    {
        $message = $request->message;

        $response = Http::post(
            "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . env('GEMINI_API_KEY'),
            [
                "contents" => [
                    [
                        "parts" => [
                            ["text" => $message]
                        ]
                    ]
                ]
            ]
        );

        $data = $response->json();

        // Error check
        if (!$response->successful()) {
            return response()->json([
                'error' => $data
            ]);
        }

        $reply = $data['candidates'][0]['content']['parts'][0]['text'] ?? 'No response';

        return response()->json([
            'reply' => $reply
        ]);
    }
}