<?php

namespace App\Ai;

use App\Ai\Speech\SpeechManager;
use App\Models\Church;
use App\Models\Communication\SermonPack;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class SermonPackBuilder
{
    public function __construct(
        private SpeechManager $speech,
        private AiAssistant $assistant,
    ) {}

    public function create(User $user, Church $church, ?string $transcript, ?UploadedFile $audio, ?string $language = null): SermonPack
    {
        $storedPath = null;
        $originalName = null;
        $source = 'text';

        if ($audio instanceof UploadedFile) {
            $driver = $this->speech->driver();

            if (! $driver->enabled()) {
                throw new SpeechUnavailable(__('Speech-to-text is turned off. No audio was sent.'));
            }

            $originalName = $audio->getClientOriginalName();
            $storedPath = $audio->store('churches/'.$church->id, 'sermons');
            $source = 'audio';

            try {
                $transcript = $driver->transcribe(
                    Storage::disk('sermons')->path((string) $storedPath),
                    $originalName,
                    $language,
                );
            } catch (Throwable $exception) {
                Storage::disk('sermons')->delete((string) $storedPath);

                throw $exception;
            }
        }

        $transcript = trim((string) $transcript);

        if ($transcript === '') {
            if ($storedPath !== null) {
                Storage::disk('sermons')->delete($storedPath);
            }

            throw new SpeechUnavailable(__('The sermon transcript was empty.'));
        }

        if (! $this->assistantEnabled()) {
            if ($storedPath !== null) {
                Storage::disk('sermons')->delete($storedPath);
            }

            throw new AiUnavailable(__('AI is turned off. No request was sent.'));
        }

        try {
            return DB::transaction(function () use ($user, $church, $transcript, $storedPath, $originalName, $language, $source): SermonPack {
                $pack = SermonPack::query()->create([
                    'church_id' => $church->id,
                    'user_id' => $user->id,
                    'title' => __('Sermon pack'),
                    'source' => $source,
                    'transcript' => $transcript,
                    'audio_path' => $storedPath,
                    'audio_original_name' => $originalName,
                    'language' => $language,
                ]);

                foreach (AiTask::sermonPack() as $task) {
                    $this->assistant->draft($user, $task, $transcript, $church, $language, [
                        'sermon_pack_id' => $pack->id,
                        'title' => $task->label(),
                        'channel' => $task->channel(),
                    ]);
                }

                return $pack->load('items');
            });
        } catch (Throwable $exception) {
            if ($storedPath !== null) {
                Storage::disk('sermons')->delete($storedPath);
            }

            throw $exception;
        }
    }

    private function assistantEnabled(): bool
    {
        return app(AiManager::class)->provider()->enabled();
    }
}
