<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    public function chatbot()
    {

        return view('frontend.chatbot');
    }

    public function chat(Request $request)
    {
        $userMessage = $request->input('message');
    
        try {
            $response = Http::withToken(env('OPENROUTER_API_KEY'))
                ->withHeaders([
                    'HTTP-Referer' => 'http://localhost', 
                    'X-Title' => 'Laravel Gemini Chatbot',
                ])
                ->post('https://openrouter.ai/api/v1/chat/completions', [
                   'model' => 'openai/gpt-3.5-turbo',
                    'messages' => [
                        ['role' => 'user', 'content' => $userMessage],
                    ],
                ]);
    
            $data = $response->json();
            Log::info('Gemini response:', $data);
    
            $reply = $data['choices'][0]['message']['content'] ?? 'ChatGPT chưa thèm rep ';
            return response()->json(['reply' => $reply]);
    
        } catch (\Exception $e) {
            Log::error('Gemini error: ' . $e->getMessage());
            return response()->json(['reply' => 'Lỗi ']);
        }
    }
    
    
}
