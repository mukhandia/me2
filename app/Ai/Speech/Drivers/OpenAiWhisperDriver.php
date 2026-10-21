<?php

namespace App\Ai\Speech\Drivers;

use App\Ai\Speech\Contracts\SpeechToText;
use App\Ai\SpeechUnavailable;
use Illuminate\Support\Facades\Http;

class OpenAiWhisperDriver implements SpeechToText
{
    public function name(): string
    {
        return 'openai';
    }

    public function enabled(): bool
    {
        return filled(config('ai.speech.key')) && filled(config('ai.speech.url'));
    }

    public function transcribe(string $absolutePath, string $originalName, ?string $language = null): string
    {
        $key = config('ai.speech.key');
        $url = rtrim((string) config('ai.speech.url'), '/');

        if (! is_string($key) || $key === '' || $url === '' || ! is_file($absolutePath)) {
            throw new SpeechUnavailable(__('The speech driver has no API key configured.'));
        }

        $request = Http::withToken($key)
            ->acceptJson()
            ->timeout((int) config('ai.speech.timeout', 60))
            ->attach('file', fopen($absolutePath, 'r'), $originalName);

        $payload = ['model' => config('ai.speech.model')];

        if (is_string($language) && preg_match('/^[a-z]{2}$/', $language) === 1) {
            $payload['language'] = $language;
        }

        $response = $request->post($url.'/audio/transcriptions', $payload);

        if ($response->failed()) {
            throw new SpeechUnavailable(__('The speech service did not return a transcript.'));
        }

        $text = $response->json('text');

        if (! is_string($text) || trim($text) === '') {
            throw new SpeechUnavailable(__('The speech service returned an empty transcript.'));
        }

        return trim($text);
    }
}
