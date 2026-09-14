<?php

namespace Database\Factories;

use App\Models\Child;
use App\Models\ChildPhoto;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @extends Factory<ChildPhoto>
 */
class ChildPhotoFactory extends Factory
{
    protected $model = ChildPhoto::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $filename = Str::uuid()->toString().'.jpg';
        $path = 'child-photos/'.$filename;

        Storage::disk('private')->put($path, 'fake-image-bytes');

        return [
            'child_id' => Child::factory(),
            'uploaded_by' => User::factory()->admin(),
            'disk' => 'private',
            'path' => $path,
            'original_name' => 'progress-photo.jpg',
            'mime_type' => 'image/jpeg',
            'size' => 128,
            'caption' => 'Classroom progress photo',
            'taken_on' => now()->subDays(7)->toDateString(),
            'visible_to_sponsors' => true,
        ];
    }
}
