<?php

namespace App\Payments\Mpesa;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class MpesaClient
{
    public function accessToken(): string
    {
        $cacheKey = (string) config('payments.mpesa.token_cache_key');

        return Cache::remember(
            $cacheKey,
            (int) config('payments.mpesa.token_cache_seconds', 3500),
            function (): string {
                $base = (string) config('payments.mpesa.base_url');
                $key = (string) config('payments.mpesa.consumer_key');
                $secret = (string) config('payments.mpesa.consumer_secret');

                $response = Http::withBasicAuth($key, $secret)
                    ->get($base.'/oauth/v1/generate', [
                        'grant_type' => 'client_credentials',
                    ]);

                if (! $response->successful() || blank($response->json('access_token'))) {
                    throw new RuntimeException('Unable to obtain M-Pesa access token.');
                }

                return (string) $response->json('access_token');
            },
        );
    }

    /**
     * @param  array{amount: int, phone: string, account_reference: string, transaction_desc: string, callback_url?: string}  $payload
     * @return array<string, mixed>
     */
    public function stkPush(array $payload): array
    {
        $callbackUrl = $payload['callback_url'] ?? (string) config('payments.mpesa.callback_url');
        self::assertPublicHttpsCallbackUrl($callbackUrl);

        $timestamp = now()->format('YmdHis');
        $shortcode = (string) config('payments.mpesa.shortcode');
        $passkey = (string) config('payments.mpesa.passkey');
        $password = base64_encode($shortcode.$passkey.$timestamp);

        $body = [
            'BusinessShortCode' => $shortcode,
            'Password' => $password,
            'Timestamp' => $timestamp,
            'TransactionType' => (string) config('payments.mpesa.transaction_type', 'CustomerPayBillOnline'),
            'Amount' => $payload['amount'],
            'PartyA' => $payload['phone'],
            'PartyB' => $shortcode,
            'PhoneNumber' => $payload['phone'],
            'CallBackURL' => $callbackUrl,
            'AccountReference' => $payload['account_reference'],
            'TransactionDesc' => $payload['transaction_desc'],
        ];

        $response = Http::withToken($this->accessToken())
            ->acceptJson()
            ->post((string) config('payments.mpesa.base_url').'/mpesa/stkpush/v1/processrequest', $body);

        if (! $response->successful()) {
            throw new RuntimeException('M-Pesa STK push failed: '.$response->body());
        }

        /** @var array<string, mixed> $json */
        $json = $response->json() ?? [];

        if (($json['ResponseCode'] ?? null) !== '0' && ($json['ResponseCode'] ?? null) !== 0) {
            throw new RuntimeException($json['ResponseDescription'] ?? $json['errorMessage'] ?? 'M-Pesa STK push rejected.');
        }

        return $json;
    }

    public static function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if (str_starts_with($digits, '0') && strlen($digits) === 10) {
            return '254'.substr($digits, 1);
        }

        if (str_starts_with($digits, '254') && strlen($digits) === 12) {
            return $digits;
        }

        if (str_starts_with($digits, '7') && strlen($digits) === 9) {
            return '254'.$digits;
        }

        throw new RuntimeException('Enter a valid Kenyan M-Pesa phone number.');
    }

    /**
     * Daraja rejects relative paths, http://, and localhost/private hosts (error 400.002.02).
     */
    public static function assertPublicHttpsCallbackUrl(string $url): void
    {
        $url = trim($url);
        $hint = 'Set MPESA_CALLBACK_URL to a public HTTPS URL Safaricom can reach '
            .'(e.g. https://xxxx.ngrok-free.app/payments/mpesa/callback). '
            .'Local APP_URL/localhost cannot be used as CallBackURL — use ngrok or Cloudflare Tunnel.';

        if ($url === '' || ! filter_var($url, FILTER_VALIDATE_URL)) {
            throw new RuntimeException('M-Pesa CallBackURL is missing or malformed. '.$hint);
        }

        $parts = parse_url($url);
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = strtolower((string) ($parts['host'] ?? ''));

        if ($scheme !== 'https') {
            throw new RuntimeException('M-Pesa CallBackURL must use https://. '.$hint);
        }

        if ($host === '' || in_array($host, ['localhost', '127.0.0.1', '::1', '0.0.0.0'], true)) {
            throw new RuntimeException('M-Pesa CallBackURL cannot use localhost. '.$hint);
        }

        if (
            str_ends_with($host, '.local')
            || str_ends_with($host, '.test')
            || str_ends_with($host, '.localhost')
        ) {
            throw new RuntimeException('M-Pesa CallBackURL host is not publicly reachable. '.$hint);
        }
    }
}
