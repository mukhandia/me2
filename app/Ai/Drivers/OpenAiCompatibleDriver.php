<?php

namespace App\Ai\Drivers;

use App\Ai\AiResult;
use App\Ai\AiUnavailable;
use App\Ai\Contracts\AiProvider;
use Illuminate\Support\Facades\Http;

class OpenAiCompatibleDriver implements AiProvider
{
    public function name(): string
    {
        return 'openai';
    }

    public function enabled(): bool
    {
        return filled(config('ai.openai.key')) && filled(config('ai.openai.url'));
    }

    public function complete(string $prompt): AiResult
    {
        $key = config('ai.openai.key');
        $url = rtrim((string) config('ai.openai.url'), '/');

        if (! is_string($key) || $key === '' || $url === '') {
            throw new AiUnavailable(__('The AI driver has no API key configured.'));
        }

        $response = Http::withToken($key)
            ->acceptJson()
            ->timeout((int) config('ai.openai.timeout', 30))
            ->post($url.'/chat/completions', [
                'model' => config('ai.openai.model'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You help a church communication team. Produce a draft only. Do not claim the text is approved for public, pastoral, theological, or crisis use.',
                    ],
                    ['role' => 'user', 'content' => $prompt],
                ],
            ]);

        if ($response->failed()) {
            throw new AiUnavailable(__('The AI service did not return a draft.'));
        }

        $text = $response->json('choices.0.message.content');

        if (! is_string($text) || trim($text) === '') {
            throw new AiUnavailable(__('The AI service returned an empty draft.'));
        }

        return new AiResult(trim($text), $this->name(), (string) config('ai.label', 'AI-generated'));
    }
}
