<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ChatbotService
{
    protected $baseUrl;

    public function __construct()
    {
        $this->baseUrl = env('CHATBOT_API_URL', 'http://127.0.0.1:8002');
    }

    public function chat($userId, $question)
    {
        $response = Http::post("{$this->baseUrl}/chat", [
            'user_id'  => $userId,
            'question' => $question,
        ]);

        return $response->json();
    }

    public function getHistory($userId)
    {
        $response = Http::get("{$this->baseUrl}/history/{$userId}");
        return $response->json();
    }

    public function createUser($name)
    {
        $response = Http::post("{$this->baseUrl}/user", [
            'name' => $name,
        ]);
        return $response->json();
    }
}