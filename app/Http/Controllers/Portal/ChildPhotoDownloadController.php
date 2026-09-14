<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\ChildPhoto;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ChildPhotoDownloadController extends Controller
{
    public function __invoke(ChildPhoto $childPhoto): StreamedResponse
    {
        $childPhoto->loadMissing('child');

        abort_unless(Gate::allows('download', $childPhoto), 404);

        abort_unless($childPhoto->existsOnDisk(), 404);

        $disk = Storage::disk($childPhoto->disk);

        abort_unless($disk instanceof FilesystemAdapter, 500);

        return $disk->response(
            $childPhoto->path,
            $childPhoto->original_name,
            [
                'Content-Type' => $childPhoto->mime_type ?? 'application/octet-stream',
                'Content-Disposition' => 'inline; filename="'.$childPhoto->original_name.'"',
            ],
        );
    }
}
