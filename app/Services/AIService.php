<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIService
{
    public static function generateReply($comment)
    {
        try {
            $response = Http::timeout(30)
                ->post('http://localhost:5001/generate_reply', [
                    'comment' => $comment
                ]);
            
            if ($response->successful()) {
                return $response->json();
            } else {
                Log::error('AI Service Error: ' . $response->body());
                return [
                    'success' => false,
                    'error' => 'استجابة غير ناجحة من خدمة الذكاء الاصطناعي'
                ];
            }
            
        } catch (\Exception $e) {
            Log::error('AI Service Connection Error: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => 'تعذر الاتصال بخدمة الذكاء الاصطناعي'
            ];
        }
    }
}
