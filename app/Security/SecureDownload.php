<?php

namespace App\Security;

class SecureDownload
{
    public function assertSafePath(string $path): void
    {
        $normalized = str_replace('\\', '/', $path);

        abort_if($normalized === '' || str_contains($normalized, "\0"), 404);
        abort_if(str_starts_with($normalized, '/'), 404);
        abort_if(preg_match('#(^|/)\.\.(/|$)#', $normalized) === 1, 404);
    }

    /**
     * @param  array<string, string>  $headers
     * @return array<string, string>
     */
    public function headers(array $headers = []): array
    {
        return array_merge([
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
            'Referrer-Policy' => 'no-referrer',
        ], $headers);
    }

    /**
     * @return array<string, string>
     */
    public function attachment(string $filename, string $contentType): array
    {
        $safe = str_replace(['"', "\r", "\n"], '', $filename);

        return $this->headers([
            'Content-Type' => $contentType,
            'Content-Disposition' => 'attachment; filename="'.$safe.'"',
        ]);
    }
}
