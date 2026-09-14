<?php

namespace App\Services\Sponsorship;

use App\Models\Child;
use App\Models\ChildPhoto;
use App\Models\ChildUpdate;
use App\Models\User;
use App\Notifications\ChildUpdatePublishedNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;

class ChildProgressService
{
    public function storePhoto(
        Child $child,
        UploadedFile $file,
        User $uploader,
        ?string $caption = null,
        ?string $takenOn = null,
        bool $visibleToSponsors = true,
    ): ChildPhoto {
        $path = $file->store('child-photos/'.$child->id, 'private');

        return ChildPhoto::query()->create([
            'child_id' => $child->id,
            'uploaded_by' => $uploader->id,
            'disk' => 'private',
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType() ?: 'image/jpeg',
            'size' => $file->getSize() ?: 0,
            'caption' => $caption,
            'taken_on' => $takenOn,
            'visible_to_sponsors' => $visibleToSponsors,
        ]);
    }

    /**
     * @param  array{title: string, body: string, published_at?: string|null, child_photo_id?: int|null, notify_sponsors?: bool}  $data
     */
    public function publishUpdate(Child $child, User $author, array $data): ChildUpdate
    {
        $publishedAt = array_key_exists('published_at', $data) && filled($data['published_at'] ?? null)
            ? Carbon::parse($data['published_at'])
            : now();

        $update = ChildUpdate::query()->create([
            'child_id' => $child->id,
            'author_id' => $author->id,
            'child_photo_id' => $data['child_photo_id'] ?? null,
            'title' => $data['title'],
            'body' => $data['body'],
            'published_at' => $publishedAt,
        ]);

        if ($update->isPublished() && ($data['notify_sponsors'] ?? true)) {
            $this->notifySponsors($update);
            $this->notifyBeneficiary($update);
        }

        return $update;
    }

    public function notifySponsors(ChildUpdate $update): void
    {
        $update->loadMissing('child');

        User::query()
            ->whereHas('sponsorships', fn ($query) => $query
                ->where('child_id', $update->child_id)
                ->where('status', 'active'))
            ->each(fn (User $sponsor) => $sponsor->notify(new ChildUpdatePublishedNotification($update)));
    }

    public function notifyBeneficiary(ChildUpdate $update): void
    {
        $update->loadMissing('child.user');

        $beneficiary = $update->child?->user;

        if ($beneficiary?->isBeneficiary()) {
            $beneficiary->notify(new ChildUpdatePublishedNotification($update));
        }
    }
}
