<?php

namespace App\Lib;

use App\Constants\Status;
use Illuminate\Support\Facades\Http;

class AiGenerator
{
    public static function generate(array $params): array
    {
        $engine       = strtolower((string) ($params['engine'] ?? 'openai'));
        $apiKey       = (string) ($params['apiKey'] ?? '');
        $model        = (string) ($params['model'] ?? '');
        $systemPrompt = (string) ($params['systemPrompt'] ?? '');
        $prompt       = (string) ($params['prompt'] ?? '');
        $temperature  = (float) ($params['temperature'] ?? 0.4);
        $maxTokens    = (int) ($params['maxTokens'] ?? 512);
        $timeout      = (int) ($params['timeout'] ?? 120);

        if ($engine === 'gemini') {
            $model = $model ?: 'gemini-2.5-flash';

            try {
                $response = Http::withHeaders([
                    'Content-Type'   => 'application/json',
                    'x-goog-api-key' => $apiKey,
                ])->timeout($timeout)->post(
                    "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
                    [
                        'systemInstruction' => [
                            'parts' => [[
                                'text' => $systemPrompt,
                            ]],
                        ],
                        'contents' => [
                            ['parts' => [['text' => $prompt]]],
                        ],
                        'generationConfig' => [
                            'temperature'     => $temperature,
                            'maxOutputTokens' => $maxTokens,
                        ],
                    ]
                );

                if (!$response->successful()) {
                    return ['status' => 'error', 'message' => 'Failed to generate response from Gemini'];
                }

                $data = $response->json();
                $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;
                if (!$text) {
                    return ['status' => 'error', 'message' => 'No content generated'];
                }

                return ['status' => 'success', 'content' => $text];
            } catch (\Throwable $th) {
                return ['status' => 'error', 'message' => 'Gemini error: ' . $th->getMessage()];
            }
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type'  => 'application/json',
            ])->timeout($timeout)->post('https://api.openai.com/v1/chat/completions', [
                'model'       => $model,
                'messages'    => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $prompt],
                ],
                'max_tokens'  => $maxTokens,
                'temperature' => $temperature,
            ]);

            if ($response->failed()) {
                $data = $response->json();
                $message = $data['error']['message'] ?? 'Failed to generate response from OpenAI';
                return ['status' => 'error', 'message' => $message];
            }

            $data = $response->json();
            $text = $data['choices'][0]['message']['content'] ?? null;

            if (!$text) {
                return ['status' => 'error', 'message' => 'No content generated'];
            }

            return ['status' => 'success', 'content' => $text];
        } catch (\Throwable $th) {
            return ['status' => 'error', 'message' => 'OpenAI error: ' . $th->getMessage()];
        }
    }

    public static function generateDefault(string $systemPrompt, string $prompt, array $options = []): array
    {
        $engine = strtolower((string) ($options['engine'] ?? ''));
        if (!in_array($engine, ['gemini', 'openai'], true)) {
            $engine = gs('default_engine') == Status::GEMINI_MODEL ? 'gemini' : 'openai';
        }

        if ($engine === 'gemini') {
            $apiKey = gs('gemini_api_key') ?? env('GEMINI_API_KEY');
            if (!$apiKey) {
                return ['status' => 'error', 'code' => 'missing_api_key', 'message' => 'Gemini API key is missing'];
            }

            return self::generate([
                'engine'       => 'gemini',
                'apiKey'       => $apiKey,
                'model'        => (string) ($options['model'] ?? 'gemini-2.5-flash'),
                'systemPrompt' => $systemPrompt,
                'prompt'       => $prompt,
                'temperature'  => (float) ($options['temperature'] ?? 0.4),
                'maxTokens'    => (int) ($options['maxTokens'] ?? 512),
                'timeout'      => (int) ($options['timeout'] ?? 120),
            ]);
        }

        $apiKey = gs('openai_api_key') ?? env('OPENAI_API_KEY');
        if (!$apiKey) {
            return ['status' => 'error', 'code' => 'missing_api_key', 'message' => 'OpenAI API key is missing'];
        }

        $model = (string) ($options['model'] ?? (gs('openai_api_model') ?? env('OPENAI_API_MODEL', 'gpt-4o-mini')));

        return self::generate([
            'engine'       => 'openai',
            'apiKey'       => $apiKey,
            'model'        => $model,
            'systemPrompt' => $systemPrompt,
            'prompt'       => $prompt,
            'temperature'  => (float) ($options['temperature'] ?? 0.4),
            'maxTokens'    => (int) ($options['maxTokens'] ?? 512),
            'timeout'      => (int) ($options['timeout'] ?? 120),
        ]);
    }
}
