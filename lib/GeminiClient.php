<?php

class GeminiClient
{
    private string $apiKey;
    private string $model;

    public function __construct(string $apiKey, string $model)
    {
        $this->apiKey = $apiKey;
        $this->model = $model;
    }

    public function generateResponse(array $messages): string
    {
        $url = sprintf(
            'https://generativelanguage.googleapis.com/v1/models/%s:generateContent?key=%s',
            $this->model,
            $this->apiKey
        );

        $payload = [
            'contents' => array_map(function ($message) {
                return [
                    'role' => $message['role'],
                    'parts' => [
                        ['text' => $message['content']],
                    ],
                ];
            }, $messages),
        ];

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_TIMEOUT => 30,
        ]);

        $response = curl_exec($ch);
        if ($response === false) {
            $error = curl_error($ch);
            curl_close($ch);
            throw new RuntimeException('Gemini request failed: ' . $error);
        }

        curl_close($ch);
        $json = json_decode($response, true);

        if (!isset($json['candidates'][0]['content']['parts'][0]['text'])) {
            throw new RuntimeException('Unexpected Gemini response: ' . $response);
        }

        return trim($json['candidates'][0]['content']['parts'][0]['text']);
    }
}
