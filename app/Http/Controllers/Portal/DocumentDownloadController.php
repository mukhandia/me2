<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Security\SecureDownload;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentDownloadController extends Controller
{
    public function __invoke(Document $document, SecureDownload $downloads): StreamedResponse
    {
        Gate::authorize('download', $document);
        $downloads->assertSafePath($document->path);

        abort_unless($document->existsOnDisk(), 404);

        $disk = Storage::disk($document->disk);

        abort_unless($disk instanceof FilesystemAdapter, 500);

        return $disk->download(
            $document->path,
            $document->original_name,
            $downloads->headers([
                'Content-Type' => $document->mime_type ?? 'application/octet-stream',
            ]),
        );
    }
}
