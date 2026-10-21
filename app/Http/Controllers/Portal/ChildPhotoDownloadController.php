<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\ChildPhoto;
use App\Security\SecureDownload;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ChildPhotoDownloadController extends Controller
{
    public function __invoke(ChildPhoto $childPhoto, SecureDownload $downloads): StreamedResponse
    {
        $childPhoto->loadMissing('child');

        abort_unless(Gate::allows('download', $childPhoto), 404);
        $downloads->assertSafePath($childPhoto->path);

        abort_unless($childPhoto->existsOnDisk(), 404);

        $disk = Storage::disk($childPhoto->disk);

        abort_unless($disk instanceof FilesystemAdapter, 500);

        $filename = str_replace(['"', "\r", "\n"], '', $childPhoto->original_name);

        return $disk->response(
            $childPhoto->path,
            $filename,
            $downloads->headers([
                'Content-Type' => $childPhoto->mime_type ?? 'application/octet-stream',
                'Content-Disposition' => 'inline; filename="'.$filename.'"',
            ]),
        );
    }
}
