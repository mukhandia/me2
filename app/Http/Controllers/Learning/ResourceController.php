<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use App\Models\Learning\Enrollment;
use App\Models\Learning\LearningResource;
use App\Support\Learning\LearningAccess;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ResourceController extends Controller
{
    public function show(Request $request, Enrollment $enrollment, LearningResource $resource): StreamedResponse|RedirectResponse
    {
        $user = $request->user();

        abort_unless(LearningAccess::canParticipate($user) || LearningAccess::canManage($user), 404);
        abort_unless($enrollment->isAccessibleBy($user), 404);
        abort_unless($resource->course_id === $enrollment->course_id, 404);

        if ($resource->external_url) {
            return redirect()->away($resource->external_url);
        }

        $disk = $resource->disk ?: 'local';
        abort_unless($resource->path && Storage::disk($disk)->exists($resource->path), 404);

        return Storage::disk($disk)->download($resource->path, $resource->title.'.pdf', [
            'Content-Type' => $resource->mime_type ?: 'application/pdf',
        ]);
    }
}
