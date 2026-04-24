<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ChatbotService
{
    protected $baseUrl = 'http://localhost:8001';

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